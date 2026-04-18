<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProductsExport;

class ProductController extends Controller
{
    
    public function index(Request $request)
    {
        $categories = Category::all();
        
        $query = Product::with('category');
        
        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        
        // Search by product name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        // Sorting logic
        $sort = $request->get('sort', 'latest');
        
        switch ($sort) {
            case 'code_asc':
                $query->orderByRaw('CAST(SUBSTRING(code, 4) AS UNSIGNED) ASC');
                break;
            case 'code_desc':
                $query->orderByRaw('CAST(SUBSTRING(code, 4) AS UNSIGNED) DESC');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'latest':
            default:
                $query->latest();
                break;
        }
        
        $products = $query->paginate(10);
        
        return view('products.index', compact('products', 'categories'));
    }

    
    public function create()
    {
        $categories = Category::all();
        
        // Generate preview code for display only (tidak perlu di-lock)
        $lastProduct = Product::where('code', 'LIKE', 'PRD%')
            ->orderByRaw('CAST(SUBSTRING(code, 4) AS UNSIGNED) DESC')
            ->first();
        
        $nextNumber = $lastProduct 
            ? ((int) substr($lastProduct->code, 3)) + 1 
            : 1;
        
        $productCode = 'PRD' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        
        return view('products.create', compact('categories', 'productCode'));
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0|max:9999999999.99', // Max 10 miliar
            'unit' => 'required|string|max:50',
        ]);

        try {
            DB::beginTransaction();
            
            // Auto-generate product code dengan locking
            $validated['code'] = $this->generateUniqueProductCode();
            
            // Set stock default 0, akan diupdate melalui Barang Masuk
            $validated['stock'] = 0;

            Product::create($validated);
            
            DB::commit();
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error("Error creating product: {$e->getMessage()}");
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan product: ' . $e->getMessage());
        }

        return redirect()->route('products.index')
            ->with('success', 'Product berhasil ditambahkan. Silakan tambahkan stock melalui Barang Masuk.');
    }

   
    public function show(Product $product)
    {
        $product->load('category');
        return view('products.show', compact('product'));
    }

    
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:products,code,' . $product->id,
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0|max:9999999999.99',
            'unit' => 'required|string|max:50',
        ]);

        // Stock tidak di-update di sini, hanya melalui Barang Masuk/Keluar
        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Product berhasil diupdate.');
    }

   
    public function destroy(Product $product)
    {
        // Cek apakah ada stock sebelum hapus
        if ($product->stock > 0) {
            return redirect()->route('products.index')
                ->with('error', 'Product tidak dapat dihapus karena masih memiliki stock.');
        }
        
        $product->delete();
        
        return redirect()->route('products.index')
            ->with('success', 'Product berhasil dihapus.');
    }

   
    public function export()
    {
        return Excel::download(
            new ProductsExport, 
            'products_' . date('Y-m-d_His') . '.xlsx'
        );
    }

    /**
     * Generate unique product code with proper locking
     * Format: PRD001, PRD002, PRD003, etc.
     * 
     * @return string
     */
    private function generateUniqueProductCode()
    {
        // Lock table untuk mencegah race condition
        $maxNumber = Product::lockForUpdate()
            ->where('code', 'LIKE', 'PRD%')
            ->selectRaw('MAX(CAST(SUBSTRING(code, 4) AS UNSIGNED)) as max_num')
            ->value('max_num');
        
        // Generate next number
        $nextNumber = $maxNumber ? $maxNumber + 1 : 1;
        
        // Return formatted code (PRD + 3 digits dengan leading zeros)
        return 'PRD' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\IncomingGood;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Category;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\IncomingGoodsExport;

class IncomingGoodController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        
        // Query dengan relasi product.category dan supplier
        $query = IncomingGood::with(['product.category', 'supplier']);
        
        // Filter berdasarkan kategori produk
        if ($request->has('category') && $request->category != '') {
            $query->whereHas('product', function($q) use ($request) {
                $q->where('category_id', $request->category);
            });
        }
        
        // Filter berdasarkan pencarian nama produk
        if ($request->has('search') && $request->search != '') {
            $query->whereHas('product', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }
        
        // Filter berdasarkan supplier
        if ($request->has('supplier') && $request->supplier != '') {
            $query->where('supplier_id', $request->supplier);
        }
        
        // Filter berdasarkan tanggal
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('date', '<=', $request->date_to);
        }
        
        $incomingGoods = $query->latest()->paginate(10);
        $suppliers = Supplier::all();
        
        return view('incoming-goods.index', compact('incomingGoods', 'categories', 'suppliers'));
    }

    public function create()
    {
        $products = Product::with('category')->get();
        $suppliers = Supplier::all();
        return view('incoming-goods.create', compact('products', 'suppliers'));
    }

    public function show(IncomingGood $incomingGood)
    {
        $incomingGood->load('product.category', 'supplier');
        return view('incoming-goods.show', compact('incomingGood'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'transaction_code' => 'required|unique:incoming_goods',
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'date' => 'required|date',
            'notes' => 'nullable',
        ]);

        IncomingGood::create($validated);

        // Update stock
        $product = Product::find($validated['product_id']);
        $product->increment('stock', $validated['quantity']);

        return redirect()->route('incoming-goods.index')
            ->with('success', 'Incoming goods recorded successfully.');
    }

    public function destroy(IncomingGood $incomingGood)
    {
        // Decrease stock
        $incomingGood->product->decrement('stock', $incomingGood->quantity);
        $incomingGood->delete();
        
        return redirect()->route('incoming-goods.index')
            ->with('success', 'Incoming goods deleted successfully.');
    }

    public function export()
    {
        return Excel::download(new IncomingGoodsExport, 'incoming-goods.xlsx');
    }
}
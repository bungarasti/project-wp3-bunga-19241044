<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SuppliersExport;

class SupplierController extends Controller
{
    /**
     * Display a listing of suppliers
     */
    public function index(Request $request)
    {
        $query = Supplier::query();
        
        // Search by supplier name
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
        
        $suppliers = $query->paginate(10);
        
        return view('suppliers.index', compact('suppliers'));
    }

    /**
     * Show the form for creating a new supplier
     */
    // public function create()
    // {
    //     // Generate preview code untuk display
    //     $maxNumber = Supplier::where('code', 'LIKE', 'SUP%')
    //         ->selectRaw('MAX(CAST(SUBSTRING(code, 4) AS UNSIGNED)) as max_num')
    //         ->value('max_num');
        
    //     $nextNumber = $maxNumber ? $maxNumber + 1 : 1;
    //     $supplierCode = 'SUP' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        
    //     return view('suppliers.create', compact('supplierCode'));
    // }

    /**
     * Display the specified supplier
     */
    public function show(Supplier $supplier)
    {
        return view('suppliers.show', compact('supplier'));
    }

    /**
     * Store a newly created supplier in database
     */
    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'name' => 'required|string|max:255',
    //         'address' => 'nullable|string',
    //         'phone' => ['required', 'string', 'min:10', 'max:15', 'regex:/^(\+62|0)[2-9][0-9]{8,11}$/'],
    //         'email' => 'required|email|unique:users,email',
    //     ]);

    //     try {
    //         DB::beginTransaction();
            
    //         // Auto-generate supplier code
    //         $validated['code'] = $this->generateUniqueSupplierCode();
            
    //         Supplier::create($validated);
            
    //         DB::commit();
                
    //     } catch (\Exception $e) {
    //         DB::rollBack();
            
    //         Log::error('Error creating supplier: ' . $e->getMessage());
            
    //         return redirect()->back()
    //             ->withInput()
    //             ->with('error', 'Terjadi kesalahan saat menyimpan supplier: ' . $e->getMessage());
    //     }

    //     return redirect()->route('suppliers.index')
    //         ->with('success', 'Supplier berhasil ditambahkan.');
    // }

    /**
     * Show the form for editing the specified supplier
     */
    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    /**
     * Update the specified supplier in database
     */
    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:suppliers,code,' . $supplier->id,
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        $supplier->update($validated);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier berhasil diupdate.');
    }

    /**
     * Remove the specified supplier from database
     */
    public function destroy(Supplier $supplier)
    {
        // Optional: Cek apakah ada incoming goods dari supplier ini
        // if ($supplier->incomingGoods()->count() > 0) {
        //     return redirect()->route('suppliers.index')
        //         ->with('error', 'Supplier tidak dapat dihapus karena memiliki riwayat barang masuk.');
        // }
        
        $supplier->delete();
        
        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier berhasil dihapus.');
    }

    /**
     * Export suppliers to Excel file
     */
    public function export()
    {
        return Excel::download(
            new SuppliersExport, 
            'suppliers_' . date('Y-m-d_His') . '.xlsx'
        );
    }

    // /**
    //  * Generate unique supplier code with proper locking
    //  * Format: SUP001, SUP002, SUP003, etc.
    //  * 
    //  * @return string
    //  */
    // private function generateUniqueSupplierCode()
    // {
    //     // Lock table untuk mencegah race condition
    //     $maxNumber = Supplier::lockForUpdate()
    //         ->where('code', 'LIKE', 'SUP%')
    //         ->selectRaw('MAX(CAST(SUBSTRING(code, 4) AS UNSIGNED)) as max_num')
    //         ->value('max_num');
        
    //     // Generate next number
    //     $nextNumber = $maxNumber ? $maxNumber + 1 : 1;
        
    //     // Return formatted code (SUP + 3 digits dengan leading zeros)
    //     return 'SUP' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    // }
}
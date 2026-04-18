<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CustomersExport;

class CustomerController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Customer::query();
        
        // Mencari nama customer 
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        // Logic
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
        
        $customers = $query->paginate(10);
        
        return view('customers.index', compact('customers'));
    }

    
    public function create()
    {
        // Membuat preview code untuk customer
        $maxNumber = Customer::where('code', 'LIKE', 'CUS%')
            ->selectRaw('MAX(CAST(SUBSTRING(code, 4) AS UNSIGNED)) as max_num')
            ->value('max_num');
        
        $nextNumber = $maxNumber ? $maxNumber + 1 : 1;
        $customerCode = 'CUS' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        
        return view('customers.create', compact('customerCode'));
    }

    
    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        try {
            DB::beginTransaction();
            
            // Auto-generate customer code
            $validated['code'] = $this->generateUniqueCustomerCode();
            
            Customer::create($validated);
            
            DB::commit();
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error creating customer: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan customer: ' . $e->getMessage());
        }

        return redirect()->route('customers.index')
            ->with('success', 'Customer berhasil ditambahkan.');
    }

    // Logic edit 
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

   // Logic update
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:customers,code,' . $customer->id,
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => ['required', 'string', 'min:10', 'max:15', 'regex:/^(\+62|0)[2-9][0-9]{8,11}$/'],
            'email' => 'required|email|unique:users,email',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Customer berhasil diupdate.');
    }

    // Logic Hapus
    public function destroy(Customer $customer)
    {
        
        $customer->delete();
        
        return redirect()->route('customers.index')
            ->with('success', 'Customer berhasil dihapus.');
    }

    // Logic export excel
    public function export()
    {
        return Excel::download(
            new CustomersExport, 
            'customers_' . date('Y-m-d_His') . '.xlsx'
        );
    }

    /**
     * Generate unique customer code with proper locking
     * Format: CUS001, CUS002, CUS003, etc.
     * 
     * @return string
     */
    private function generateUniqueCustomerCode()
    {
        // Lock table untuk mencegah race condition
        $maxNumber = Customer::lockForUpdate()
            ->where('code', 'LIKE', 'CUS%')
            ->selectRaw('MAX(CAST(SUBSTRING(code, 4) AS UNSIGNED)) as max_num')
            ->value('max_num');
        
        // Generate next number
        $nextNumber = $maxNumber ? $maxNumber + 1 : 1;
        
        // Return formatted code (CUS + 3 digits dengan leading zeros)
        return 'CUS' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
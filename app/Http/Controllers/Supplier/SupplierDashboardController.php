<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Models\IncomingGood;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SupplierDashboardController extends Controller
{
    /**
     * Display supplier dashboard
     */
    public function index()
    {
        $user = auth()->user();
        $supplier = $user->supplier;

        if (!$supplier) {
            return redirect()->route('login')->with('error', 'Supplier account not found.');
        }

        // Statistics
        $totalTransactions = IncomingGood::where('supplier_id', $supplier->id)->count();
        $pendingTransactions = IncomingGood::where('supplier_id', $supplier->id)->where('status', 'pending')->count();
        $approvedTransactions = IncomingGood::where('supplier_id', $supplier->id)->where('status', 'approved')->count();
        $rejectedTransactions = IncomingGood::where('supplier_id', $supplier->id)->where('status', 'rejected')->count();

        // Recent transactions
        $recentTransactions = IncomingGood::with(['product', 'approver'])
            ->where('supplier_id', $supplier->id)
            ->latest()
            ->limit(10)
            ->get();

        // Monthly trend
        $monthlyData = $this->getMonthlyTrend($supplier->id);

        return view('suppliers.dashboard', compact(
            'supplier',
            'totalTransactions',
            'pendingTransactions',
            'approvedTransactions',
            'rejectedTransactions',
            'recentTransactions',
            'monthlyData'
        ));
    }

    /**
     * Show all incoming goods for this supplier
     */
    public function incomingGoods()
    {
        $user = auth()->user();
        $supplier = $user->supplier;

        $incomingGoods = IncomingGood::with(['product', 'approver'])
            ->where('supplier_id', $supplier->id)
            ->latest()
            ->paginate(20);

        return view('suppliers.incoming-goods.index', compact('incomingGoods'));
    }

    /**
     * Show form to create incoming goods
     */
    public function createIncoming()
    {
       $products = Product::orderBy('name')->get();
        return view('suppliers.incoming-goods.create', compact('products'));
    }

    /**
     * Store incoming goods
     */
    public function storeIncoming(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();
        $supplier = $user->supplier;

        // Generate transaction code
        $lastTransaction = IncomingGood::whereDate('created_at', today())->latest()->first();
        $number = $lastTransaction ? ((int) substr($lastTransaction->transaction_code, -3)) + 1 : 1;
        $transactionCode = 'IN-' . date('Ymd') . '-' . str_pad($number, 3, '0', STR_PAD_LEFT);

        DB::beginTransaction();
        
        try {
            $incomingGood = IncomingGood::create([
                'transaction_code' => $transactionCode,
                'product_id' => $request->product_id,
                'supplier_id' => $supplier->id,
                'quantity' => $request->quantity,
                'price' => $request->price,
                'date' => $request->date,
                'notes' => $request->notes,
                'status' => 'pending', // Pending until admin approves
                'created_by' => $user->id,
            ]);

            DB::commit();

            return redirect()->route('supplier.incoming-goods.index')
                ->with('success', 'Incoming goods created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to create incoming goods: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show incoming goods detail
     */
    public function showIncoming(IncomingGood $incomingGood)
    {
        // Make sure supplier can only view their own transactions
        if ($incomingGood->supplier_id !== auth()->user()->supplier->id) {
            abort(403, 'Unauthorized access.');
        }

        $incomingGood->load(['product', 'supplier', 'creator', 'approver']);
        return view('suppliers.incoming-goods.show', compact('incomingGood'));
    }

    /**
     * Show supplier profile
     */
    public function profile()
    {
        $user = auth()->user();
        $supplier = $user->supplier;
        return view('suppliers.profile', compact('user', 'supplier'));
    }

    /**
     * Update supplier profile
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
        ]);

        $user = auth()->user();
        $supplier = $user->supplier;

        DB::beginTransaction();
        
        try {
            $user->update([
                'name' => $request->name,
                'company_name' => $request->company_name,
                'phone' => $request->phone,
                'address' => $request->address,
            ]);

            $supplier->update([
                'name' => $request->company_name,
                'phone' => $request->phone,
                'address' => $request->address,
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'Profile updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to update profile: ' . $e->getMessage());
        }
    }

    /**
     * Get monthly trend data
     */
    private function getMonthlyTrend($supplierId)
    {
        $months = [];
        $quantities = [];

        for ($i = 5; $i >= 0; $i--) {
            $startDate = Carbon::now()->subMonths($i)->startOfMonth();
            $endDate = Carbon::now()->subMonths($i)->endOfMonth();
            
            $months[] = Carbon::now()->subMonths($i)->format('M Y');
            
            $total = IncomingGood::where('supplier_id', $supplierId)
                ->where('status', 'approved')
                ->whereBetween('date', [$startDate, $endDate])
                ->sum('quantity');
                
            $quantities[] = $total;
        }

        return [
            'months' => $months,
            'quantities' => $quantities,
        ];
    }
}

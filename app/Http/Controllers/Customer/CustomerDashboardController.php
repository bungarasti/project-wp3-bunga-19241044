<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\OutgoingGood;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class CustomerDashboardController extends Controller
{
    /**
     * Display customer dashboard
     */
    public function index()
    {
        $user = auth()->user();
        $customer = $user->customer;

        if (!$customer) {
            return redirect()->route('login')->with('error', 'Customer account not found.');
        }

        // Statistics
        $totalTransactions = OutgoingGood::where('customer_id', $customer->id)->count();
        $pendingTransactions = OutgoingGood::where('customer_id', $customer->id)->where('status', 'pending')->count();
        $approvedTransactions = OutgoingGood::where('customer_id', $customer->id)->where('status', 'approved')->count();
        $rejectedTransactions = OutgoingGood::where('customer_id', $customer->id)->where('status', 'rejected')->count();

        // ← NEW: Payment statistics
        $unpaidOrders = OutgoingGood::where('customer_id', $customer->id)->where('payment_status', 'unpaid')->count();
        $pendingPaymentVerification = OutgoingGood::where('customer_id', $customer->id)->where('payment_status', 'pending_verification')->count();

        // Recent transactions
        $recentTransactions = OutgoingGood::with(['product', 'approver'])
            ->where('customer_id', $customer->id)
            ->latest()
            ->limit(10)
            ->get();

        // Monthly trend
        $monthlyData = $this->getMonthlyTrend($customer->id);

        return view('customers.dashboard', compact(
            'customer',
            'totalTransactions',
            'pendingTransactions',
            'approvedTransactions',
            'rejectedTransactions',
            'unpaidOrders',                    // ← NEW
            'pendingPaymentVerification',      // ← NEW
            'recentTransactions',
            'monthlyData'
        ));
    }

    /**
     * Show all outgoing goods for this customer
     */
    public function outgoingGoods()
    {
        $user = auth()->user();
        $customer = $user->customer;

        $outgoingGoods = OutgoingGood::with(['product', 'approver'])
            ->where('customer_id', $customer->id)
            ->latest()
            ->paginate(20);

        return view('customers.outgoing-goods.index', compact('outgoingGoods'));
    }

    /**
     * Show form to create outgoing goods
     */
    public function createOutgoing()
    {
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();
        return view('customers.outgoing-goods.create', compact('products'));
    }

    /**
     * ← UPDATED: Store outgoing goods with payment
     */
    public function storeOutgoing(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:transfer,cash,credit',  // ← NEW
            'date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();
        $customer = $user->customer;

        // Check stock availability
        $product = Product::find($request->product_id);
        if ($product->stock < $request->quantity) {
            return redirect()->back()
                ->with('error', 'Insufficient stock. Available: ' . $product->stock . ' ' . $product->unit)
                ->withInput();
        }

        // Generate transaction code
        $lastTransaction = OutgoingGood::whereDate('created_at', today())->latest()->first();
        $number = $lastTransaction ? ((int) substr($lastTransaction->transaction_code, -3)) + 1 : 1;
        $transactionCode = 'OUT-' . date('Ymd') . '-' . str_pad($number, 3, '0', STR_PAD_LEFT);

        DB::beginTransaction();

        try {
            // ← UPDATED: Calculate prices
            $pricePerUnit = $product->price;
            $totalPrice = $pricePerUnit * $request->quantity;

            $outgoingGood = OutgoingGood::create([
                'transaction_code' => $transactionCode,
                'product_id' => $request->product_id,
                'customer_id' => $customer->id,
                'quantity' => $request->quantity,
                'price_per_unit' => $pricePerUnit,         // ← Database has this column
                'price' => $pricePerUnit,                  // ← Fill this too for compatibility
                'total_price' => $totalPrice,
                'payment_method' => $request->payment_method,
                'payment_status' => 'unpaid',
                'date' => $request->date,
                'notes' => $request->notes,
                'status' => 'pending',
                'created_by' => $user->id,
            ]);

            DB::commit();

            return redirect()->route('customer.outgoing-goods.index')
                ->with('success', 'Order created successfully! Please upload payment proof to proceed.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to create order: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show outgoing goods detail
     */
    public function showOutgoing(OutgoingGood $outgoingGood)
    {
        // Make sure customer can only view their own transactions
        if ($outgoingGood->customer_id !== auth()->user()->customer->id) {
            abort(403, 'Unauthorized access.');
        }

        $outgoingGood->load(['product', 'customer', 'creator', 'approver']);
        return view('customers.outgoing-goods.show', compact('outgoingGood'));
    }

    /**
     * ← NEW: Show upload payment proof form
     */
    public function uploadPaymentForm(OutgoingGood $outgoingGood)
    {
        // Make sure customer can only upload for their own orders
        if ($outgoingGood->customer_id !== auth()->user()->customer->id) {
            abort(403, 'Unauthorized access');
        }

        // Check if payment already uploaded
        if ($outgoingGood->payment_status !== 'unpaid') {
            return redirect()->route('customer.outgoing-goods.show', $outgoingGood)
                ->with('info', 'Payment proof already uploaded');
        }

        return view('customers.outgoing-goods.upload-payment', compact('outgoingGood'));
    }

    /**
     * ← NEW: Upload payment proof
     */
    public function uploadPayment(Request $request, OutgoingGood $outgoingGood)
    {
        // Make sure customer can only upload for their own orders
        if ($outgoingGood->customer_id !== auth()->user()->customer->id) {
            abort(403, 'Unauthorized access');
        }

        $request->validate([
            'payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120', // Max 5MB
            'payment_date' => 'required|date|before_or_equal:today',
            'payment_notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            // Upload file
            $file = $request->file('payment_proof');
            $filename = 'payment_' . $outgoingGood->transaction_code . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('payment-proofs', $filename, 'public');

            // Delete old file if exists
            if ($outgoingGood->payment_proof) {
                Storage::disk('public')->delete($outgoingGood->payment_proof);
            }

            // Update order
            $outgoingGood->update([
                'payment_proof' => $path,
                'payment_date' => $request->payment_date,
                'payment_notes' => $request->payment_notes,
                'payment_status' => 'pending_verification', // Waiting for admin verification
            ]);

            DB::commit();

            return redirect()->route('customer.outgoing-goods.show', $outgoingGood)
                ->with('success', 'Payment proof uploaded successfully! Waiting for admin verification.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Failed to upload payment proof: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show customer profile
     */
    public function profile()
    {
        $user = auth()->user();
        $customer = $user->customer;
        return view('customer.profile', compact('user', 'customer'));
    }

    /**
     * Update customer profile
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
        $customer = $user->customer;

        DB::beginTransaction();

        try {
            $user->update([
                'name' => $request->name,
                'company_name' => $request->company_name,
                'phone' => $request->phone,
                'address' => $request->address,
            ]);

            $customer->update([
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
    private function getMonthlyTrend($customerId)
    {
        $months = [];
        $quantities = [];

        for ($i = 5; $i >= 0; $i--) {
            $startDate = Carbon::now()->subMonths($i)->startOfMonth();
            $endDate = Carbon::now()->subMonths($i)->endOfMonth();

            $months[] = Carbon::now()->subMonths($i)->format('M Y');

            $total = OutgoingGood::where('customer_id', $customerId)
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

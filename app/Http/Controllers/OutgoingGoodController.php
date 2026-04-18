<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\OutgoingGood;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Category;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OutgoingGoodsExport;

class OutgoingGoodController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        // Query dengan relasi product.category dan customer
        $query = OutgoingGood::with(['product.category', 'customer']);

        // Filter berdasarkan kategori produk
        if ($request->has('category') && $request->category != '') {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('category_id', $request->category);
            });
        }

        // Filter berdasarkan pencarian nama produk
        if ($request->has('search') && $request->search != '') {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        // Filter berdasarkan customer
        if ($request->has('customer') && $request->customer != '') {
            $query->where('customer_id', $request->customer);
        }

        // ← NEW: Filter berdasarkan payment status
        if ($request->has('payment_status') && $request->payment_status != '') {
            $query->where('payment_status', $request->payment_status);
        }

        // ← NEW: Filter berdasarkan status approval
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('date', '<=', $request->date_to);
        }

        $outgoingGoods = $query->latest()->paginate(10);
        $customers = Customer::all();

        return view('outgoing-goods.index', compact('outgoingGoods', 'categories', 'customers'));
    }

    /**
     * ← UPDATED: Admin create order (manual) - optional, bisa dihapus kalau tidak perlu
     */
    public function create()
    {
        $products = Product::all();
        $customers = Customer::all();
        return view('outgoing-goods.create', compact('products', 'customers'));
    }

    public function show(OutgoingGood $outgoingGood)
    {
        return view('outgoing-goods.show', compact('outgoingGood'));
    }

    /**
     * ← UPDATED: Admin create order manually (optional)
     * Jika tidak perlu, method ini bisa dihapus karena customer yang create order
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'transaction_code' => 'required|unique:outgoing_goods',
            'product_id' => 'required|exists:products,id',
            'customer_id' => 'required|exists:customers,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'payment_method' => 'required|in:transfer,cash,credit',  // ← NEW
            'date' => 'required|date',
            'notes' => 'nullable',
        ]);

        // Check stock
        $product = Product::find($validated['product_id']);
        if ($product->stock < $validated['quantity']) {
            return back()->withErrors(['quantity' => 'Insufficient stock available.'])->withInput();
        }

        // ← UPDATED: Add payment fields
        $validated['total_price'] = $validated['price'] * $validated['quantity'];
        $validated['payment_status'] = 'unpaid';  // Admin create = unpaid
        $validated['status'] = 'pending';  // Wait for approval
        $validated['created_by'] = auth()->id();

        OutgoingGood::create($validated);

        // ← REMOVED: Don't update stock immediately, wait for approval
        // $product->decrement('stock', $validated['quantity']);

        return redirect()->route('outgoing-goods.index')
            ->with('success', 'Outgoing goods recorded successfully. Waiting for payment and approval.');
    }

    /**
     * ← UPDATED: Delete with stock restoration logic
     */
    public function destroy(OutgoingGood $outgoingGood)
    {
        // Only restore stock if order was approved
        if ($outgoingGood->status === 'approved') {
            $outgoingGood->product->increment('stock', $outgoingGood->quantity);
        }

        $outgoingGood->delete();

        return redirect()->route('outgoing-goods.index')
            ->with('success', 'Outgoing goods deleted successfully.');
    }

    public function export()
    {
        return Excel::download(new OutgoingGoodsExport, 'outgoing-goods.xlsx');
    }
}

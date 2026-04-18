<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\IncomingGood;
use App\Models\OutgoingGood;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApprovalController extends Controller
{
    /**
     * Show pending users (suppliers & customers waiting for approval)
     */
    public function pendingUsers()
    {
        $pendingUsers = User::whereIn('role', ['supplier', 'customer'])
            ->where('status', 'pending')
            ->with(['supplier', 'customer'])
            ->latest()
            ->get();

        return view('admin.users.pending', compact('pendingUsers'));
    }

    /**
     * Approve user
     */
    public function approveUser(Request $request, User $user)
    {
        DB::beginTransaction();

        try {
            $user->update([
                'status' => 'active',
                'approved_at' => now(),
                'approved_by' => auth()->id(),
                'rejection_reason' => null,
            ]);

            // Update supplier/customer status juga
            if ($user->supplier) {
                $user->supplier->update(['status' => 'active']);
            }
            if ($user->customer) {
                $user->customer->update(['status' => 'active']);
            }

            DB::commit();

            return redirect()->back()->with('success', "User {$user->name} has been approved successfully!");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to approve user: ' . $e->getMessage());
        }
    }

    /**
     * Reject user
     */
    public function rejectUser(Request $request, User $user)
    {
        // Make rejection reason optional (from SweetAlert2 input)
        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            $user->update([
                'status' => 'rejected',
                'approved_by' => auth()->id(),
                'rejection_reason' => $request->reason ?? 'No reason provided',
            ]);

            // Update supplier/customer status juga
            if ($user->supplier) {
                $user->supplier->update(['status' => 'rejected']);
            }
            if ($user->customer) {
                $user->customer->update(['status' => 'rejected']);
            }

            DB::commit();

            return redirect()->back()->with('warning', "User {$user->name} has been rejected.");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to reject user: ' . $e->getMessage());
        }
    }

    /**
     * Show pending incoming goods
     */
    public function pendingIncoming()
    {
        $pendingIncoming = IncomingGood::with(['product', 'supplier.user', 'creator'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(20);

        return view('admin.incoming-goods.pending', compact('pendingIncoming'));
    }

    /**
     * Approve incoming goods
     */
    public function approveIncoming(Request $request, IncomingGood $incomingGood)
    {
        DB::beginTransaction();

        try {
            $incomingGood->update([
                'status' => 'approved',
                'approved_at' => now(),
                'approved_by' => auth()->id(),
                'rejection_reason' => null,
            ]);

            // Update product stock
            $product = Product::find($incomingGood->product_id);
            $product->increment('stock', $incomingGood->quantity);

            DB::commit();

            return redirect()->back()->with('success', "Incoming goods {$incomingGood->transaction_code} approved! Stock updated: +{$incomingGood->quantity} {$product->unit}");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to approve incoming goods: ' . $e->getMessage());
        }
    }

    /**
     * Reject incoming goods
     */
    public function rejectIncoming(Request $request, IncomingGood $incomingGood)
    {
        // Make rejection reason optional (from SweetAlert2 input)
        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        try {
            $incomingGood->update([
                'status' => 'rejected',
                'approved_by' => auth()->id(),
                'rejection_reason' => $request->reason ?? 'No reason provided',
            ]);

            return redirect()->back()->with('warning', "Incoming goods {$incomingGood->transaction_code} has been rejected.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to reject incoming goods: ' . $e->getMessage());
        }
    }

    /**
     * Show pending outgoing goods
     */
    public function pendingOutgoing()
    {
        $pendingOutgoing = OutgoingGood::with(['product', 'customer.user', 'creator'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(20);

        return view('admin.outgoing-goods.pending', compact('pendingOutgoing'));
    }

    /**
     * Approve outgoing goods
     */
    public function approveOutgoing(Request $request, OutgoingGood $outgoingGood)
    {
        DB::beginTransaction();

        try {
            // ← UPDATED: Check if payment is verified first
            if ($outgoingGood->payment_status !== 'paid') {
                return redirect()->back()->with('error', 'Payment must be verified before approving the order. Please verify payment first.');
            }

            // Check if product has enough stock
            $product = Product::find($outgoingGood->product_id);
            if ($product->stock < $outgoingGood->quantity) {
                return redirect()->back()->with('error', "Insufficient stock! Available: {$product->stock} {$product->unit}, Requested: {$outgoingGood->quantity} {$product->unit}");
            }

            $outgoingGood->update([
                'status' => 'approved',
                'approved_at' => now(),
                'approved_by' => auth()->id(),
                'rejection_reason' => null,
            ]);

            // Update product stock
            $product->decrement('stock', $outgoingGood->quantity);

            DB::commit();

            return redirect()->back()->with('success', "Outgoing goods {$outgoingGood->transaction_code} approved! Stock updated: -{$outgoingGood->quantity} {$product->unit}");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to approve outgoing goods: ' . $e->getMessage());
        }
    }

    /**
     * Reject outgoing goods
     */
    public function rejectOutgoing(Request $request, OutgoingGood $outgoingGood)
    {
        // Make rejection reason optional (from SweetAlert2 input)
        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        try {
            $outgoingGood->update([
                'status' => 'rejected',
                'approved_by' => auth()->id(),
                'rejection_reason' => $request->reason ?? 'No reason provided',
            ]);

            return redirect()->back()->with('warning', "Outgoing goods {$outgoingGood->transaction_code} has been rejected.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to reject outgoing goods: ' . $e->getMessage());
        }
    }

    /**
     * ← NEW: Approve payment (verify payment proof)
     */
    public function approvePayment(Request $request, OutgoingGood $outgoingGood)
    {
        DB::beginTransaction();

        try {
            // Check if payment proof exists
            if (!$outgoingGood->payment_proof) {
                return redirect()->back()->with('error', 'No payment proof uploaded yet.');
            }

            // Check if payment already verified
            if ($outgoingGood->payment_status === 'paid') {
                return redirect()->back()->with('info', 'Payment already verified.');
            }

            $outgoingGood->update([
                'payment_status' => 'paid',
            ]);

            DB::commit();

            return redirect()->back()->with('success', "Payment for {$outgoingGood->transaction_code} has been verified! You can now approve the order to update stock.");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to approve payment: ' . $e->getMessage());
        }
    }

    /**
     * ← NEW: Reject payment (payment verification failed)
     */
    public function rejectPayment(Request $request, OutgoingGood $outgoingGood)
    {
        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            $outgoingGood->update([
                'payment_status' => 'rejected',
                'payment_notes' => ($outgoingGood->payment_notes ?? '') . "\n\nRejection reason: " . ($request->reason ?? 'Invalid payment proof'),
            ]);

            DB::commit();

            return redirect()->back()->with('warning', "Payment for {$outgoingGood->transaction_code} has been rejected. Customer needs to re-upload payment proof.");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to reject payment: ' . $e->getMessage());
        }
    }
}

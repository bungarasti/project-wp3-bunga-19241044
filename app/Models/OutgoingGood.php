<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OutgoingGood extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_code',
        'product_id',
        'customer_id',
        'quantity',
        'price_per_unit',       // ← Database has this column
        'price',
        'total_price',          // ← NEW
        'payment_method',       // ← NEW
        'payment_status',       // ← NEW
        'payment_proof',        // ← NEW
        'payment_date',         // ← NEW
        'payment_notes',        // ← NEW
        'date',
        'notes',
        'status',
        'created_by',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'payment_date' => 'date',      // ← NEW
            'approved_at' => 'datetime',
            'price_per_unit' => 'decimal:2', // ← Database has this
            'price' => 'decimal:2',
            'total_price' => 'decimal:2',  // ← NEW
            'quantity' => 'integer',
        ];
    }

    /**
     * Get the product associated with this transaction.
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * Get the customer associated with this transaction.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Get the user who created this transaction.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who approved this transaction.
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Check if transaction is approved.
     */
    public function isApproved()
    {
        return $this->status === 'approved';
    }

    /**
     * Check if transaction is pending.
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Check if transaction is rejected.
     */
    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    /**
     * ← UPDATED: Use total_price if exists, otherwise calculate
     * Get total amount (quantity * price).
     */
    public function getTotalAttribute()
    {
        return $this->total_price ?? ($this->quantity * $this->price);
    }

    /**
     * ← NEW: Check if payment is paid
     */
    public function isPaymentPaid()
    {
        return $this->payment_status === 'paid';
    }

    /**
     * ← NEW: Check if payment is pending verification
     */
    public function isPaymentPending()
    {
        return $this->payment_status === 'pending_verification';
    }

    /**
     * ← NEW: Check if payment is unpaid
     */
    public function isPaymentUnpaid()
    {
        return $this->payment_status === 'unpaid';
    }

    /**
     * ← NEW: Get payment status badge color
     */
    public function getPaymentStatusColorAttribute()
    {
        return match ($this->payment_status) {
            'paid' => 'green',
            'pending_verification' => 'yellow',
            'unpaid' => 'red',
            'rejected' => 'red',
            default => 'gray'
        };
    }

    /**
     * ← NEW: Get payment method label
     */
    public function getPaymentMethodLabelAttribute()
    {
        return match ($this->payment_method) {
            'transfer' => 'Bank Transfer',
            'cash' => 'Cash',
            'credit' => 'Credit',
            default => '-'
        };
    }

    /**
     * Scope to get only pending transactions.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to get only approved transactions.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope to get only rejected transactions.
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * ← NEW: Scope to get unpaid orders
     */
    public function scopeUnpaid($query)
    {
        return $query->where('payment_status', 'unpaid');
    }

    /**
     * ← NEW: Scope to get orders with pending payment verification
     */
    public function scopePaymentPending($query)
    {
        return $query->where('payment_status', 'pending_verification');
    }

    /**
     * ← NEW: Scope to get paid orders
     */
    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }
}

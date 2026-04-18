<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'address',
        'phone',
        'email',
        'user_id',
        'status',
    ];

    /**
     * Get the user account associated with the customer.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get all outgoing goods to this customer.
     */
    public function outgoingGoods()
    {
        return $this->hasMany(OutgoingGood::class, 'customer_id');
    }

    /**
     * Check if customer is active.
     */
    public function isActive()
    {
        return $this->status === 'active';
    }

    /**
     * Check if customer is pending approval.
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Scope to get only active customers.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to get only pending customers.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}

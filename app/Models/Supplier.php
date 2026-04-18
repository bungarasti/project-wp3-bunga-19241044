<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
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
     * Get the user account associated with the supplier.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get all incoming goods from this supplier.
     */
    public function incomingGoods()
    {
        return $this->hasMany(IncomingGood::class, 'supplier_id');
    }

    /**
     * Check if supplier is active.
     */
    public function isActive()
    {
        return $this->status === 'active';
    }

    /**
     * Check if supplier is pending approval.
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Scope to get only active suppliers.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to get only pending suppliers.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}

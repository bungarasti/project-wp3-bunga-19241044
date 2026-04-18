<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'company_name',
        'phone',
        'address',
        'approved_at',
        'approved_by',
        'rejection_reason',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'approved_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ============================================
    // RELATIONSHIPS
    // ============================================

    /**
     * Get the supplier associated with the user.
     */
    public function supplier()
    {
        return $this->hasOne(Supplier::class, 'user_id');
    }

    /**
     * Get the customer associated with the user.
     */
    public function customer()
    {
        return $this->hasOne(Customer::class, 'user_id');
    }

    /**
     * Get users that this user has approved.
     */
    public function approvedUsers()
    {
        return $this->hasMany(User::class, 'approved_by');
    }

    /**
     * Get the user who approved this user.
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get incoming goods created by this user.
     */
    public function incomingGoodsCreated()
    {
        return $this->hasMany(IncomingGood::class, 'created_by');
    }

    /**
     * Get incoming goods approved by this user.
     */
    public function incomingGoodsApproved()
    {
        return $this->hasMany(IncomingGood::class, 'approved_by');
    }

    /**
     * Get outgoing goods created by this user.
     */
    public function outgoingGoodsCreated()
    {
        return $this->hasMany(OutgoingGood::class, 'created_by');
    }

    /**
     * Get outgoing goods approved by this user.
     */
    public function outgoingGoodsApproved()
    {
        return $this->hasMany(OutgoingGood::class, 'approved_by');
    }

    // ============================================
    // HELPER METHODS - ROLE CHECKING
    // ============================================

    /**
     * Check if user is admin.
     * Menggunakan strtolower agar 'Admin', 'admin', atau 'ADMIN' tetap terbaca benar
     */
    public function isAdmin()
    {
        return strtolower($this->role) === 'admin';
    }

    /**
     * Check if user is supplier.
     */
    public function isSupplier()
    {
        return strtolower($this->role) === 'supplier';
    }

    /**
     * Check if user is customer.
     */
    public function isCustomer()
    {
        return strtolower($this->role) === 'customer';
    }

    /**
     * Check if user is regular user (read-only).
     */
    public function isUser()
    {
        return strtolower($this->role) === 'user';
    }

    // ============================================
    // HELPER METHODS - STATUS CHECKING
    // ============================================

    /**
     * Check if user status is active.
     */
    public function isActive()
    {
        return $this->status === 'active';
    }

    /**
     * Check if user status is pending (waiting for approval).
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Check if user status is rejected.
     */
    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    /**
     * Check if user status is suspended.
     */
    public function isSuspended()
    {
        return $this->status === 'suspended';
    }

    /**
     * Check if user can access the system (active status).
     */
    public function canAccess()
    {
        return $this->isActive();
    }
}

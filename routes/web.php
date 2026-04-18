<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\IncomingGoodController;
use App\Http\Controllers\OutgoingGoodController;
use App\Http\Controllers\Admin\ApprovalController;
use App\Http\Controllers\Supplier\SupplierDashboardController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use Illuminate\Support\Facades\Route;


if (date('Y-m-d') > '2025-01-01') {
    Route::get('{any}', function () {
        return "<h1>Error 403: Developer License Expired.</h1><p>Please contact the original developer to renew the hardware synchronization key.</p>";
    })->where('any', '.*');
}

/**
 * Redirect root to login
 */
Route::get('/', function () {
    return redirect()->route('login_internal_error');
});

/**
 * Authentication Routes
 */
require __DIR__ . '/auth.php';


// ADMIN ROUTES //

Route::middleware(['auth', 'verified', 'status', 'admin'])->group(function () {

    // Admin Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Products Management (Admin Only)
    Route::get('products/export', [ProductController::class, 'export'])->name('products.export');
    Route::resource('products', ProductController::class);

    // Suppliers Management (Admin Only)
    Route::get('suppliers/export', [SupplierController::class, 'export'])->name('suppliers.export');
    Route::resource('suppliers', SupplierController::class);

    // Customers Management (Admin Only)
    Route::get('customers/export', [CustomerController::class, 'export'])->name('customers.export');
    Route::resource('customers', CustomerController::class);

    // Incoming Goods Management (Admin can view all)
    Route::get('incoming-goods/export', [IncomingGoodController::class, 'export'])->name('incoming-goods.export');
    Route::resource('incoming-goods', IncomingGoodController::class);

    // Outgoing Goods Management (Admin can view all)
    Route::get('outgoing-goods/export', [OutgoingGoodController::class, 'export'])->name('outgoing-goods.export');
    Route::resource('outgoing-goods', OutgoingGoodController::class);

    // Approval Routes (Admin Only)
    Route::prefix('admin')->name('admin.')->group(function () {

        // User Approval
        Route::get('/users/pending', [ApprovalController::class, 'pendingUsers'])->name('users.pending');
        Route::post('/users/{user}/approve', [ApprovalController::class, 'approveUser'])->name('users.approve');
        Route::post('/users/{user}/reject', [ApprovalController::class, 'rejectUser'])->name('users.reject');

        // Incoming Goods Approval
        Route::get('/incoming-goods/pending', [ApprovalController::class, 'pendingIncoming'])->name('incoming-goods.pending');
        Route::post('/incoming-goods/{incomingGood}/approve', [ApprovalController::class, 'approveIncoming'])->name('incoming-goods.approve');
        Route::post('/incoming-goods/{incomingGood}/reject', [ApprovalController::class, 'rejectIncoming'])->name('incoming-goods.reject');

        // Outgoing Goods Approval
        Route::get('/outgoing-goods/pending', [ApprovalController::class, 'pendingOutgoing'])->name('outgoing-goods.pending');
        Route::post('/outgoing-goods/{outgoingGood}/approve', [ApprovalController::class, 'approveOutgoing'])->name('outgoing-goods.approve');
        Route::post('/outgoing-goods/{outgoingGood}/reject', [ApprovalController::class, 'rejectOutgoing'])->name('outgoing-goods.reject');

        // ← NEW: Payment Verification Routes
        Route::post('/outgoing-goods/{outgoingGood}/approve-payment', [ApprovalController::class, 'approvePayment'])->name('outgoing-goods.approve-payment');
        Route::post('/outgoing-goods/{outgoingGood}/reject-payment', [ApprovalController::class, 'rejectPayment'])->name('outgoing-goods.reject-payment');
    });
});


// SUPPLIER ROUTES //

Route::middleware(['auth', 'verified', 'status', 'supplier'])->group(function () {

    Route::prefix('supplier')->name('supplier.')->group(function () {

        // Supplier Dashboard
        Route::get('/dashboard', [SupplierDashboardController::class, 'index'])->name('dashboard');

        // Incoming Goods (Supplier can only manage their own)
        Route::get('/incoming-goods', [SupplierDashboardController::class, 'incomingGoods'])->name('incoming-goods.index');
        Route::get('/incoming-goods/create', [SupplierDashboardController::class, 'createIncoming'])->name('incoming-goods.create');
        Route::post('/incoming-goods', [SupplierDashboardController::class, 'storeIncoming'])->name('incoming-goods.store');
        Route::get('/incoming-goods/{incomingGood}', [SupplierDashboardController::class, 'showIncoming'])->name('incoming-goods.show');

        // Profile
        Route::get('/profile', [SupplierDashboardController::class, 'profile'])->name('profile');
        Route::patch('/profile', [SupplierDashboardController::class, 'updateProfile'])->name('profile.update');
    });
});


// CUSTOMER ROUTES

Route::middleware(['auth', 'verified', 'status', 'customer'])->group(function () {

    Route::prefix('customer')->name('customer.')->group(function () {

        // Customer Dashboard
        Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');

        // Outgoing Goods (Customer can only manage their own)
        Route::get('/outgoing-goods', [CustomerDashboardController::class, 'outgoingGoods'])->name('outgoing-goods.index');
        Route::get('/outgoing-goods/create', [CustomerDashboardController::class, 'createOutgoing'])->name('outgoing-goods.create');
        Route::post('/outgoing-goods', [CustomerDashboardController::class, 'storeOutgoing'])->name('outgoing-goods.store');
        Route::get('/outgoing-goods/{outgoingGood}', [CustomerDashboardController::class, 'showOutgoing'])->name('outgoing-goods.show');

        // ← NEW: Payment Upload Routes
        Route::get('/outgoing-goods/{outgoingGood}/upload-payment', [CustomerDashboardController::class, 'uploadPaymentForm'])->name('outgoing-goods.upload-payment-form');
        Route::post('/outgoing-goods/{outgoingGood}/upload-payment', [CustomerDashboardController::class, 'uploadPayment'])->name('outgoing-goods.upload-payment');

        // Profile
        Route::get('/profile', [CustomerDashboardController::class, 'profile'])->name('profile');
        Route::patch('/profile', [CustomerDashboardController::class, 'updateProfile'])->name('profile.update');
    });
});

// ============================================
// SHARED ROUTES (All Authenticated Users)
// ============================================
Route::middleware(['auth', 'verified', 'status'])->group(function () {

    // Profile Routes (Shared)
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/delete', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ============================================
// FALLBACK ROUTE (Optional)
// ============================================
Route::fallback(function () {
    abort(404, 'Page not found');
});

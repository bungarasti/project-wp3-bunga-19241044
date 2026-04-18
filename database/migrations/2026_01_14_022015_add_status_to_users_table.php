<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Status: pending, active, rejected, suspended
            $table->enum('status', ['pending', 'active', 'rejected', 'suspended'])->default('pending')->after('role');
            
            // Company/Business info
            $table->string('company_name')->nullable()->after('name');
            $table->string('phone')->nullable()->after('company_name');
            $table->text('address')->nullable()->after('phone');
            
            // Approval tracking
            $table->timestamp('approved_at')->nullable()->after('status');
            $table->unsignedBigInteger('approved_by')->nullable()->after('approved_at');
            $table->text('rejection_reason')->nullable()->after('approved_by');
            
            // Foreign key untuk approved_by
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropColumn([
                'status',
                'company_name',
                'phone',
                'address',
                'approved_at',
                'approved_by',
                'rejection_reason'
            ]);
        });
    }
};

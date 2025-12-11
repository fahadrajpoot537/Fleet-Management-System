<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add column to track unpaid balance with late fees
        Schema::table('driver_payments', function (Blueprint $table) {
            // Track if this payment is partial
            if (!Schema::hasColumn('driver_payments', 'is_partial_payment')) {
                $table->boolean('is_partial_payment')->default(false)->after('status');
            }
            
            // Track unpaid balance after this payment
            if (!Schema::hasColumn('driver_payments', 'unpaid_balance')) {
                $table->decimal('unpaid_balance', 10, 2)->default(0)->after('total_amount');
            }
            
            // Track late fee amount separately
            if (!Schema::hasColumn('driver_payments', 'late_fee_amount')) {
                $table->decimal('late_fee_amount', 10, 2)->default(0)->after('penalty_amount');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('driver_payments', function (Blueprint $table) {
            if (Schema::hasColumn('driver_payments', 'is_partial_payment')) {
                $table->dropColumn('is_partial_payment');
            }
            if (Schema::hasColumn('driver_payments', 'unpaid_balance')) {
                $table->dropColumn('unpaid_balance');
            }
            if (Schema::hasColumn('driver_payments', 'late_fee_amount')) {
                $table->dropColumn('late_fee_amount');
            }
        });
    }
};

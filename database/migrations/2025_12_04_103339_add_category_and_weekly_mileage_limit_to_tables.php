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
        // Add category to driver_ledgers table
        Schema::table('driver_ledgers', function (Blueprint $table) {
            $table->enum('category', [
                'security_deposit',
                'weekly_rent',
                'late_payment_penalty',
                'extra_mileage',
                'pcn_charges',
                'repairs_maintenance',
                'payment',
                'adjustment'
            ])->nullable()->after('entry_type');
        });

        // Add weekly_mileage_limit to bookings table
        Schema::table('bookings', function (Blueprint $table) {
            $table->integer('weekly_mileage_limit')->nullable()->after('assigned_mileage');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('driver_ledgers', function (Blueprint $table) {
            $table->dropColumn('category');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('weekly_mileage_limit');
        });
    }
};

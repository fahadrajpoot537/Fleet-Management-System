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
        Schema::table('cars', function (Blueprint $table) {
            // Rent price (for available, rented, repair, sold statuses)
            $table->decimal('rent_price', 10, 2)->nullable()->after('color');
            // Rent To Buy price (for rent_to_buy status)
            $table->decimal('rent_to_buy_price', 10, 2)->nullable()->after('rent_price');
            // Charge type (weekly/monthly) - for rent pricing
            $table->enum('charge_type', ['weekly', 'monthly'])->default('weekly')->after('rent_to_buy_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->dropColumn(['rent_price', 'rent_to_buy_price', 'charge_type']);
        });
    }
};

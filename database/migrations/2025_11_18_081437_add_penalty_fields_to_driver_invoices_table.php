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
        Schema::table('driver_invoices', function (Blueprint $table) {
            $table->decimal('penalty_amount', 10, 2)->default(0)->after('tax'); // Daily penalty amount
            $table->decimal('daily_penalty_rate', 10, 2)->default(15)->after('penalty_amount'); // Daily penalty rate (15$ per day)
            $table->date('penalty_calculated_until')->nullable()->after('daily_penalty_rate'); // Last date penalty was calculated
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('driver_invoices', function (Blueprint $table) {
            $table->dropColumn(['penalty_amount', 'daily_penalty_rate', 'penalty_calculated_until']);
        });
    }
};

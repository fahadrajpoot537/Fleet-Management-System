<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Small enhancement: Add is_waived flag to toggle penalties without deleting them
     */
    public function up(): void
    {
        Schema::table('invoice_penalties', function (Blueprint $table) {
            if (!Schema::hasColumn('invoice_penalties', 'is_waived')) {
                $table->boolean('is_waived')->default(false)->after('reason');
            }
            if (!Schema::hasColumn('invoice_penalties', 'waived_at')) {
                $table->timestamp('waived_at')->nullable()->after('is_waived');
            }
            if (!Schema::hasColumn('invoice_penalties', 'penalty_type')) {
                $table->string('penalty_type')->default('manual')->after('invoice_id'); // manual, mileage, late_fee
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoice_penalties', function (Blueprint $table) {
            if (Schema::hasColumn('invoice_penalties', 'is_waived')) {
                $table->dropColumn('is_waived');
            }
            if (Schema::hasColumn('invoice_penalties', 'waived_at')) {
                $table->dropColumn('waived_at');
            }
            if (Schema::hasColumn('invoice_penalties', 'penalty_type')) {
                $table->dropColumn('penalty_type');
            }
        });
    }
};


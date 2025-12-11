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
        // First, remove duplicate ledger entries (keep the first one, delete others)
        // This ensures har booking ka sirf 1 ledger entry
        $duplicates = \DB::table('driver_ledgers')
            ->select('booking_id', 'driver_id', \DB::raw('MIN(id) as min_id'))
            ->whereNotNull('booking_id')
            ->groupBy('booking_id', 'driver_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $duplicate) {
            // Delete all entries except the first one (minimum id)
            \DB::table('driver_ledgers')
                ->where('booking_id', $duplicate->booking_id)
                ->where('driver_id', $duplicate->driver_id)
                ->where('id', '!=', $duplicate->min_id)
                ->delete();
        }

        // Now add unique constraint: one ledger entry per booking per driver
        Schema::table('driver_ledgers', function (Blueprint $table) {
            $table->unique(['booking_id', 'driver_id'], 'unique_booking_driver_ledger');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('driver_ledgers', function (Blueprint $table) {
            $table->dropUnique('unique_booking_driver_ledger');
        });
    }
};

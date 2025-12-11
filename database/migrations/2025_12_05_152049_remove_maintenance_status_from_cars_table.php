<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, update all cars with 'maintenance' status to 'repair'
        DB::table('cars')->where('status', 'maintenance')->update(['status' => 'repair']);
        
        // Then, modify the enum to remove 'maintenance' and keep 'repair'
        DB::statement("ALTER TABLE cars MODIFY COLUMN status ENUM('available', 'rented', 'repair', 'sold') DEFAULT 'available'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add 'maintenance' back to the enum
        DB::statement("ALTER TABLE cars MODIFY COLUMN status ENUM('available', 'rented', 'maintenance', 'repair', 'sold') DEFAULT 'available'");
        
        // Optionally, convert 'repair' back to 'maintenance' if needed
        // DB::table('cars')->where('status', 'repair')->update(['status' => 'maintenance']);
    }
};

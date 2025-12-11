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
        // Add 'repair' to the status enum
        DB::statement("ALTER TABLE cars MODIFY COLUMN status ENUM('available', 'rented', 'maintenance', 'repair', 'sold') DEFAULT 'available'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove 'repair' from the status enum
        DB::statement("ALTER TABLE cars MODIFY COLUMN status ENUM('available', 'rented', 'maintenance', 'sold') DEFAULT 'available'");
        
        // Update any cars with 'repair' status back to 'maintenance'
        DB::table('cars')->where('status', 'repair')->update(['status' => 'maintenance']);
    }
};

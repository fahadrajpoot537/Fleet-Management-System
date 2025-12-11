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
        // Add 'rent_to_buy' to the status ENUM
        DB::statement("ALTER TABLE cars MODIFY COLUMN status ENUM('available', 'rented', 'repair', 'sold', 'rent_to_buy') DEFAULT 'available'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove 'rent_to_buy' from the status ENUM
        DB::statement("ALTER TABLE cars MODIFY COLUMN status ENUM('available', 'rented', 'repair', 'sold') DEFAULT 'available'");
    }
};

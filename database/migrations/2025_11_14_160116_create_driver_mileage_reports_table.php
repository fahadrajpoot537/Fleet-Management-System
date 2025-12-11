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
        Schema::create('driver_mileage_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->foreignId('driver_id')->constrained()->onDelete('cascade');
            $table->foreignId('car_id')->constrained()->onDelete('cascade');
            $table->date('week_start_date'); // Start date of the week
            $table->date('week_end_date'); // End date of the week
            $table->integer('weekly_mileage'); // Mileage driven in this week
            $table->text('notes')->nullable();
            $table->timestamps();
            
            // Ensure one report per booking per week
            $table->unique(['booking_id', 'week_start_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_mileage_reports');
    }
};

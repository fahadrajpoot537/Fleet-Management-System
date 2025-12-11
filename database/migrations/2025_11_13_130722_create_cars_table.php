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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('make_model'); // Car Make & Model
            $table->string('registration_number')->unique(); // Car Registration Number
            $table->string('vin')->unique(); // VIN
            $table->string('chassis_number')->unique(); // Chassis Number
            $table->year('manufacturing_year'); // Manufacturing Year
            $table->string('plate')->unique(); // Plate
            $table->integer('odometer_reading')->default(0); // Current Odometer Reading (Mileage)
            $table->enum('fuel_type', ['petrol', 'diesel', 'electric', 'hybrid', 'cng', 'lpg']); // Fuel Type
            $table->integer('seating_capacity'); // Seating Capacity
            $table->enum('status', ['available', 'rented', 'maintenance', 'sold'])->default('available');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};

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
        Schema::create('website_cars', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Car display name
            $table->string('make_model'); // Make & Model
            $table->json('years')->nullable(); // Multiple years as JSON array
            $table->string('color')->nullable();
            $table->integer('seating_capacity')->nullable();
            $table->string('fuel_type')->nullable();
            $table->decimal('weekly_price', 10, 2)->nullable();
            $table->json('websites'); // ['arrowcarhire', 'mottocars']
            $table->string('image')->nullable(); // Main image
            $table->json('gallery')->nullable(); // Additional images
            $table->text('description')->nullable();
            $table->text('features')->nullable(); // Comma separated or JSON
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('website_cars');
    }
};

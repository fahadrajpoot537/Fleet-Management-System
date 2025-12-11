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
        Schema::create('car_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_id')->constrained()->onDelete('cascade');
            $table->enum('expense_type', ['repair', 'tax']); // Type of expense
            $table->decimal('amount', 10, 2); // Expense amount
            $table->date('expense_date'); // Date of expense
            $table->string('description')->nullable(); // Description of expense
            $table->text('notes')->nullable(); // Additional notes
            $table->string('month_year')->nullable(); // For monthly reporting (format: YYYY-MM)
            $table->timestamps();
            
            // Index for faster queries
            $table->index(['car_id', 'expense_date']);
            $table->index(['car_id', 'month_year']);
            $table->index('expense_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_expenses');
    }
};

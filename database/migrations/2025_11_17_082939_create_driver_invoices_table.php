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
        Schema::create('driver_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained()->onDelete('cascade');
            $table->foreignId('booking_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('invoice_number')->unique(); // Unique invoice number
            $table->date('invoice_date'); // Date of invoice
            $table->enum('period_type', ['weekly', 'monthly']); // Weekly or Monthly invoice
            $table->date('period_start_date'); // Start date of the period
            $table->date('period_end_date'); // End date of the period
            $table->decimal('subtotal', 10, 2)->default(0); // Subtotal amount
            $table->decimal('tax', 10, 2)->default(0); // Tax amount (if applicable)
            $table->decimal('total_amount', 10, 2); // Total invoice amount
            $table->enum('status', ['draft', 'sent', 'paid', 'overdue'])->default('draft'); // Invoice status
            $table->date('due_date'); // Due date for payment
            $table->date('paid_date')->nullable(); // Date when invoice was paid
            $table->text('notes')->nullable(); // Additional notes
            $table->timestamps();
            
            // Index for faster queries
            $table->index(['driver_id', 'invoice_date']);
            $table->index('invoice_number');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_invoices');
    }
};

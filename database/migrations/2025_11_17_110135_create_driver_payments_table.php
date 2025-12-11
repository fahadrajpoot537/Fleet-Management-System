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
        Schema::create('driver_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained()->onDelete('cascade');
            $table->foreignId('booking_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('invoice_id')->nullable()->constrained('driver_invoices')->onDelete('cascade');
            $table->string('payment_number')->unique(); // Unique payment number
            $table->enum('payment_type', ['weekly', 'monthly']); // Weekly or Monthly payment
            $table->date('payment_date'); // Date of payment
            $table->date('due_date'); // Due date for payment
            $table->date('paid_date')->nullable(); // Date when payment was made
            $table->decimal('base_amount', 10, 2)->default(0); // Base payment amount
            $table->decimal('penalty_amount', 10, 2)->default(0); // Penalty for late payment
            $table->decimal('fine_amount', 10, 2)->default(0); // Fine amount
            $table->decimal('challan_amount', 10, 2)->default(0); // Challan (traffic ticket) amount
            $table->decimal('right_off_amount', 10, 2)->default(0); // Right-off amount (to remove penalty/fine)
            $table->decimal('total_amount', 10, 2); // Total amount after all adjustments
            $table->enum('status', ['pending', 'paid', 'overdue', 'right_off'])->default('pending');
            $table->text('penalty_reason')->nullable(); // Reason for penalty
            $table->text('right_off_reason')->nullable(); // Reason for right-off
            $table->text('challan_details')->nullable(); // Challan details
            $table->text('notes')->nullable(); // Additional notes
            $table->timestamps();
            
            // Indexes for faster queries
            $table->index(['driver_id', 'payment_date']);
            $table->index('payment_number');
            $table->index('status');
            $table->index('due_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_payments');
    }
};

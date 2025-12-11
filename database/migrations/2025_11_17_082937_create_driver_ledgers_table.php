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
        Schema::create('driver_ledgers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained()->onDelete('cascade');
            $table->foreignId('booking_id')->nullable()->constrained()->onDelete('cascade');
            $table->enum('entry_type', ['charge', 'payment', 'adjustment']); // Type of ledger entry
            $table->enum('period_type', ['weekly', 'monthly']); // Weekly or Monthly period
            $table->date('period_start_date'); // Start date of the period
            $table->date('period_end_date'); // End date of the period
            $table->string('description'); // Description of the entry
            $table->decimal('debit', 10, 2)->default(0); // Amount charged/debited
            $table->decimal('credit', 10, 2)->default(0); // Amount paid/credited
            $table->decimal('balance', 10, 2)->default(0); // Running balance
            $table->string('reference_number')->nullable(); // Reference number (invoice, receipt, etc.)
            $table->text('notes')->nullable(); // Additional notes
            $table->timestamps();
            
            // Index for faster queries
            $table->index(['driver_id', 'period_start_date']);
            $table->index('booking_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_ledgers');
    }
};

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
        Schema::table('driver_invoices', function (Blueprint $table) {
            // Invoice type: driver, maintenance, insurance_company
            $table->enum('invoice_type', ['driver', 'maintenance', 'insurance_company'])->default('driver')->after('invoice_number');
            
            // Parent invoice for sub-invoices
            $table->foreignId('parent_invoice_id')->nullable()->after('booking_id')->constrained('driver_invoices')->onDelete('cascade');
            
            // Car selection
            $table->foreignId('car_id')->nullable()->after('parent_invoice_id')->constrained('cars')->onDelete('set null');
            
            // Discount amount
            $table->decimal('discount', 10, 2)->default(0)->after('tax');
            
            // Challan/PCN number
            $table->string('challan_number')->nullable()->after('discount');
            
            // Right-off fields
            $table->decimal('right_off_amount', 10, 2)->default(0)->after('challan_number');
            $table->text('right_off_reason')->nullable()->after('right_off_amount');
            
            // Make period_type nullable (not all invoices need periods)
            $table->enum('period_type', ['weekly', 'monthly'])->nullable()->change();
            
            // Make period dates nullable
            $table->date('period_start_date')->nullable()->change();
            $table->date('period_end_date')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('driver_invoices', function (Blueprint $table) {
            $table->dropForeign(['parent_invoice_id']);
            $table->dropForeign(['car_id']);
            $table->dropColumn([
                'invoice_type',
                'parent_invoice_id',
                'car_id',
                'discount',
                'challan_number',
                'right_off_amount',
                'right_off_reason'
            ]);
            $table->enum('period_type', ['weekly', 'monthly'])->nullable(false)->change();
            $table->date('period_start_date')->nullable(false)->change();
            $table->date('period_end_date')->nullable(false)->change();
        });
    }
};

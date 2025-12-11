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
        Schema::table('cars', function (Blueprint $table) {
            // Remove odometer_reading column
            $table->dropColumn('odometer_reading');
            
            // Add new date fields
            $table->date('mot')->nullable()->after('plate');
            $table->date('phv')->nullable()->after('mot');
            $table->date('road_tax')->nullable()->after('phv');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            // Remove new date fields
            $table->dropColumn(['mot', 'phv', 'road_tax']);
            
            // Add back odometer_reading column
            $table->integer('odometer_reading')->default(0)->after('plate');
        });
    }
};

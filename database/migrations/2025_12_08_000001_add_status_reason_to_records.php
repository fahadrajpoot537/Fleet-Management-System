<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('cars')) {
            Schema::table('cars', function (Blueprint $table) {
                if (!Schema::hasColumn('cars', 'status_reason')) {
                    $table->text('status_reason')->nullable()->after('status');
                }
            });
        }

        if (Schema::hasTable('driver_invoices')) {
            Schema::table('driver_invoices', function (Blueprint $table) {
                if (!Schema::hasColumn('driver_invoices', 'status_reason')) {
                    $table->text('status_reason')->nullable()->after('status');
                }
            });
        }

        if (Schema::hasTable('driver_payments')) {
            Schema::table('driver_payments', function (Blueprint $table) {
                if (!Schema::hasColumn('driver_payments', 'status_reason')) {
                    $table->text('status_reason')->nullable()->after('status');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('cars')) {
            Schema::table('cars', function (Blueprint $table) {
                if (Schema::hasColumn('cars', 'status_reason')) {
                    $table->dropColumn('status_reason');
                }
            });
        }

        if (Schema::hasTable('driver_invoices')) {
            Schema::table('driver_invoices', function (Blueprint $table) {
                if (Schema::hasColumn('driver_invoices', 'status_reason')) {
                    $table->dropColumn('status_reason');
                }
            });
        }

        if (Schema::hasTable('driver_payments')) {
            Schema::table('driver_payments', function (Blueprint $table) {
                if (Schema::hasColumn('driver_payments', 'status_reason')) {
                    $table->dropColumn('status_reason');
                }
            });
        }
    }
};

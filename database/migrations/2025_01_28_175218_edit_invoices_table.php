<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->integer('accounting_period_month')->nullable()->after('printed');
            $table->integer('accounting_period_year')->nullable()->after('accounting_period_month');
            $table->string('tax_mode', 10)->nullable()->after('accounting_period_year');
            $table->string('scheduling_type', 10)->nullable()->after('tax_mode');
            $table->integer('ordering')->nullable()->after('scheduling_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(
                [
                    'accounting_period_month',
                    'accounting_period_year',
                    'tax_mode',
                    'scheduling_type',
                    'ordering',
                ]
            );
        });
    }
};

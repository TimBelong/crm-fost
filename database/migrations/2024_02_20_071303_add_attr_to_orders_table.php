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
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('client_branch_id')->after('supplier_id')->references('id')->on('client_branches');
            $table->string('until_date')->after('order_number')->nullable();
            $table->string('hmg')->after('until_date')->nullable();
            $table->string('realization')->after('hmg')->nullable();
            $table->string('dph')->after('realization')->nullable();
            $table->string('note')->after('dph')->nullable();
            $table->string('order')->after('note')->nullable();
            $table->string('invoice_number')->after('order')->nullable();
            $table->string('invoice_date')->after('invoice_number')->nullable();
            $table->string('workers_quantity')->after('invoice_date')->nullable();
            $table->string('working_hours')->after('workers_quantity')->nullable();
            $table->string('price_per_hour')->after('working_hours')->nullable();
            $table->string('price_total')->after('price_per_hour')->nullable();
            $table->string('warehouse')->after('price_total')->nullable();
            $table->string('material')->after('warehouse')->nullable();
            $table->string('delivery')->after('material')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('client_branch_id');
            $table->dropColumn('until_date');
            $table->dropColumn('hmg');
            $table->dropColumn('realization');
            $table->dropColumn('dph');
            $table->dropColumn('note');
            $table->dropColumn('order');
            $table->dropColumn('invoice_number');
            $table->dropColumn('invoice_date');
            $table->dropColumn('workers_quantity');
            $table->dropColumn('working_hours');
            $table->dropColumn('price_per_hour');
            $table->dropColumn('price_total');
            $table->dropColumn('warehouse');
            $table->dropColumn('material');
            $table->dropColumn('delivery');
        });
    }
};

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
            $table->string('fault_of_others')->nullable()->after('invoice_number');
            $table->string('fault_of_branch')->nullable()->after('fault_of_others');
            $table->string('delivery_25')->nullable()->after('delivery');
            $table->string('total')->nullable()->after('delivery_25');
            $table->unsignedBigInteger('client_branch_id')->nullable()->after('company_id')->change();
            $table->unsignedBigInteger('supplier_id')->nullable()->after('client_branch_id')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('fault_of_others');
            $table->dropColumn('fault_of_branch');
            $table->dropColumn('delivery_25');
            $table->dropColumn('total');
        });
    }
};

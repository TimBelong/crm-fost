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
            $table->smallInteger('has_invoice')->nullable()->after('status');
            $table->string('order_number')->nullable()->change();
            $table->string('internal_number')->nullable()->after('order_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('has_invoice');
            $table->dropColumn('internal_number');
            $table->string('order_number')->nullable(false)->change();
        });
    }
};

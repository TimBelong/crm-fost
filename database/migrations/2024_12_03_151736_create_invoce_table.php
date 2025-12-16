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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_branch_id')->constrained('client_branches')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();
            $table->dateTime('date')->nullable(false);
            $table->unsignedInteger('workers_qty')->nullable(false);
            $table->float('working_hours')->nullable(false);
            $table->foreignId('wage_rate_id')->constrained('wage_rates')->cascadeOnDelete();
            $table->unsignedInteger('wage_rate_coefficient')->nullable(false);
            $table->foreignId('transportation_id')->nullable()->constrained('transportation')->nullOnDelete();
            $table->float('transportation_discount')->nullable();
            $table->text('work_description')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::create('invoice_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_orders');
        Schema::dropIfExists('invoice_items');
        Schema::dropIfExists('invoices');
    }
};

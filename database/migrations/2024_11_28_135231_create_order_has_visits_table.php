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
        Schema::create('order_has_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders');
            $table->foreignId('visit_id')->constrained('visits_schedule');
            $table->timestamps();

        });

        DB::transaction(function () {
            $orders = DB::table('orders')->whereNotNull('visit_date_id')->get();

            foreach ($orders as $order) {
                DB::table('order_has_visits')->insert([
                      'order_id' => $order->id,
                      'visit_id' => $order->visit_date_id,
                      'created_at' => now(),
                      'updated_at' => now(),
                ]);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_has_visits');
    }
};

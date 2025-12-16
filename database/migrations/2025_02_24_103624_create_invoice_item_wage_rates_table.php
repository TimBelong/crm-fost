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
        Schema::create('invoice_item_wage_rates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('invoice_item_id');
            $table->unsignedBigInteger('wage_rate_id');
            $table->timestamps();

            $table->foreign('invoice_item_id')->references('id')->on('invoice_items');
            $table->foreign('wage_rate_id')->references('id')->on('wage_rates');
        });

        DB::table('invoice_items')->whereNotNull('wage_rate_id')->get()->each(function ($item) {
            DB::table('invoice_item_wage_rates')->insert(
                [
                    'invoice_item_id' => $item->id,
                    'wage_rate_id' => $item->wage_rate_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        });

        Schema::table('invoice_items', function (Blueprint $table) {
            $table->dropForeign(['wage_rate_id']);
            $table->dropColumn('wage_rate_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoice_items', function (Blueprint $table) {
            $table->unsignedBigInteger('wage_rate_id')->nullable();
            $table->foreign('wage_rate_id')->references('id')->on('wage_rates')->onDelete('cascade');
        });

        DB::table('invoice_item_wage_rates')->get()->each(function ($item) {
            DB::table('invoice_items')->where('id', $item->invoice_item_id)->update(
                [
                    'wage_rate_id' => $item->wage_rate_id,
                ]
            );
        });

        Schema::dropIfExists('invoice_item_wage_rates');
    }
};

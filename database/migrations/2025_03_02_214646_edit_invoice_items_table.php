<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('invoice_item_wage_rates', function (Blueprint $table) {
            $table->float('working_hours')->nullable()->after('wage_rate_id');
        });

        DB::table('invoice_items')->get()->each(function ($item) {
            $wageRateRelations = DB::table('invoice_item_wage_rates')
                ->where('invoice_item_id', $item->id)
                ->get();

            foreach ($wageRateRelations as $relation) {
                DB::table('invoice_item_wage_rates')
                    ->where('id', $relation->id)
                    ->update(
                        [
                            'working_hours' => $item->working_hours,
                            'updated_at' => now(),
                        ]
                    );
            }

            if ($wageRateRelations->count() === 0 && !is_null($item->working_hours)) {
                \Log::warning("Invoice item #{$item->id} has working_hours but no wage rate relations.");
            }
        });

        Schema::table('invoice_items', function (Blueprint $table) {
            $table->dropColumn('working_hours');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoice_items', function (Blueprint $table) {
            $table->float('working_hours')->nullable()->after('workers_qty');
        });

        $invoiceItems = DB::table('invoice_items')->pluck('id');

        foreach ($invoiceItems as $itemId) {
            $relation = DB::table('invoice_item_wage_rates')
                ->where('invoice_item_id', $itemId)
                ->whereNotNull('working_hours')
                ->first();

            if ($relation) {
                DB::table('invoice_items')
                    ->where('id', $itemId)
                    ->update(
                        [
                            'working_hours' => $relation->working_hours,
                        ]
                    );
            }
        }

        Schema::table('invoice_item_wage_rates', function (Blueprint $table) {
            $table->dropColumn('working_hours');
        });
    }
};
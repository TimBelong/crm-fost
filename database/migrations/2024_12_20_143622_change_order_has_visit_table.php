<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('order_has_visits', function (Blueprint $table) {
            // Drop the existing foreign keys
            $table->dropForeign('order_has_visits_order_id_foreign');
            $table->dropForeign('order_has_visits_visit_id_foreign');

            // Add the new foreign keys with cascade on delete
            $table->foreign('order_id')
                ->references('id')->on('orders')
                ->cascadeOnDelete();

            $table->foreign('visit_id')
                ->references('id')->on('visits_schedule')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
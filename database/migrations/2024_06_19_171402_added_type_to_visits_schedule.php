<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('visits_schedule', function (Blueprint $table) {
            $table->string('type')->nullable();
        });

        DB::statement("
        UPDATE visits_schedule
        SET type = COALESCE(
            (
                SELECT type
                FROM orders
                WHERE visits_schedule.id = orders.visit_date_id
                ORDER BY id
                LIMIT 1
            ), 
            'cumulative'
        )
    ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visits_schedule', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};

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
        Schema::table('invoice_items', function (Blueprint $table) {
            $table->dropColumn('date');

            $table->foreignId('visit_date_id')
                ->after('invoice_id')
                ->nullable(false)
                ->constrained('visits_schedule')
                ->cascadeOnDelete();;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoice_items', function (Blueprint $table) {
            $table->dropForeign(['visit_date_id']);
            $table->dropColumn('visit_date_id');

            $table->dateTime('date')->nullable(false);
        });
    }
};

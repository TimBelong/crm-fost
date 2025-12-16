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
        Schema::table('visits_schedule', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_visit_id')->nullable()->after('id');
            $table->foreign('parent_visit_id')->references('id')->on('visits_schedule')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visits_schedule', function (Blueprint $table) {
            $table->dropForeign(['parent_visit_id']);
            $table->dropColumn(['parent_id']);
        });
    }
};

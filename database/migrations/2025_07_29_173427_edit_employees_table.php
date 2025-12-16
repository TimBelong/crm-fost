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
        Schema::table('employees', function (Blueprint $table) {
            $table->unsignedBigInteger('overtime_rate')->nullable()->after('last_online_time');
            $table->unsignedBigInteger('day_shift_rate')->nullable()->after('overtime_rate');
            $table->unsignedBigInteger('night_shift_rate')->nullable()->after('day_shift_rate');

            $table->foreign('overtime_rate')->references('id')->on('wage_rates')->onDelete('set null');
            $table->foreign('day_shift_rate')->references('id')->on('wage_rates')->onDelete('set null');
            $table->foreign('night_shift_rate')->references('id')->on('wage_rates')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['overtime_rate']);
            $table->dropForeign(['day_shift_rate']);
            $table->dropForeign(['night_shift_rate']);

            $table->dropColumn(['overtime_rate', 'day_shift_rate', 'night_shift_rate']);
        });
    }
};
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
        Schema::table('wage_rates', function (Blueprint $table) {
            $table->smallInteger('day_rate_default')->nullable()->after('amount');
            $table->smallInteger('night_rate_default')->nullable()->after('day_rate_default');
            $table->smallInteger('overtime_rate_default')->nullable()->after('night_rate_default');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wage_rates', function (Blueprint $table) {
            $table->dropColumn(['day_rate_default', 'night_rate_default', 'overtime_rate_default']);
        });
    }
};
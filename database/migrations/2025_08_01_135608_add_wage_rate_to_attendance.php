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
        Schema::create('attendance_wage_rates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('attendance_id')->nullable();
            $table->unsignedBigInteger('wage_rate_id')->nullable();
            $table->foreign('attendance_id')->references('id')->on('shift_attendance');;
            $table->foreign('wage_rate_id')->references('id')->on('wage_rates');;
            $table->timestamps();
        });

        Schema::table('shift_attendance', function (Blueprint $table) {
            $table->dropColumn('wage_per_hour');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_wage_rates');
        Schema::table('shift_attendance', function (Blueprint $table) {
            $table->decimal('wage_per_hour', 10)->nullable()->after('shift_id');
        });
    }
};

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
            $table->boolean('is_driver')->default(false)->after('night_shift_rate');
            $table->date('driver_license_expiry_date')->nullable()->after('is_driver');
            $table->string('license_driver_number')->nullable()->after('driver_license_expiry_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['is_driver', 'driver_license_expiry_date', 'license_driver_number']);
        });
    }
};

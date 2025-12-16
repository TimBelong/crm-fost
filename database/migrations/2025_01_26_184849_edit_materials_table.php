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
        Schema::table('materials', function (Blueprint $table) {
            $table->string('package_size', 100)->after('name')->nullable();
            $table->string('package_price', 100)->after('package_size')->nullable();
            $table->string('package_absolut_size', 100)->after('package_price')->nullable();
            $table->string('package_absolut_price', 100)->after('package_absolut_size')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            $table->dropColumn('package_size');
            $table->dropColumn('package_price');
            $table->dropColumn('package_absolut_size');
            $table->dropColumn('package_absolut_price');
        });
    }
};

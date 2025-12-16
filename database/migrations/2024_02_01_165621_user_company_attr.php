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
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('active_company_id')->nullable(false)->default(1)->after('email');
            $table->foreign('active_company_id')->references('id')->on('companies');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('status', 30)->nullable(false)->after('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
//        Schema::table('users', function (Blueprint $table) {
//            $table->dropColumn('active_company_id');
//        });
    }
};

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
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropColumn('name');
            $table->string('company_name')->nullable(false)->after('id');
            $table->string('activity')->nullable(false)->after('company_name');
            $table->string('contact_person')->nullable(false)->after('activity');
            $table->string('phone')->nullable(false)->after('contact_person');
            $table->string('email')->nullable(false)->after('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropColumn('company_name');
            $table->dropColumn('activity');
            $table->dropColumn('contact_person');
            $table->dropColumn('phone');
            $table->dropColumn('email');
        });
    }
};

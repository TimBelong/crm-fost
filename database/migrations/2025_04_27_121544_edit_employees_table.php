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
            $table->date('contract_valid_from')->nullable()->after('rest_permit_valid_date');
            $table->date('contract_valid_until')->nullable()->after('contract_valid_from');
            $table->smallInteger('residence_permit')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['contract_valid_from', 'contract_valid_until']);
            $table->string('residence_permit')->nullable()->change();
        });
    }
};

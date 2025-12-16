<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migration.
     *
     */
    public function up()
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dateTime('last_online_time')->nullable()->after('rest_permit_valid_date');
        });
    }

    /**
     * Reverse the migration.
     *
     */
    public function down()
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('last_online_time');
        });
    }
};
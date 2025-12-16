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
            $table->boolean('manager_approved')->nullable()->after('status');
            $table->boolean('admin_approved')->nullable()->after('manager_approved');
        });

        Schema::table('files', function (Blueprint $table) {
            $table->string('order_status')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visits_schedule', function (Blueprint $table) {
            $table->dropColumn('manager_approved');
            $table->dropColumn('admin_approved');
        });

        Schema::table('files', function (Blueprint $table) {
            $table->dropColumn('order_status');
        });
    }
};

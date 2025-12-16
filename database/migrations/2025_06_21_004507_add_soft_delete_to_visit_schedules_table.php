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
            $table->softDeletes()
                ->after('updated_at')
                ->comment('Soft delete column to mark visits as deleted without removing them from the database');
            $table->index(['deleted_at'], 'visits_schedule_deleted_at_index')
                ->comment('Index for soft delete column to improve query performance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visits_schedule', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropIndex('visits_schedule_deleted_at_index');
        });
    }
};

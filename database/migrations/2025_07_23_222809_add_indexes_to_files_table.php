<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexesToFilesTable extends Migration
{
    public function up(): void
    {
        Schema::table('files', function (Blueprint $table) {
            $table->index('relation_id');
            $table->index('relation_type');
            $table->index('type');
            $table->index('deleted_at');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('files', function (Blueprint $table) {
            $table->dropIndex(['relation_id']);
            $table->dropIndex(['relation_type']);
            $table->dropIndex(['type']);
            $table->dropIndex(['deleted_at']);
            $table->dropIndex(['created_at']);
        });
    }
}

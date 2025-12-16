<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mail_sync_cursors', function (Blueprint $table) {
            $table->id();
            $table->string('upn');
            $table->string('mail_folder_id')->default('inbox');
            $table->text('cursor')->nullable();
            $table->timestamps();

            $table->index('upn');
            $table->index('mail_folder_id');
            $table->unique(['upn', 'mail_folder_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mail_sync_cursors');
    }
};

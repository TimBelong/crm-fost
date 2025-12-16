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
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['priority_id']);
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->renameColumn('priority_id', 'priority');
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->string('priority')->change();
        });

        Schema::dropIfExists('ticket_priorities');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->unsignedBigInteger('priority_id')->after('status_id');
            $table->foreign('priority_id')->references('id')->on('ticket_priorities')->onDelete('cascade');
            $table->renameColumn('priority', 'priority_id');
        });

        Schema::create('ticket_priorities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
    }
};

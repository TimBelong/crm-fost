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
        Schema::dropIfExists('ticket_has_categories');
        Schema::dropIfExists('ticket_categories');

        Schema::table('tickets', function (Blueprint $table) {
            $table->string('type')->nullable()->after('status_id');
            $table->integer('recurrence')->nullable()->after('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('ticket_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('ticket_has_categories', function (Blueprint $table) {
            $table->foreignId('ticket_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained('ticket_categories')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['type', 'recurrence']);
        });
    }
};

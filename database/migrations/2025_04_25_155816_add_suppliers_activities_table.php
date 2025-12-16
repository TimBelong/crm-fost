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
        Schema::create('supplier_activities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('supplier_has_activity', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers');
            $table->foreignId('activity_id')->constrained('supplier_activities');
        });

        Schema::table('suppliers', function (Blueprint $table) {
            $table->softDeletes();
            $table->dropColumn('activity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->string('activity')->nullable();
            $table->dropSoftDeletes();
        });

        Schema::dropIfExists('supplier_has_activity');
        Schema::dropIfExists('supplier_activities');
    }
};
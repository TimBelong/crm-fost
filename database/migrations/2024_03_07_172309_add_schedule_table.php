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
        Schema::create('visits_schedule', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_branch_id')->constrained('client_branches');
            $table->dateTime('date');
            $table->string('status');
            $table->timestamps();
        });

        Schema::create('visits_schedule_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_schedule_id')->constrained('visits_schedule');
            $table->foreignId('service_id')->constrained('services');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visits_schedule_services');
        Schema::dropIfExists('visits_schedule');
    }
};

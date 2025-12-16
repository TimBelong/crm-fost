<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('visit_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->constrained('visits_schedule')->cascadeOnDelete();
            $table->foreignId('supervisor_id')->constrained('employees')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('visit_group_routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_group_id')->constrained('visit_groups')->cascadeOnDelete();
            $table->string('hour_start')->nullable();
            $table->string('hour_end')->nullable();
            $table->string('type')->nullable();
            $table->string('note')->nullable();
            $table->timestamps();
        });

        Schema::create('visit_attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_group_id')->constrained('visit_groups')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->string('from')->nullable();
            $table->string('to')->nullable();
            $table->integer('hours')->nullable();
            $table->string('wage_per_hour')->nullable();
            $table->float('total')->nullable();
            $table->date('paid')->nullable();
            $table->string('note', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('visit_attendance');
        Schema::dropIfExists('visit_group_routes');
        Schema::dropIfExists('visit_groups');
    }
};


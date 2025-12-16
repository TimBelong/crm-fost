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
        Schema::create('calendar_holidays', function (Blueprint $table) {
            $table->id();
            $table->date('holiday_date')->unique()->comment('Date of the public holiday');
            $table->string('name')->comment('Name of the holiday');
            $table->boolean('is_active')->default(true)->comment('Whether this holiday is currently active');
            $table->timestamps();
            
            $table->index('holiday_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calendar_holidays');
    }
};

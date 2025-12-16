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
        Schema::create('wage_rate_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wage_rate_id')->constrained('wage_rates')->onDelete('cascade');
            $table->time('time_start')->nullable()->comment('Daily time window start (supports crossing midnight)');
            $table->time('time_end')->nullable()->comment('Daily time window end (supports crossing midnight)');
            $table->tinyInteger('days_mask')->nullable()->comment('Bitmask of weekdays (1=Monday, 2=Tuesday, 4=Wednesday, 8=Thursday, 16=Friday, 32=Saturday, 64=Sunday)');
            $table->boolean('requires_weekend')->default(false)->comment('Rule applies only on weekends');
            $table->boolean('applies_on_holiday')->default(false)->comment('Rule applies on public holidays');
            $table->boolean('requires_emergency')->default(false)->comment('Rule applies only during emergencies');
            $table->boolean('hardmatch')->default(false)->comment('High-priority specific rule');
            $table->integer('priority')->default(0)->comment('Rule priority (higher = more specific)');
            $table->timestamps();
            
            $table->index(['wage_rate_id', 'priority']);
            $table->index(['time_start', 'time_end']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wage_rate_rules');
    }
};

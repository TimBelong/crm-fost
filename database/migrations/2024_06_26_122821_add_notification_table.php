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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('client_id')->nullable();
            $table->foreign('client_id')->references('id')->on('clients');

            $table->unsignedBigInteger('visit_id')->nullable();
            $table->foreign('visit_id')->references('id')->on('visits_schedule');

            $table->string('type', 255)->nullable(false);
            $table->string('contact_type', 255)->nullable(false);
            $table->string('status', 255)->nullable(false);
            $table->text('content')->nullable();
            $table->string('contact', 255)->nullable();
            $table->unsignedInteger('user')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
        });

        Schema::create('clients_settings', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('client_id')->nullable(false);
            $table->foreign('client_id')->references('id')->on('clients');
            $table->string('email_address', 255)->nullable();
            $table->string('phone_number', 255)->nullable();
            $table->smallInteger('sms_notifications');
            $table->smallInteger('email_notifications');
            $table->smallInteger('push_notifications');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients_settings');
        Schema::dropIfExists('notifications');
    }
};

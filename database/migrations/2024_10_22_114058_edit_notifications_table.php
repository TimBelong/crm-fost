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
        Schema::table('notifications', function (Blueprint $table) {
            $table->unsignedBigInteger('client_id')->after('status')->nullable()->change();
            $table->unsignedBigInteger('visit_id')->after('client_id')->nullable()->change();
            $table->unsignedBigInteger('ticket_id')->after('visit_id')->nullable()->change();
            $table->unsignedBigInteger('employee_id')->after('ticket_id')->nullable()->change();
            $table->unsignedBigInteger('supervisor_id')->after('employee_id')->nullable()->change();
            $table->unsignedBigInteger('user')->after('supervisor_id')->nullable()->change();

            $table->dateTime('remind_date')->after('user')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->unsignedBigInteger('client_id')->after('updated_at')->nullable()->change();
            $table->unsignedBigInteger('visit_id')->after('client_id')->nullable()->change();
            $table->unsignedBigInteger('ticket_id')->after('visit_id')->nullable()->change();
            $table->unsignedBigInteger('employee_id')->after('ticket_id')->nullable()->change();
            $table->unsignedBigInteger('supervisor_id')->after('employee_id')->nullable()->change();
            $table->unsignedBigInteger('user')->after('supervisor_id')->nullable()->change();

            $table->dropColumn('remind_date');
        });
    }
};

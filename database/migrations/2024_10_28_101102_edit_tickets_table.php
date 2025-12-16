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
            $table->string('status')->nullable()->after('department_id');
        });

        DB::table('tickets')->where('status_id', 1)->update(['status' => 'open']);
        DB::table('tickets')->where('status_id', 2)->update(['status' => 'in progress']);
        DB::table('tickets')->where('status_id', 3)->update(['status' => 'resolved']);
        DB::table('tickets')->where('status_id', 4)->update(['status' => 'closed']);
        DB::table('tickets')->where('status_id', 5)->update(['status' => 'reopened']);

        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['status_id']);
            $table->dropColumn('status_id');
        });

        Schema::dropIfExists('ticket_statuses');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('ticket_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('cs');
            $table->string('en');
            $table->string('de');
            $table->timestamps();
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('status_id')->nullable()->constrained('ticket_statuses');
            $table->dropColumn('status');
        });
    }
};

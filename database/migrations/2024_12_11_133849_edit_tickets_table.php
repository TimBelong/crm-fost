<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\TicketStatuses;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('tickets')
            ->where('status', '=', 'in progress')
            ->update(['status' => TicketStatuses::IN_PROGRESS]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('tickets')
            ->where('status', '=', TicketStatuses::IN_PROGRESS)
            ->update(['status' => 'in progress']);
    }
};

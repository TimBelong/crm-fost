<?php

declare(strict_types=1);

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
        Schema::table('invoices', function (Blueprint $table) {
            $table->boolean('locked')->default(false)->after('client_branch_id');
            $table->boolean('printed')->default(false)->after('locked');
        });

        Schema::table('invoice_items', function (Blueprint $table) {
            $table->unsignedInteger('workers_qty')->nullable()->change();
            $table->double('working_hours')->nullable()->change();
            $table->foreignId('wage_rate_id')->nullable()->change();
            $table->unsignedInteger('wage_rate_coefficient')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn('locked');
            $table->dropColumn('printed');
        });
    }
};

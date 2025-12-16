<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('companies')->insert(
            [
                'name' => 'Foster 24 a.s.',
                'code' => 'fa',
                'logo' => 'fa-logo.png',
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('companies')->where('code', 'fa')->delete();
    }
};

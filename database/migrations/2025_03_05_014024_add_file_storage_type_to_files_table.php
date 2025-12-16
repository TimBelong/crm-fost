<?php

use App\Enums\FileStorageTypes;
use App\Models\Files;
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
        Schema::table('files', function (Blueprint $table) {
            $table->string('storage_type')->nullable();
        });

        Files::query()->where('storage_type', '=', null)->update(['storage_type' => FileStorageTypes::LOCAL]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('files', function (Blueprint $table) {
            $table->dropColumn('storage_type');
        });
    }
};

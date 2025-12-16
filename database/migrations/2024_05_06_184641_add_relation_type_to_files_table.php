<?php

use App\Models\Files;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('files', function (Blueprint $table) {
            $table->string('relation_type')->nullable()->after('relation_id');
            $table->text('blob')->nullable()->after('name');
            $table->softDeletes();
        });

        Files::query()
            ->where('type', '=', 'order')
            ->update(['relation_type' => 'order']);

        Files::query()
            ->where('type', '=', 'attachment')
            ->update(['relation_type' => 'order_attachment']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('files', function (Blueprint $table) {
            $table->dropColumn('relation_type');
            $table->dropColumn('blob');
            $table->dropSoftDeletes();
        });
    }
};

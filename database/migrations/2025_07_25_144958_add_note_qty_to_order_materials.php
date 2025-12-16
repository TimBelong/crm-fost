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
        Schema::table('order_has_materials', function (Blueprint $table) {
            $table->string('note')->nullable()->after('material_id');
            $table->float('qty')->default(1);
            $table->float('size')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_materials', function (Blueprint $table) {
            $table->dropColumn(['note', 'qty', 'size']);
        });
    }
};

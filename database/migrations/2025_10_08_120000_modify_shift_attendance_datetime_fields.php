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
        Schema::table('shift_attendance', function (Blueprint $table) {
            // Изменяем поле 'from' с string на datetime
            $table->datetime('from')->change();
            
            // Изменяем поле 'to' с string на datetime
            $table->datetime('to')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shift_attendance', function (Blueprint $table) {
            // Возвращаем поля обратно к string типу
            $table->string('from')->change();
            $table->string('to')->change();
        });
    }
};

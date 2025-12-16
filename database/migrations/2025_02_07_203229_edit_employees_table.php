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
        Schema::table('employees', function (Blueprint $table) {
            $table->string('id_document')->nullable()->after('phone');
            $table->date('id_doc_valid_date')->nullable()->after('id_document');
            $table->string('residence_permit')->nullable()->after('id_doc_valid_date');
            $table->date('rest_permit_valid_date')->nullable()->after('residence_permit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['id_document', 'id_doc_valid_date', 'residence_permit', 'rest_permit_valid_date']);
        });
    }
};

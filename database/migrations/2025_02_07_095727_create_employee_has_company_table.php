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
        Schema::create('employee_has_company', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
        });

        DB::table('employees')->select('id', 'company_id')->whereNotNull('company_id')->get()
            ->each(function ($employee) {
                DB::table('employee_has_company')->insert(
                    [
                        'employee_id' => $employee->id,
                        'company_id' => $employee->company_id,
                    ]
                );
            });

        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->dropColumn('company_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->foreignId('company_id')->nullable()->constrained('companies')->cascadeOnDelete();
        });

        DB::table('employee_has_company')->select('employee_id', 'company_id')->get()
            ->each(function ($record) {
                DB::table('employees')->where('id', $record->employee_id)->update(
                    [
                        'company_id' => $record->company_id,
                    ]
                );
            });

        Schema::dropIfExists('employee_has_company');
    }
};

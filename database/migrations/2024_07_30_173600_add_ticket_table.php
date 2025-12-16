<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    protected array $statuses = [
        ['name' => 'Open', 'cs' => 'Otevřeno', 'en' => 'Open', 'de' => 'Offen'],
        ['name' => 'In Progress', 'cs' => 'Vyřizuje se', 'en' => 'In Progress', 'de' => 'In Bearbeitung'],
        ['name' => 'Resolved', 'cs' => 'Vyřešeno', 'en' => 'Resolved', 'de' => 'Gelöst'],
        ['name' => 'Closed', 'cs' => 'Uzavřeno', 'en' => 'Closed', 'de' => 'Geschlossen'],
        ['name' => 'Reopened', 'cs' => 'Znovu otevřeno', 'en' => 'Reopened', 'de' => 'Wieder geöffnet'],
    ];

    protected array $priorities = [
        ['name' => 'Low', 'level' => 1, 'en' => 'Open', 'cs' => 'Nízká', 'de' => 'Niedrig'],
        ['name' => 'Normal', 'level' => 2, 'en' => 'Normal', 'cs' => 'Normální', 'de' => 'Normal'],
        ['name' => 'Medium', 'level' => 3, 'en' => 'Medium', 'cs' => 'Střední', 'de' => 'Mittel'],
        ['name' => 'High', 'level' => 4, 'en' => 'High', 'cs' => 'Vysoká', 'de' => 'Hoch'],
        ['name' => 'Urgent', 'level' => 5, 'en' => 'Urgent', 'cs' => 'Naléhavá', 'de' => 'Dringend'],
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ticket_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('cs');
            $table->string('en');
            $table->string('de');
            $table->timestamps();
        });

        foreach ($this->statuses as $status) {
            DB::table('ticket_statuses')->insert($status);
        }

        Schema::create('ticket_priorities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('level');
            $table->string('cs');
            $table->string('en');
            $table->string('de');
            $table->timestamps();
        });

        foreach ($this->priorities as $priority) {
            DB::table('ticket_priorities')->insert($priority);
        }

        Schema::create('ticket_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->text('content');
            $table->foreignId('company_id')->nullable()->constrained('companies');
            $table->foreignId('department_id')->nullable()->constrained('departments');
            $table->foreignId('status_id')->nullable()->constrained('ticket_statuses');
            $table->foreignId('priority_id')->nullable()->constrained('ticket_priorities');
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamp('due_date')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamp('reopened_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });


        Schema::create('ticket_has_departments', function (Blueprint $table) {
            $table->foreignId('ticket_id')->constrained('tickets');
            $table->foreignId('department_id')->constrained('departments');
            $table->timestamps();
        });

        Schema::create('ticket_has_assignees', function (Blueprint $table) {
            $table->foreignId('ticket_id')->constrained('tickets');
            $table->foreignId('employee_id')->constrained('employees');
            $table->timestamps();
        });

//        Schema::create('ticket_has_categories', function (Blueprint $table) {
//            $table->foreignId('ticket_id')->constrained('tickets');
//            $table->foreignId('category_id')->constrained('ticket_categories');
//            $table->timestamps();
//        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_has_categories');
        Schema::dropIfExists('ticket_has_assignees');
        Schema::dropIfExists('ticket_has_departments');
        Schema::dropIfExists('tickets');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('ticket_categories');
        Schema::dropIfExists('ticket_priorities');
        Schema::dropIfExists('ticket_statuses');
    }
};

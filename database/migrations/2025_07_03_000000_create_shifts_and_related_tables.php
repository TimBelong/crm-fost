<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('visit_attendance')) {
            Schema::table('visit_attendance', function (Blueprint $table) {
                try { $table->dropForeign(['visit_group_id']); } catch (Throwable $e) {}
            });
        }
        if (Schema::hasTable('visit_group_routes')) {
            Schema::table('visit_group_routes', function (Blueprint $table) {
                try { $table->dropForeign(['visit_group_id']); } catch (Throwable $e) {}
            });
        }
        if (Schema::hasTable('visit_attendance')) {
            Schema::table('visit_attendance', function (Blueprint $table) {
                try { $table->dropForeign(['employee_id']); } catch (Throwable $e) {}
            });
        }
        if (Schema::hasTable('visit_groups')) {
            Schema::table('visit_groups', function (Blueprint $table) {
                try { $table->dropForeign(['visit_id']); } catch (Throwable $e) {}
                try { $table->dropForeign(['supervisor_id']); } catch (Throwable $e) {}
            });
        }

        foreach (['visit_attendance', 'visit_group_routes', 'visit_groups'] as $table) {
            if (Schema::hasTable($table)) {
                Schema::drop($table);
            }
        }

        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->dateTime('date');
            $table->foreignId('supervisor_id')->constrained('employees');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('shift_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->constrained('visits_schedule')->cascadeOnDelete();
            $table->foreignId('shift_id')->constrained('shifts')->cascadeOnDelete();
        });

        Schema::create('shift_attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shift_id')->constrained('shifts')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->tinyInteger('absence')->default(0);
            $table->string('from');
            $table->string('to');
            $table->integer('hours');
            $table->string('wage_per_hour')->nullable();
            $table->float('total')->nullable();
            $table->date('paid')->nullable();
            $table->string('note')->nullable();
            $table->timestamps();
        });

        Schema::create('shift_routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shift_id')->constrained('shifts')->cascadeOnDelete();
            $table->string('hour_start')->nullable();
            $table->string('hour_end')->nullable();
            $table->string('type')->nullable();
            $table->string('note');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shift_routes');
        Schema::dropIfExists('shift_attendance');
        Schema::dropIfExists('shift_visits');
        Schema::dropIfExists('shifts');
    }
}; 
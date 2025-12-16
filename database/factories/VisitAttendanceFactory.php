<?php

namespace Database\Factories;

use App\Models\VisitAttendance;
use App\Models\VisitGroups;
use App\Models\Employees;
use Illuminate\Database\Eloquent\Factories\Factory;

class VisitAttendanceFactory extends Factory
{
    protected $model = VisitAttendance::class;

    public function definition(): array
    {
        return [
            'visit_group_id' => VisitGroups::factory(),
            'employee_id' => Employees::factory(),
        ];
    }
}
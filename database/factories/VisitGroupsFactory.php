<?php

namespace Database\Factories;

use App\Models\VisitGroups;
use App\Models\Employees;
use App\Models\VisitsSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;

class VisitGroupsFactory extends Factory
{
    protected $model = VisitGroups::class;

    public function definition(): array
    {
        return [
            'visit_id' => VisitsSchedule::factory(),
            'supervisor_id' => Employees::factory(),
        ];
    }
}
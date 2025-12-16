<?php

namespace Database\Factories;

use App\Enums\VisitStatuses;
use App\Models\VisitsSchedule;
use App\Models\ClientBranches;
use Illuminate\Database\Eloquent\Factories\Factory;

class VisitsScheduleFactory extends Factory
{
    protected $model = VisitsSchedule::class;

    public function definition(): array
    {
        return [
            'client_branch_id' => ClientBranches::factory(),
            'date' => $this->faker->date('Y-m-d'),
            'status' => VisitStatuses::NEW,
        ];
    }
}
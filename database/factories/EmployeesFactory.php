<?php

namespace Database\Factories;

use App\Models\Employees;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeesFactory extends Factory
{
    protected $model = Employees::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'pin' => $this->faker->unique()->numerify('######'),
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'id_document' => $this->faker->unique()->numerify('##########'),
        ];
    }
}
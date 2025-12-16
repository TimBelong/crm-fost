<?php

namespace Database\Factories;

use App\Models\Clients;
use App\Models\Companies;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientsFactory extends Factory
{
    protected $model = Clients::class;

    public function definition(): array
    {
        return [
            'company_id' => Companies::factory(),
            'name' => $this->faker->company,
        ];
    }
}
<?php

namespace Database\Factories;

use App\Models\Companies;
use App\Models\Orders;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrdersFactory extends Factory
{
    protected $model = Orders::class;

    public function definition(): array
    {
        return [
            'order_number' => (string)$this->faker->unique()->numberBetween(1000, 9999),
            'status' => $this->faker->randomElement(['pending', 'completed', 'cancelled']),
            'company_id' => Companies::factory(),
        ];
    }
}
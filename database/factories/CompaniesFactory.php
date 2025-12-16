<?php

namespace Database\Factories;

use App\Models\Companies;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Companies>
 */
class CompaniesFactory extends Factory
{
    protected $model = Companies::class;

    public function definition()
    {
        return [
            'type' => $this->faker->randomElement(['s.r.o.', 'a.s.', 'živnostník']),
            'name' => $this->faker->company,
            'code' => $this->faker->unique()->regexify('[A-Z0-9]{8}'),
            'logo' => $this->faker->imageUrl(),
        ];
    }
}

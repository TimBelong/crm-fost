<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Comments;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentsFactory extends Factory
{
    protected $model = Comments::class;

    public function definition()
    {
        return [
            'content' => $this->faker->sentence(), // Replace with the actual field name if different
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}

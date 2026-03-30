<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Degree;

class BatchFactory extends Factory
{
    public function definition(): array
    {
        return [
            'batch_id' => fake()->unique()->numerify('BATCH####'),
            'degree_id' => Degree::factory(),
        ];
    }
}




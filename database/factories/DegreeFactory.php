<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DegreeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Bachelor of Science', 'Bachelor of Arts', 'Master of Science']),
            'duration_years' => fake()->numberBetween(3, 5),
        ];
    }
}




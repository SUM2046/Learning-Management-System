<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Teacher;

class CourseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'teacher_id' => Teacher::factory(),
            'price' => fake()->randomFloat(2, 100, 1000),
            'individual_price' => fake()->randomFloat(2, 100, 1000),
            'status' => fake()->randomElement(['active', 'inactive']),
            'course_type' => fake()->randomElement(['degree', 'standalone']),
            'credits' => fake()->numberBetween(1, 6),
            'gpa_credits' => fake()->numberBetween(1, 6),
        ];
    }
}




<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Course;
use App\Models\Teacher;

class AssignmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'course_id' => Course::factory(),
            'teacher_id' => Teacher::factory(),
            'start_date' => fake()->dateTimeBetween('now', '+1 day'),
            'due_date' => fake()->dateTimeBetween('now', '+1 month'),
            'max_points' => fake()->numberBetween(10, 100),
            'type' => fake()->randomElement(['essay', 'quiz', 'project']),
            'allow_late_submission' => fake()->boolean(),
            'late_penalty_percentage' => fake()->randomFloat(2, 0, 20),
            'status' => fake()->randomElement(['published', 'draft', 'archived']),
        ];
    }
}


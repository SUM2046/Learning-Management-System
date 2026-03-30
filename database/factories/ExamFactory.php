<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Course;
use App\Models\Teacher;

class ExamFactory extends Factory
{
    public function definition(): array
    {
        $startTime = fake()->dateTimeBetween('now', '+1 month');
        $duration = fake()->numberBetween(30, 180);
        
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'course_id' => Course::factory(),
            'teacher_id' => Teacher::factory(),
            'type' => fake()->randomElement(['physical', 'online']),
            'start_time' => $startTime,
            'end_time' => (clone $startTime)->modify("+{$duration} minutes"),
            'duration_minutes' => $duration,
            'max_points' => fake()->numberBetween(50, 100),
            'location' => fake()->address(),
            'instructions' => fake()->paragraph(),
            'status' => fake()->randomElement(['draft', 'published', 'completed']),
        ];
    }
}


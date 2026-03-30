<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class TeacherFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'teacher_id' => fake()->unique()->numerify('T####'),
            'department' => fake()->randomElement(['Computer Science', 'Mathematics', 'Physics', 'Chemistry', 'Engineering']),
            'specialization' => fake()->words(3, true),
            'hire_date' => fake()->date(),
        ];
    }
}




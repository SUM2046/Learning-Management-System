<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Batch;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'student_id' => fake()->unique()->numerify('S####'),
            'batch_id' => Batch::factory(),
            'enrollment_date' => fake()->date(),
        ];
    }
}




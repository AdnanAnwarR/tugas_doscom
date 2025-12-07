<?php

namespace Database\Factories;

use App\Models\Assignment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubmissionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'assignment_id' => Assignment::factory(),
            'student_id' => User::factory()->create(['role' => 'student']),
            'file_path' => 'submissions/' . fake()->uuid() . '.pdf',
            'is_late' => fake()->boolean(),
            'submitted_at' => now(),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ExamAttempt>
 */
class ExamAttemptFactory extends Factory
{
    protected $model = ExamAttempt::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'exam_id' => Exam::factory(),
            'student_id' => User::factory()->create(['role' => 'student'])->id,
            'answers' => [
                [
                    'question_index' => 0,
                    'answer' => 'Sample answer',
                ],
            ],
            'score' => fake()->randomFloat(2, 0, 100),
            'started_at' => now()->subHour(),
        ];
    }
}

<?php

namespace App\Services;

use App\Models\Exam;

class ExamService
{
    /**
     * Create a new exam with questions validation
     */
    public function createExam(array $data): Exam
    {
        // Process questions to convert options from string to array
        if (isset($data['questions'])) {
            foreach ($data['questions'] as $key => $question) {
                if (isset($question['options']) && is_string($question['options'])) {
                    $data['questions'][$key]['options'] = array_filter(explode("\n", $question['options']));
                }
            }
        }

        return Exam::create($data);
    }

    /**
     * Update exam checking for attempts
     */
    public function updateExam(Exam $exam, array $data): Exam
    {
        // Process questions to convert options from string to array
        if (isset($data['questions'])) {
            foreach ($data['questions'] as $key => $question) {
                if (isset($question['options']) && is_string($question['options'])) {
                    $data['questions'][$key]['options'] = array_filter(explode("\n", $question['options']));
                }
            }
        }

        $exam->update($data);
        return $exam->fresh();
    }

    /**
     * Delete exam with cascade
     */
    public function deleteExam(Exam $exam): bool
    {
        // Delete attempts (cascade)
        $exam->attempts()->delete();

        return $exam->delete();
    }

    /**
     * Get exam results with student attempts and scores
     */
    public function getExamResults(Exam $exam): array
    {
        $classroom = $exam->classroom;
        $students = $classroom->students;
        $attempts = $exam->attempts()->with('student')->get()->keyBy('student_id');

        return $students->map(function ($student) use ($attempts) {
            $attempt = $attempts->get($student->id);
            
            return [
                'student' => $student,
                'attempted' => $attempt !== null,
                'attempt' => $attempt,
                'score' => $attempt ? $attempt->score : null,
                'submitted_at' => $attempt ? $attempt->created_at : null,
            ];
        })->toArray();
    }

    /**
     * Check if exam can be modified
     */
    public function canModifyExam(Exam $exam): bool
    {
        return !$exam->hasAttempts();
    }
}

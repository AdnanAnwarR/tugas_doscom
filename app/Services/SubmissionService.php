<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class SubmissionService
{
    /**
     * Submit assignment with file upload
     */
    public function submitAssignment(Assignment $assignment, User $student, UploadedFile $file): Submission
    {
        // Check if submission already exists
        $submission = Submission::where('assignment_id', $assignment->id)
            ->where('student_id', $student->id)
            ->first();

        // Store file
        $filePath = $file->store('submissions', 'private');

        // Check if late
        $isLate = now()->isAfter($assignment->deadline);

        if ($submission) {
            // Update existing submission (only if before deadline)
            if (!$isLate) {
                // Delete old file
                if ($submission->file_path) {
                    Storage::disk('private')->delete($submission->file_path);
                }
                
                $submission->update([
                    'file_path' => $filePath,
                    'submitted_at' => now(),
                    'is_late' => false,
                ]);
            } else {
                // Cannot resubmit after deadline
                Storage::disk('private')->delete($filePath);
                return $submission;
            }
        } else {
            // Create new submission
            $submission = Submission::create([
                'assignment_id' => $assignment->id,
                'student_id' => $student->id,
                'file_path' => $filePath,
                'submitted_at' => now(),
                'is_late' => $isLate,
            ]);
        }

        return $submission;
    }

    /**
     * Get student's submission for an assignment
     */
    public function getSubmission(Assignment $assignment, User $student): ?Submission
    {
        return Submission::where('assignment_id', $assignment->id)
            ->where('student_id', $student->id)
            ->first();
    }

    /**
     * Check if student can submit/resubmit
     */
    public function canSubmit(Assignment $assignment, User $student): bool
    {
        $submission = $this->getSubmission($assignment, $student);
        
        // Can submit if no submission exists
        if (!$submission) {
            return true;
        }
        
        // Can resubmit only before deadline
        return now()->isBefore($assignment->deadline);
    }

    /**
     * Start exam attempt - checking for existing attempt
     */
    public function startExamAttempt(\App\Models\Exam $exam, User $student): ?\App\Models\ExamAttempt
    {
        // Check if already attempted
        $existingAttempt = \App\Models\ExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->first();

        if ($existingAttempt) {
            return null; // Already attempted
        }

        // Create new attempt
        return \App\Models\ExamAttempt::create([
            'exam_id' => $exam->id,
            'student_id' => $student->id,
            'started_at' => now(),
            'answers' => [],
            'score' => 0,
        ]);
    }

    /**
     * Submit exam attempt - saving answers and calculating score
     */
    public function submitExamAttempt(\App\Models\ExamAttempt $attempt, array $answers): \App\Models\ExamAttempt
    {
        $exam = $attempt->exam;
        $score = 0;
        $totalQuestions = count($exam->questions);

        // Calculate score for multiple choice questions
        foreach ($exam->questions as $index => $question) {
            if ($question['type'] === 'multiple_choice' && isset($question['correct_answer'])) {
                $studentAnswer = $answers[$index] ?? null;
                if ($studentAnswer === $question['correct_answer']) {
                    $score++;
                }
            }
        }

        // Calculate percentage
        $scorePercentage = $totalQuestions > 0 ? ($score / $totalQuestions) * 100 : 0;

        $attempt->update([
            'answers' => $answers,
            'score' => $scorePercentage,
        ]);

        return $attempt->fresh();
    }

    /**
     * Get exam attempt for student
     */
    public function getExamAttempt(\App\Models\Exam $exam, User $student): ?\App\Models\ExamAttempt
    {
        return \App\Models\ExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->first();
    }
}

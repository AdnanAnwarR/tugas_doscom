<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\Classroom;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class AssignmentService
{
    /**
     * Create a new assignment with optional file upload
     */
    public function createAssignment(array $data, ?UploadedFile $file = null): Assignment
    {
        if ($file) {
            $data['attachment_path'] = $file->store('assignments', 'private');
        }

        return Assignment::create($data);
    }

    /**
     * Update assignment preserving submissions
     */
    public function updateAssignment(Assignment $assignment, array $data, ?UploadedFile $file = null): Assignment
    {
        // Handle file upload
        if ($file) {
            // Delete old file if exists
            if ($assignment->attachment_path) {
                Storage::disk('private')->delete($assignment->attachment_path);
            }
            $data['attachment_path'] = $file->store('assignments', 'private');
        }

        $assignment->update($data);
        return $assignment->fresh();
    }

    /**
     * Delete assignment with cascade
     */
    public function deleteAssignment(Assignment $assignment): bool
    {
        // Delete file if exists
        if ($assignment->attachment_path) {
            Storage::disk('private')->delete($assignment->attachment_path);
        }

        // Delete submissions (cascade)
        $assignment->submissions()->delete();

        return $assignment->delete();
    }

    /**
     * Get submission status for an assignment
     * Returns array of students with their submission status
     */
    public function getSubmissionStatus(Assignment $assignment): array
    {
        $classroom = $assignment->classroom;
        $students = $classroom->students;
        $submissions = $assignment->submissions()->with('student')->get()->keyBy('student_id');

        return $students->map(function ($student) use ($submissions) {
            $submission = $submissions->get($student->id);
            
            return [
                'student' => $student,
                'submitted' => $submission !== null,
                'submission' => $submission,
                'is_late' => $submission ? $submission->is_late : null,
                'submitted_at' => $submission ? $submission->submitted_at : null,
            ];
        })->toArray();
    }
}

<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubmissionRequest;
use App\Models\Assignment;
use App\Services\SubmissionService;

class SubmissionController extends Controller
{
    protected SubmissionService $submissionService;

    public function __construct(SubmissionService $submissionService)
    {
        $this->submissionService = $submissionService;
    }

    /**
     * Show assignment details and submission form
     */
    public function show(Assignment $assignment)
    {
        // Check if student is enrolled in the classroom
        if (!$assignment->classroom->students()->where('user_id', auth()->id())->exists()) {
            abort(403, 'You are not enrolled in this classroom.');
        }

        $submission = $this->submissionService->getSubmission($assignment, auth()->user());
        $canSubmit = $this->submissionService->canSubmit($assignment, auth()->user());

        return view('student.submissions.show', compact('assignment', 'submission', 'canSubmit'));
    }

    /**
     * Handle file upload and create/update submission
     */
    public function submit(StoreSubmissionRequest $request, Assignment $assignment)
    {
        // Check if student is enrolled in the classroom
        if (!$assignment->classroom->students()->where('user_id', auth()->id())->exists()) {
            abort(403, 'You are not enrolled in this classroom.');
        }

        // Check if can submit
        if (!$this->submissionService->canSubmit($assignment, auth()->user())) {
            return back()->with('error', 'Cannot resubmit after deadline.');
        }

        $submission = $this->submissionService->submitAssignment(
            $assignment,
            auth()->user(),
            $request->file('file')
        );

        $message = $submission->is_late 
            ? 'Assignment submitted late.' 
            : 'Assignment submitted successfully.';

        return redirect()->route('student.submissions.show', $assignment)
            ->with('success', $message);
    }
}

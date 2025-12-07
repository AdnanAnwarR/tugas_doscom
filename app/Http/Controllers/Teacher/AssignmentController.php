<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAssignmentRequest;
use App\Http\Requests\UpdateAssignmentRequest;
use App\Models\Assignment;
use App\Models\Classroom;
use App\Services\AssignmentService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AssignmentController extends Controller
{
    use AuthorizesRequests;

    protected AssignmentService $assignmentService;

    public function __construct(AssignmentService $assignmentService)
    {
        $this->assignmentService = $assignmentService;
    }

    /**
     * Display assignments from teacher's classrooms
     */
    public function index()
    {
        $assignments = Assignment::whereHas('classroom', function ($query) {
            $query->where('teacher_id', auth()->id());
        })->with(['classroom', 'submissions'])->latest()->get();

        return view('teacher.assignments.index', compact('assignments'));
    }

    /**
     * Show the form for creating a new assignment
     */
    public function create()
    {
        $classrooms = Classroom::where('teacher_id', auth()->id())->get();
        return view('teacher.assignments.create', compact('classrooms'));
    }

    /**
     * Store a newly created assignment
     */
    public function store(StoreAssignmentRequest $request)
    {
        $classroom = Classroom::findOrFail($request->classroom_id);
        $this->authorize('update', $classroom);

        $assignment = $this->assignmentService->createAssignment(
            $request->validated(),
            $request->file('attachment')
        );

        return redirect()->route('teacher.assignments.index')
            ->with('success', 'Assignment created successfully.');
    }

    /**
     * Display the specified assignment with submission status
     */
    public function show(Assignment $assignment)
    {
        $this->authorize('view', $assignment);

        $assignment->load(['classroom', 'submissions.student']);
        $submissionStatus = $this->assignmentService->getSubmissionStatus($assignment);

        return view('teacher.assignments.show', compact('assignment', 'submissionStatus'));
    }

    /**
     * Show the form for editing the specified assignment
     */
    public function edit(Assignment $assignment)
    {
        $this->authorize('update', $assignment);

        $classrooms = Classroom::where('teacher_id', auth()->id())->get();
        return view('teacher.assignments.edit', compact('assignment', 'classrooms'));
    }

    /**
     * Update the specified assignment
     */
    public function update(UpdateAssignmentRequest $request, Assignment $assignment)
    {
        $this->authorize('update', $assignment);

        $classroom = Classroom::findOrFail($request->classroom_id);
        $this->authorize('update', $classroom);

        $this->assignmentService->updateAssignment(
            $assignment,
            $request->validated(),
            $request->file('attachment')
        );

        return redirect()->route('teacher.assignments.index')
            ->with('success', 'Assignment updated successfully.');
    }

    /**
     * Remove the specified assignment
     */
    public function destroy(Assignment $assignment)
    {
        $this->authorize('delete', $assignment);

        $this->assignmentService->deleteAssignment($assignment);

        return redirect()->route('teacher.assignments.index')
            ->with('success', 'Assignment deleted successfully.');
    }
}

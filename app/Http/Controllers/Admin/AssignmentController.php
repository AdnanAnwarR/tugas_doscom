<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAssignmentRequest;
use App\Http\Requests\UpdateAssignmentRequest;
use App\Models\Assignment;
use App\Models\Classroom;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    public function index()
    {
        $assignments = Assignment::with(['classroom.teacher'])
            ->withCount('submissions')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('admin.assignments.index', compact('assignments'));
    }

    public function create()
    {
        $classrooms = Classroom::with('teacher')->get();
        return view('admin.assignments.create', compact('classrooms'));
    }

    public function store(StoreAssignmentRequest $request)
    {
        $data = $request->validated();
        
        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('assignments', 'public');
        }
        
        Assignment::create($data);
        
        return redirect()->route('admin.assignments.index')
            ->with('success', 'Assignment created successfully.');
    }

    public function show(Assignment $assignment)
    {
        $assignment->load(['classroom.teacher', 'submissions.student']);
        
        return view('admin.assignments.show', compact('assignment'));
    }

    public function edit(Assignment $assignment)
    {
        $classrooms = Classroom::with('teacher')->get();
        return view('admin.assignments.edit', compact('assignment', 'classrooms'));
    }

    public function update(UpdateAssignmentRequest $request, Assignment $assignment)
    {
        $data = $request->validated();
        
        if ($request->hasFile('attachment')) {
            // Delete old attachment if exists
            if ($assignment->attachment_path) {
                Storage::disk('public')->delete($assignment->attachment_path);
            }
            $data['attachment_path'] = $request->file('attachment')->store('assignments', 'public');
        }
        
        $assignment->update($data);
        
        return redirect()->route('admin.assignments.index')
            ->with('success', 'Assignment updated successfully.');
    }

    public function destroy(Assignment $assignment)
    {
        // Delete attachment if exists
        if ($assignment->attachment_path) {
            Storage::disk('public')->delete($assignment->attachment_path);
        }
        
        $assignment->delete();
        
        return redirect()->route('admin.assignments.index')
            ->with('success', 'Assignment deleted successfully.');
    }
}

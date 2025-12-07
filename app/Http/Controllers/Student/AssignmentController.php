<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssignmentController extends Controller
{
    /**
     * Display all assignments from enrolled classrooms
     */
    public function index()
    {
        $student = Auth::user();
        $classroomIds = $student->enrolledClassrooms()->pluck('classrooms.id');
        
        $assignments = Assignment::whereIn('classroom_id', $classroomIds)
            ->with(['classroom.teacher', 'submissions' => function ($query) use ($student) {
                $query->where('student_id', $student->id);
            }])
            ->orderBy('deadline', 'desc')
            ->paginate(10);
        
        return view('student.assignments.index', compact('assignments'));
    }
}

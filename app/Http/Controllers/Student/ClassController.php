<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Services\ClassroomService;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    protected ClassroomService $classroomService;

    public function __construct(ClassroomService $classroomService)
    {
        $this->classroomService = $classroomService;
    }

    /**
     * Display only enrolled classrooms
     */
    public function index()
    {
        $classrooms = auth()->user()->enrolledClassrooms()
            ->with(['teacher', 'assignments', 'exams'])
            ->get();

        return view('student.classes.index', compact('classrooms'));
    }

    /**
     * Display classroom with assignments and exams
     */
    public function show(Classroom $classroom)
    {
        // Check if student is enrolled
        if (!$classroom->students()->where('user_id', auth()->id())->exists()) {
            abort(403, 'You are not enrolled in this classroom.');
        }

        $classroom->load(['teacher', 'students', 'assignments', 'exams']);

        return view('student.classes.show', compact('classroom'));
    }

    /**
     * Show join classroom form
     */
    public function join()
    {
        return view('student.classes.join');
    }

    /**
     * Enroll student in classroom with class code
     */
    public function enroll(Request $request)
    {
        $request->validate([
            'class_code' => ['required', 'string', 'size:6'],
        ]);

        $classroom = $this->classroomService->enrollByClassCode(
            strtoupper($request->class_code),
            auth()->user()
        );

        if (!$classroom) {
            return back()->withErrors([
                'class_code' => 'Invalid class code or you are already enrolled.',
            ]);
        }

        return redirect()->route('student.classes.show', $classroom)
            ->with('success', 'Successfully enrolled in ' . $classroom->name);
    }
}

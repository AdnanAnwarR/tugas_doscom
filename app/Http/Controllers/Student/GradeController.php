<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    /**
     * Display student's grades
     */
    public function index()
    {
        $student = Auth::user();
        
        // Get exam grades
        $examGrades = $student->examAttempts()
            ->with('exam.classroom')
            ->orderBy('submitted_at', 'desc')
            ->paginate(10, ['*'], 'exams');
        
        // Get assignment submissions (for future grading feature)
        $assignmentSubmissions = $student->submissions()
            ->with('assignment.classroom')
            ->orderBy('submitted_at', 'desc')
            ->paginate(10, ['*'], 'assignments');
        
        return view('student.grades.index', compact('examGrades', 'assignmentSubmissions'));
    }
}

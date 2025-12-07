<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display student dashboard
     */
    public function index()
    {
        $student = Auth::user();
        
        $enrolled_classrooms = $student->enrolledClassrooms()->with(['teacher', 'assignments', 'exams'])->get();
        $classroomIds = $enrolled_classrooms->pluck('id');
        
        $stats = [
            'total_classrooms' => $enrolled_classrooms->count(),
            'total_assignments' => Assignment::whereIn('classroom_id', $classroomIds)->count(),
            'total_exams' => Exam::whereIn('classroom_id', $classroomIds)->count(),
            'completed_assignments' => $student->submissions()->count(),
            'completed_exams' => $student->examAttempts()->count(),
        ];

        // Get pending assignments (not submitted yet, ordered by deadline)
        $pending_assignments = Assignment::whereIn('classroom_id', $classroomIds)
            ->whereDoesntHave('submissions', function ($query) use ($student) {
                $query->where('student_id', $student->id);
            })
            ->with('classroom')
            ->orderBy('deadline')
            ->take(5)
            ->get();

        // Get upcoming exams (not taken yet, ordered by deadline)
        $upcoming_exams = Exam::whereIn('classroom_id', $classroomIds)
            ->whereDoesntHave('attempts', function ($query) use ($student) {
                $query->where('student_id', $student->id);
            })
            ->where('deadline', '>', now())
            ->with('classroom')
            ->orderBy('deadline')
            ->take(5)
            ->get();

        // Recent grades from exam attempts
        $recent_grades = $student->examAttempts()
            ->whereNotNull('score')
            ->with('exam.classroom')
            ->latest('updated_at')
            ->take(5)
            ->get();

        return view('student.dashboard', compact('stats', 'enrolled_classrooms', 'pending_assignments', 'upcoming_exams', 'recent_grades'));
    }
}

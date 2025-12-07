<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_teachers' => User::where('role', 'teacher')->count(),
            'total_students' => User::where('role', 'student')->count(),
            'total_classrooms' => Classroom::count(),
            'total_assignments' => Assignment::count(),
            'total_exams' => Exam::count(),
            'total_submissions' => Submission::count(),
            'total_exam_attempts' => ExamAttempt::count(),
        ];

        // Recent activities
        $recent_users = User::latest()->take(5)->get();
        $recent_classrooms = Classroom::with('teacher')->latest()->take(5)->get();
        $recent_submissions = Submission::with(['student', 'assignment.classroom'])
            ->latest('submitted_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_users', 'recent_classrooms', 'recent_submissions'));
    }
}

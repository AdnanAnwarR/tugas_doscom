<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display teacher dashboard
     */
    public function index()
    {
        $teacher = Auth::user();
        
        $classroomIds = $teacher->ownedClassrooms()->pluck('id');
        
        $totalAssignments = Assignment::whereIn('classroom_id', $classroomIds)->count();
        $totalSubmissions = Submission::whereHas('assignment', function ($query) use ($classroomIds) {
            $query->whereIn('classroom_id', $classroomIds);
        })->count();
        
        $submissionRate = $totalAssignments > 0 
            ? round(($totalSubmissions / ($totalAssignments * $teacher->ownedClassrooms()->withCount('students')->get()->sum('students_count'))) * 100, 2)
            : 0;
        
        $stats = [
            'total_classrooms' => $teacher->ownedClassrooms()->count(),
            'total_students' => $teacher->ownedClassrooms()->withCount('students')->get()->sum('students_count'),
            'total_assignments' => $totalAssignments,
            'total_exams' => $teacher->ownedClassrooms()->withCount('exams')->get()->sum('exams_count'),
            'submission_rate' => $submissionRate,
        ];

        // Upcoming assignment deadlines (within 7 days)
        $upcoming_deadlines = Assignment::whereIn('classroom_id', $classroomIds)
            ->where('deadline', '>', now())
            ->where('deadline', '<=', now()->addDays(7))
            ->with('classroom')
            ->orderBy('deadline')
            ->take(5)
            ->get();

        // Recent submissions (last 5)
        $recent_submissions = Submission::whereHas('assignment', function ($query) use ($classroomIds) {
            $query->whereIn('classroom_id', $classroomIds);
        })
            ->with(['student', 'assignment.classroom'])
            ->latest('submitted_at')
            ->take(5)
            ->get();

        $recent_classrooms = $teacher->ownedClassrooms()->latest()->take(5)->get();

        return view('teacher.dashboard', compact('stats', 'recent_classrooms', 'upcoming_deadlines', 'recent_submissions'));
    }
}

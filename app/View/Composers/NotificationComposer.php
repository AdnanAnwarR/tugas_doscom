<?php

namespace App\View\Composers;

use App\Models\Assignment;
use App\Models\Exam;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotificationComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        $user = Auth::user();
        $notifications = [];
        $notificationCount = 0;

        if (!$user) {
            $view->with('notifications', $notifications);
            $view->with('notificationCount', $notificationCount);
            return;
        }

        try {

        // Student notifications
        if ($user->role === 'student') {
            $classroomIds = $user->enrolledClassrooms()->pluck('id');

            if ($classroomIds->isNotEmpty()) {
                // Upcoming assignments (within 24 hours)
                $upcomingAssignments = Assignment::whereIn('classroom_id', $classroomIds)
                    ->whereDoesntHave('submissions', function ($query) use ($user) {
                        $query->where('student_id', $user->id);
                    })
                    ->where('deadline', '>', now())
                    ->where('deadline', '<=', now()->addHours(24))
                    ->with('classroom')
                    ->get();

                foreach ($upcomingAssignments as $assignment) {
                    $notifications[] = [
                        'type' => 'assignment',
                        'icon' => 'fas fa-tasks',
                        'color' => 'warning',
                        'title' => 'Assignment Due Soon',
                        'message' => $assignment->title . ' - ' . $assignment->classroom->name,
                        'time' => $assignment->deadline->diffForHumans(),
                    ];
                }

                // Upcoming exams (within 24 hours)
                $upcomingExams = Exam::whereIn('classroom_id', $classroomIds)
                    ->whereDoesntHave('attempts', function ($query) use ($user) {
                        $query->where('student_id', $user->id);
                    })
                    ->where('deadline', '>', now())
                    ->where('deadline', '<=', now()->addHours(24))
                    ->with('classroom')
                    ->get();

                foreach ($upcomingExams as $exam) {
                    $notifications[] = [
                        'type' => 'exam',
                        'icon' => 'fas fa-file-alt',
                        'color' => 'danger',
                        'title' => 'Exam Due Soon',
                        'message' => $exam->title . ' - ' . $exam->classroom->name,
                        'time' => $exam->deadline->diffForHumans(),
                    ];
                }
            }
        }

        // Teacher notifications
        if ($user->role === 'teacher') {
            $classroomIds = $user->ownedClassrooms()->pluck('id');

            if ($classroomIds->isNotEmpty()) {
                // Upcoming assignment deadlines (within 24 hours)
                $upcomingAssignments = Assignment::whereIn('classroom_id', $classroomIds)
                    ->where('deadline', '>', now())
                    ->where('deadline', '<=', now()->addHours(24))
                    ->with('classroom')
                    ->get();

                foreach ($upcomingAssignments as $assignment) {
                    $notifications[] = [
                        'type' => 'assignment',
                        'icon' => 'fas fa-tasks',
                        'color' => 'info',
                        'title' => 'Assignment Deadline Approaching',
                        'message' => $assignment->title . ' - ' . $assignment->classroom->name,
                        'time' => $assignment->deadline->diffForHumans(),
                    ];
                }

                // Upcoming exam deadlines (within 24 hours)
                $upcomingExams = Exam::whereIn('classroom_id', $classroomIds)
                    ->where('deadline', '>', now())
                    ->where('deadline', '<=', now()->addHours(24))
                    ->with('classroom')
                    ->get();

                foreach ($upcomingExams as $exam) {
                    $notifications[] = [
                        'type' => 'exam',
                        'icon' => 'fas fa-file-alt',
                        'color' => 'warning',
                        'title' => 'Exam Deadline Approaching',
                        'message' => $exam->title . ' - ' . $exam->classroom->name,
                        'time' => $exam->deadline->diffForHumans(),
                    ];
                }
            }
        }

        $notificationCount = count($notifications);
        } catch (\Exception $e) {
            // If there's any error, just return empty notifications
            // This prevents breaking the entire page
            $notifications = [];
            $notificationCount = 0;
        }

        $view->with('notifications', $notifications);
        $view->with('notificationCount', $notificationCount);
    }
}

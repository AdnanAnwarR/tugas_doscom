<?php

namespace App\Http\Middleware;

use App\Models\Classroom;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckClassAccess
{
    /**
     * Handle an incoming request.
     *
     * Verify user has access to the classroom:
     * - For teachers: check if they own the class
     * - For students: check if they are enrolled
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        
        // Get classroom ID from route parameter
        $classroomId = $request->route('classroom') ?? $request->route('class');
        
        if (!$classroomId) {
            abort(404, 'Classroom not found');
        }

        // Find the classroom
        $classroom = Classroom::find($classroomId);
        
        if (!$classroom) {
            abort(404, 'Classroom not found');
        }

        // Check access based on role
        if ($user->isTeacher()) {
            // Teachers can only access classrooms they own
            if ($classroom->teacher_id !== $user->id) {
                abort(403, 'You do not have access to this classroom');
            }
        } elseif ($user->isStudent()) {
            // Students can only access classrooms they are enrolled in
            if (!$classroom->students()->where('user_id', $user->id)->exists()) {
                abort(403, 'You are not enrolled in this classroom');
            }
        } elseif ($user->isAdmin()) {
            // Admins have access to all classrooms
            // No check needed
        } else {
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}

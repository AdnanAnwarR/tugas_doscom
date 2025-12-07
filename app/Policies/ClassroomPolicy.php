<?php

namespace App\Policies;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ClassroomPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Admin and teachers can view classrooms
        return $user->isAdmin() || $user->isTeacher();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Classroom $classroom): bool
    {
        // Admin can view any classroom
        if ($user->isAdmin()) {
            return true;
        }
        
        // Teachers can view their own classrooms
        if ($user->isTeacher() && $classroom->teacher_id === $user->id) {
            return true;
        }
        
        // Students can view classrooms they are enrolled in
        if ($user->isStudent() && $classroom->students()->where('user_id', $user->id)->exists()) {
            return true;
        }
        
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Admin and teachers can create classrooms
        return $user->isAdmin() || $user->isTeacher();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Classroom $classroom): bool
    {
        // Admin can update any classroom
        if ($user->isAdmin()) {
            return true;
        }
        
        // Teachers can only update their own classrooms
        return $user->isTeacher() && $classroom->teacher_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Classroom $classroom): bool
    {
        // Admin can delete any classroom
        if ($user->isAdmin()) {
            return true;
        }
        
        // Teachers can delete their own classrooms only if no students or content
        if ($user->isTeacher() && $classroom->teacher_id === $user->id) {
            // Check if classroom has students or content
            $hasStudents = $classroom->students()->exists();
            $hasAssignments = $classroom->assignments()->exists();
            $hasExams = $classroom->exams()->exists();
            
            return !$hasStudents && !$hasAssignments && !$hasExams;
        }
        
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Classroom $classroom): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Classroom $classroom): bool
    {
        return $user->isAdmin();
    }
}

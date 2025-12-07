<?php

namespace App\Policies;

use App\Models\Assignment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AssignmentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Admin and teachers can view assignments
        return $user->isAdmin() || $user->isTeacher();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Assignment $assignment): bool
    {
        // Admin can view any assignment
        if ($user->isAdmin()) {
            return true;
        }
        
        // Teachers can view assignments from their classrooms
        if ($user->isTeacher() && $assignment->classroom->teacher_id === $user->id) {
            return true;
        }
        
        // Students can view assignments from classrooms they are enrolled in
        if ($user->isStudent() && $assignment->classroom->students()->where('user_id', $user->id)->exists()) {
            return true;
        }
        
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Admin and teachers can create assignments
        return $user->isAdmin() || $user->isTeacher();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Assignment $assignment): bool
    {
        // Admin can update any assignment
        if ($user->isAdmin()) {
            return true;
        }
        
        // Teachers can only update assignments from their classrooms
        return $user->isTeacher() && $assignment->classroom->teacher_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Assignment $assignment): bool
    {
        // Admin can delete any assignment
        if ($user->isAdmin()) {
            return true;
        }
        
        // Teachers can delete assignments from their classrooms
        return $user->isTeacher() && $assignment->classroom->teacher_id === $user->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Assignment $assignment): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Assignment $assignment): bool
    {
        return $user->isAdmin();
    }
}

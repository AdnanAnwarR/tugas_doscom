<?php

namespace App\Policies;

use App\Models\Exam;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ExamPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Admin and teachers can view exams
        return $user->isAdmin() || $user->isTeacher();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Exam $exam): bool
    {
        // Admin can view any exam
        if ($user->isAdmin()) {
            return true;
        }
        
        // Teachers can view exams from their classrooms
        if ($user->isTeacher() && $exam->classroom->teacher_id === $user->id) {
            return true;
        }
        
        // Students can view exams from classrooms they are enrolled in
        if ($user->isStudent() && $exam->classroom->students()->where('user_id', $user->id)->exists()) {
            return true;
        }
        
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Admin and teachers can create exams
        return $user->isAdmin() || $user->isTeacher();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Exam $exam): bool
    {
        // Admin can update any exam
        if ($user->isAdmin()) {
            return true;
        }
        
        // Teachers can only update exams from their classrooms
        // AND only if no attempts have been made
        if ($user->isTeacher() && $exam->classroom->teacher_id === $user->id) {
            return !$exam->hasAttempts();
        }
        
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Exam $exam): bool
    {
        // Admin can delete any exam
        if ($user->isAdmin()) {
            return true;
        }
        
        // Teachers can delete exams from their classrooms
        return $user->isTeacher() && $exam->classroom->teacher_id === $user->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Exam $exam): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Exam $exam): bool
    {
        return $user->isAdmin();
    }
}

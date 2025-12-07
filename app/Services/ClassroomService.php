<?php

namespace App\Services;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Support\Str;

class ClassroomService
{
    public function createClassroom(array $data): Classroom
    {
        $data['class_code'] = $this->generateUniqueClassCode();
        
        return Classroom::create($data);
    }

    public function updateClassroom(Classroom $classroom, array $data): Classroom
    {
        $classroom->update($data);
        
        return $classroom->fresh();
    }

    public function deleteClassroom(Classroom $classroom): bool
    {
        // Cascade deletion handled by database foreign key constraints
        return $classroom->delete();
    }

    public function enrollStudent(Classroom $classroom, User $student): bool
    {
        // Check if already enrolled
        if ($classroom->students()->where('user_id', $student->id)->exists()) {
            return false;
        }
        
        $classroom->students()->attach($student->id);
        return true;
    }

    public function enrollByClassCode(string $classCode, User $student): ?Classroom
    {
        $classroom = Classroom::where('class_code', $classCode)->first();
        
        if (!$classroom) {
            return null;
        }
        
        // Check if already enrolled
        if ($classroom->students()->where('user_id', $student->id)->exists()) {
            return null;
        }
        
        $classroom->students()->attach($student->id);
        return $classroom;
    }

    public function getClassroomStats(Classroom $classroom): array
    {
        return [
            'students_count' => $classroom->students()->count(),
            'assignments_count' => $classroom->assignments()->count(),
            'exams_count' => $classroom->exams()->count(),
        ];
    }

    protected function generateUniqueClassCode(): string
    {
        do {
            $code = strtoupper(Str::random(6));
        } while (Classroom::where('class_code', $code)->exists());
        
        return $code;
    }
}

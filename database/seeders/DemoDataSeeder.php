<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create teachers
        $teachers = User::factory()->count(3)->create(['role' => 'teacher']);

        // Create students
        $students = User::factory()->count(10)->create(['role' => 'student']);

        // Create classrooms for each teacher
        foreach ($teachers as $teacher) {
            $classrooms = Classroom::factory()->count(2)->create(['teacher_id' => $teacher->id]);

            foreach ($classrooms as $classroom) {
                // Enroll random students
                $enrolledStudents = $students->random(rand(3, 7));
                $classroom->students()->attach($enrolledStudents->pluck('id'));

                // Create assignments
                $assignments = Assignment::factory()->count(3)->create(['classroom_id' => $classroom->id]);

                // Create some submissions
                foreach ($assignments as $assignment) {
                    $submittingStudents = $enrolledStudents->random(rand(1, $enrolledStudents->count()));
                    foreach ($submittingStudents as $student) {
                        Submission::factory()->create([
                            'assignment_id' => $assignment->id,
                            'student_id' => $student->id,
                        ]);
                    }
                }

                // Create exams
                $exams = Exam::factory()->count(2)->create(['classroom_id' => $classroom->id]);

                // Create some exam attempts
                foreach ($exams as $exam) {
                    $attemptingStudents = $enrolledStudents->random(rand(1, $enrolledStudents->count()));
                    foreach ($attemptingStudents as $student) {
                        ExamAttempt::factory()->create([
                            'exam_id' => $exam->id,
                            'student_id' => $student->id,
                        ]);
                    }
                }
            }
        }
    }
}

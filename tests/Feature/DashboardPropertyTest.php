<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardPropertyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Property 38: Admin dashboard statistics accuracy
     * Validates: Requirements 13.1
     */
    public function test_admin_dashboard_statistics_are_accurate(): void
    {
        for ($i = 0; $i < 50; $i++) {
            // Create admin
            $admin = User::factory()->create(['role' => 'admin']);

            // Create random number of users, classrooms, assignments, exams
            $teacherCount = rand(1, 5);
            $studentCount = rand(1, 10);

            $teachers = User::factory()->count($teacherCount)->create(['role' => 'teacher']);
            $students = User::factory()->count($studentCount)->create(['role' => 'student']);

            $classrooms = [];
            foreach ($teachers as $teacher) {
                $count = rand(1, 3);
                for ($j = 0; $j < $count; $j++) {
                    $classrooms[] = Classroom::factory()->create(['teacher_id' => $teacher->id]);
                }
            }

            $assignmentCount = 0;
            $examCount = 0;
            $submissionCount = 0;
            $attemptCount = 0;

            foreach ($classrooms as $classroom) {
                // Create assignments
                $aCount = rand(0, 3);
                for ($k = 0; $k < $aCount; $k++) {
                    $assignment = Assignment::factory()->create(['classroom_id' => $classroom->id]);
                    $assignmentCount++;

                    // Create some submissions
                    $sCount = rand(0, min(2, $studentCount));
                    $submittedStudents = [];
                    for ($l = 0; $l < $sCount; $l++) {
                        $student = $students->random();
                        if (!in_array($student->id, $submittedStudents)) {
                            Submission::factory()->create([
                                'assignment_id' => $assignment->id,
                                'student_id' => $student->id,
                            ]);
                            $submittedStudents[] = $student->id;
                            $submissionCount++;
                        }
                    }
                }

                // Create exams
                $eCount = rand(0, 2);
                for ($k = 0; $k < $eCount; $k++) {
                    $exam = Exam::factory()->create(['classroom_id' => $classroom->id]);
                    $examCount++;

                    // Create some attempts
                    $atCount = rand(0, min(2, $studentCount));
                    $attemptedStudents = [];
                    for ($l = 0; $l < $atCount; $l++) {
                        $student = $students->random();
                        if (!in_array($student->id, $attemptedStudents)) {
                            ExamAttempt::factory()->create([
                                'exam_id' => $exam->id,
                                'student_id' => $student->id,
                            ]);
                            $attemptedStudents[] = $student->id;
                            $attemptCount++;
                        }
                    }
                }
            }

            // Act: Visit admin dashboard
            $response = $this->actingAs($admin)->get(route('admin.dashboard'));

            // Assert: Statistics are accurate
            $response->assertStatus(200);
            
            // Get actual stats - count from database directly to match what controller does
            $actualTeachers = User::where('role', 'teacher')->count();
            $actualStudents = User::where('role', 'student')->count();
            $actualClassrooms = Classroom::count();
            $actualAssignments = Assignment::count();
            $actualExams = Exam::count();
            $actualSubmissions = Submission::count();
            $actualAttempts = ExamAttempt::count();
            
            // Get stats from view
            $stats = $response->viewData('stats');
            
            // Assert each stat matches database
            $this->assertEquals($actualTeachers, $stats['total_teachers'], "Iteration $i: Teacher count mismatch");
            $this->assertEquals($actualStudents, $stats['total_students'], "Iteration $i: Student count mismatch");
            $this->assertEquals($actualClassrooms, $stats['total_classrooms'], "Iteration $i: Classroom count mismatch");
            $this->assertEquals($actualAssignments, $stats['total_assignments'], "Iteration $i: Assignment count mismatch");
            $this->assertEquals($actualExams, $stats['total_exams'], "Iteration $i: Exam count mismatch");
            $this->assertEquals($actualSubmissions, $stats['total_submissions'], "Iteration $i: Submission count mismatch");
            $this->assertEquals($actualAttempts, $stats['total_exam_attempts'], "Iteration $i: Exam attempt count mismatch");
        }

        $this->assertTrue(true);
    }

    /**
     * Property 39: Teacher dashboard statistics accuracy
     * Validates: Requirements 13.2
     */
    public function test_teacher_dashboard_statistics_are_accurate(): void
    {
        for ($i = 0; $i < 50; $i++) {
            // Create teacher
            $teacher = User::factory()->create(['role' => 'teacher']);

            // Create classrooms for this teacher
            $classroomCount = rand(1, 5);
            $classrooms = Classroom::factory()->count($classroomCount)->create(['teacher_id' => $teacher->id]);

            // Create students
            $students = User::factory()->count(rand(3, 10))->create(['role' => 'student']);

            $totalStudents = 0;
            $totalAssignments = 0;
            $totalExams = 0;

            foreach ($classrooms as $classroom) {
                // Enroll random students
                $enrollCount = rand(1, min(5, $students->count()));
                $enrolledStudents = $students->random($enrollCount);
                $classroom->students()->attach($enrolledStudents->pluck('id'));
                $totalStudents += $enrollCount;

                // Create assignments
                $aCount = rand(0, 3);
                Assignment::factory()->count($aCount)->create(['classroom_id' => $classroom->id]);
                $totalAssignments += $aCount;

                // Create exams
                $eCount = rand(0, 2);
                Exam::factory()->count($eCount)->create(['classroom_id' => $classroom->id]);
                $totalExams += $eCount;
            }

            // Act: Visit teacher dashboard
            $response = $this->actingAs($teacher)->get(route('teacher.dashboard'));

            // Assert: Statistics are accurate
            $response->assertStatus(200);
            
            // Get stats from view
            $stats = $response->viewData('stats');
            
            // Assert each stat
            $this->assertEquals($classroomCount, $stats['total_classrooms'], "Iteration $i: Classroom count mismatch");
            $this->assertEquals($totalStudents, $stats['total_students'], "Iteration $i: Student count mismatch");
            $this->assertEquals($totalAssignments, $stats['total_assignments'], "Iteration $i: Assignment count mismatch");
            $this->assertEquals($totalExams, $stats['total_exams'], "Iteration $i: Exam count mismatch");
        }

        $this->assertTrue(true);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentExamPropertyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Property 29: Exam start creates attempt
     * Starting an exam creates an exam attempt
     * **Validates: Requirements 9.1**
     */
    public function test_exam_start_creates_attempt(): void
    {
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $student = User::factory()->create(['role' => 'student']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            $classroom->students()->attach($student->id);
            
            $exam = Exam::factory()->create([
                'classroom_id' => $classroom->id,
                'deadline' => now()->addDays(7),
            ]);
            
            $response = $this->actingAs($student)->get(route('student.exams.start', $exam));
            
            $this->assertEquals(200, $response->status());
            
            $attempt = ExamAttempt::where('exam_id', $exam->id)
                ->where('student_id', $student->id)
                ->first();
            
            $this->assertNotNull($attempt);
            $this->assertNotNull($attempt->started_at);
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property 30: Exam submission saves answers
     * Submitting an exam saves answers and calculates score
     * **Validates: Requirements 9.2**
     */
    public function test_exam_submission_saves_answers(): void
    {
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $student = User::factory()->create(['role' => 'student']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            $classroom->students()->attach($student->id);
            
            $exam = Exam::factory()->create([
                'classroom_id' => $classroom->id,
                'questions' => [
                    [
                        'question' => 'What is 2+2?',
                        'type' => 'multiple_choice',
                        'options' => ['3', '4', '5'],
                        'correct_answer' => '4',
                    ],
                    [
                        'question' => 'What is 3+3?',
                        'type' => 'multiple_choice',
                        'options' => ['5', '6', '7'],
                        'correct_answer' => '6',
                    ],
                ],
            ]);
            
            // Start exam
            $this->actingAs($student)->get(route('student.exams.start', $exam));
            
            // Submit answers
            $response = $this->actingAs($student)->post(route('student.exams.submit', $exam), [
                'answers' => [
                    0 => '4', // Correct
                    1 => '5', // Incorrect
                ],
            ]);
            
            $this->assertEquals(302, $response->status());
            
            $attempt = ExamAttempt::where('exam_id', $exam->id)
                ->where('student_id', $student->id)
                ->first();
            
            $this->assertNotNull($attempt);
            $this->assertNotEmpty($attempt->answers);
            $this->assertEquals(50.0, $attempt->score); // 1 out of 2 correct = 50%
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property 21: Duplicate exam attempt prevention
     * Students cannot attempt the same exam twice
     * **Validates: Requirements 9.5**
     */
    public function test_duplicate_exam_attempt_prevention(): void
    {
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $student = User::factory()->create(['role' => 'student']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            $classroom->students()->attach($student->id);
            
            $exam = Exam::factory()->create(['classroom_id' => $classroom->id]);
            
            // First attempt
            $response = $this->actingAs($student)->get(route('student.exams.start', $exam));
            $this->assertEquals(200, $response->status());
            
            $this->assertEquals(1, ExamAttempt::where('exam_id', $exam->id)
                ->where('student_id', $student->id)
                ->count());
            
            // Second attempt should redirect
            $response = $this->actingAs($student)->get(route('student.exams.start', $exam));
            $this->assertEquals(302, $response->status());
            
            // Still only one attempt
            $this->assertEquals(1, ExamAttempt::where('exam_id', $exam->id)
                ->where('student_id', $student->id)
                ->count());
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property: Student can only take exams from enrolled classrooms
     */
    public function test_student_can_only_take_exams_from_enrolled_classrooms(): void
    {
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $student = User::factory()->create(['role' => 'student']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            
            $exam = Exam::factory()->create(['classroom_id' => $classroom->id]);
            
            // Try to start exam without enrollment
            $response = $this->actingAs($student)->get(route('student.exams.start', $exam));
            $this->assertEquals(403, $response->status());
            
            // Enroll and try again
            $classroom->students()->attach($student->id);
            
            $response = $this->actingAs($student)->get(route('student.exams.start', $exam));
            $this->assertEquals(200, $response->status());
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property: Exam score calculation is accurate
     */
    public function test_exam_score_calculation_is_accurate(): void
    {
        $iterations = 50;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $student = User::factory()->create(['role' => 'student']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            $classroom->students()->attach($student->id);
            
            $exam = Exam::factory()->create([
                'classroom_id' => $classroom->id,
                'questions' => [
                    ['question' => 'Q1', 'type' => 'multiple_choice', 'options' => ['A', 'B'], 'correct_answer' => 'A'],
                    ['question' => 'Q2', 'type' => 'multiple_choice', 'options' => ['C', 'D'], 'correct_answer' => 'C'],
                    ['question' => 'Q3', 'type' => 'multiple_choice', 'options' => ['E', 'F'], 'correct_answer' => 'E'],
                    ['question' => 'Q4', 'type' => 'multiple_choice', 'options' => ['G', 'H'], 'correct_answer' => 'G'],
                ],
            ]);
            
            // Start exam
            $this->actingAs($student)->get(route('student.exams.start', $exam));
            
            // Submit with 3 correct answers out of 4
            $this->actingAs($student)->post(route('student.exams.submit', $exam), [
                'answers' => [
                    0 => 'A', // Correct
                    1 => 'C', // Correct
                    2 => 'E', // Correct
                    3 => 'H', // Incorrect
                ],
            ]);
            
            $attempt = ExamAttempt::where('exam_id', $exam->id)
                ->where('student_id', $student->id)
                ->first();
            
            $this->assertEquals(75.0, $attempt->score); // 3 out of 4 = 75%
        }
        
        $this->assertTrue(true);
    }
}

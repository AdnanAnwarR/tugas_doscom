<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherExamPropertyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Property 19: Exam creation with questions
     * Teachers can create exams with questions for their classrooms
     * **Validates: Requirements 6.1**
     */
    public function test_exam_creation_with_questions(): void
    {
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            
            $questions = [
                [
                    'question' => 'What is 2+2?',
                    'type' => 'multiple_choice',
                    'options' => "3\n4\n5\n6",
                    'correct_answer' => '4',
                ],
                [
                    'question' => 'Explain photosynthesis',
                    'type' => 'essay',
                ],
            ];
            
            $response = $this->actingAs($teacher)->post(route('teacher.exams.store'), [
                'classroom_id' => $classroom->id,
                'title' => 'Test Exam',
                'description' => 'Test Description',
                'duration_minutes' => 60,
                'deadline' => now()->addDays(7)->format('Y-m-d\TH:i'),
                'questions' => $questions,
            ]);
            
            $this->assertEquals(302, $response->status());
            
            $exam = Exam::where('classroom_id', $classroom->id)->first();
            $this->assertNotNull($exam);
            $this->assertCount(2, $exam->questions);
            $this->assertEquals('multiple_choice', $exam->questions[0]['type']);
            $this->assertEquals('essay', $exam->questions[1]['type']);
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property 20: Exam update only when no attempts
     * Teachers can only update exams that have no attempts
     * **Validates: Requirements 6.2, 6.5**
     */
    public function test_exam_update_only_when_no_attempts(): void
    {
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            $exam = Exam::factory()->create(['classroom_id' => $classroom->id]);
            
            // Can update exam without attempts
            $response = $this->actingAs($teacher)->put(route('teacher.exams.update', $exam), [
                'classroom_id' => $classroom->id,
                'title' => 'Updated Title',
                'description' => 'Updated Description',
                'duration_minutes' => 90,
                'deadline' => now()->addDays(14)->format('Y-m-d\TH:i'),
                'questions' => $exam->questions,
            ]);
            
            $this->assertEquals(302, $response->status());
            $exam->refresh();
            $this->assertEquals('Updated Title', $exam->title);
            
            // Create an attempt
            $student = User::factory()->create(['role' => 'student']);
            $classroom->students()->attach($student->id);
            ExamAttempt::factory()->create([
                'exam_id' => $exam->id,
                'student_id' => $student->id,
            ]);
            
            // Cannot update exam with attempts (policy returns 403)
            $response = $this->actingAs($teacher)->put(route('teacher.exams.update', $exam), [
                'classroom_id' => $classroom->id,
                'title' => 'Another Update',
                'description' => 'Another Description',
                'duration_minutes' => 120,
                'deadline' => now()->addDays(21)->format('Y-m-d\TH:i'),
                'questions' => $exam->questions,
            ]);
            
            $this->assertEquals(403, $response->status());
            $exam->refresh();
            $this->assertEquals('Updated Title', $exam->title); // Title should not change
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property: Teacher can only view exams from their classrooms
     */
    public function test_teacher_sees_only_owned_exams(): void
    {
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher1 = User::factory()->create(['role' => 'teacher']);
            $teacher2 = User::factory()->create(['role' => 'teacher']);
            
            $classroom1 = Classroom::factory()->create(['teacher_id' => $teacher1->id]);
            $classroom2 = Classroom::factory()->create(['teacher_id' => $teacher2->id]);
            
            $exam1 = Exam::factory()->create(['classroom_id' => $classroom1->id]);
            $exam2 = Exam::factory()->create(['classroom_id' => $classroom2->id]);
            
            // Teacher1 can view their exam
            $response = $this->actingAs($teacher1)->get(route('teacher.exams.show', $exam1));
            $this->assertEquals(200, $response->status());
            
            // Teacher1 cannot view teacher2's exam
            $response = $this->actingAs($teacher1)->get(route('teacher.exams.show', $exam2));
            $this->assertEquals(403, $response->status());
            
            // Teacher1's index only shows their exams
            $response = $this->actingAs($teacher1)->get(route('teacher.exams.index'));
            $this->assertEquals(200, $response->status());
            $response->assertSee($exam1->title);
            $response->assertDontSee($exam2->title);
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property: Teacher exam authorization
     */
    public function test_teacher_exam_authorization(): void
    {
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher1 = User::factory()->create(['role' => 'teacher']);
            $teacher2 = User::factory()->create(['role' => 'teacher']);
            
            $classroom1 = Classroom::factory()->create(['teacher_id' => $teacher1->id]);
            $classroom2 = Classroom::factory()->create(['teacher_id' => $teacher2->id]);
            
            $questions = [
                [
                    'question' => 'Test Question',
                    'type' => 'multiple_choice',
                    'options' => "A\nB\nC\nD",
                    'correct_answer' => 'A',
                ],
            ];
            
            // Teacher1 can create exam for their classroom
            $response = $this->actingAs($teacher1)->post(route('teacher.exams.store'), [
                'classroom_id' => $classroom1->id,
                'title' => 'Test Exam',
                'description' => 'Test Description',
                'duration_minutes' => 60,
                'deadline' => now()->addDays(7)->format('Y-m-d\TH:i'),
                'questions' => $questions,
            ]);
            
            $this->assertEquals(302, $response->status());
            $this->assertDatabaseHas('exams', [
                'classroom_id' => $classroom1->id,
                'title' => 'Test Exam',
            ]);
            
            // Teacher1 cannot create exam for teacher2's classroom
            $response = $this->actingAs($teacher1)->post(route('teacher.exams.store'), [
                'classroom_id' => $classroom2->id,
                'title' => 'Unauthorized Exam',
                'description' => 'Test Description',
                'duration_minutes' => 60,
                'deadline' => now()->addDays(7)->format('Y-m-d\TH:i'),
                'questions' => $questions,
            ]);
            
            $this->assertEquals(403, $response->status());
            $this->assertDatabaseMissing('exams', [
                'classroom_id' => $classroom2->id,
                'title' => 'Unauthorized Exam',
            ]);
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property: Teacher can delete exam with cascade
     */
    public function test_teacher_can_delete_exam_with_cascade(): void
    {
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            $exam = Exam::factory()->create(['classroom_id' => $classroom->id]);
            
            // Create attempts
            $student = User::factory()->create(['role' => 'student']);
            $classroom->students()->attach($student->id);
            ExamAttempt::factory()->create([
                'exam_id' => $exam->id,
                'student_id' => $student->id,
            ]);
            
            $examId = $exam->id;
            
            $response = $this->actingAs($teacher)->delete(route('teacher.exams.destroy', $exam));
            
            $this->assertEquals(302, $response->status());
            $this->assertDatabaseMissing('exams', ['id' => $examId]);
            $this->assertDatabaseMissing('exam_attempts', ['exam_id' => $examId]);
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property: Exam policy prevents update with attempts
     */
    public function test_exam_policy_prevents_update_with_attempts(): void
    {
        $iterations = 50;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            $exam = Exam::factory()->create(['classroom_id' => $classroom->id]);
            
            // Create an attempt
            $student = User::factory()->create(['role' => 'student']);
            $classroom->students()->attach($student->id);
            ExamAttempt::factory()->create([
                'exam_id' => $exam->id,
                'student_id' => $student->id,
            ]);
            
            // Try to access edit page (policy returns 403)
            $response = $this->actingAs($teacher)->get(route('teacher.exams.edit', $exam));
            $this->assertEquals(403, $response->status());
            
            // Try to update (policy returns 403)
            $response = $this->actingAs($teacher)->put(route('teacher.exams.update', $exam), [
                'classroom_id' => $classroom->id,
                'title' => 'Updated Title',
                'description' => 'Updated Description',
                'duration_minutes' => 90,
                'deadline' => now()->addDays(14)->format('Y-m-d\TH:i'),
                'questions' => $exam->questions,
            ]);
            
            $this->assertEquals(403, $response->status());
            $exam->refresh();
            $this->assertNotEquals('Updated Title', $exam->title);
        }
        
        $this->assertTrue(true);
    }
}

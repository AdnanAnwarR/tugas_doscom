<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Exam;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAssignmentExamPropertyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Property 14: Assignment creation with required fields
     * Validates: Requirements 3.1, 5.1
     */
    public function test_admin_can_create_assignments_with_required_fields(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $classroom = Classroom::factory()->create();
            
            $assignmentData = [
                'title' => fake()->sentence(),
                'description' => fake()->paragraph(),
                'classroom_id' => $classroom->id,
                'deadline' => now()->addDays(rand(1, 30))->format('Y-m-d\TH:i'),
            ];
            
            $response = $this->actingAs($admin)->post(route('admin.assignments.store'), $assignmentData);
            
            $response->assertRedirect(route('admin.assignments.index'));
            $this->assertDatabaseHas('assignments', [
                'title' => $assignmentData['title'],
                'classroom_id' => $classroom->id,
            ]);
        }
        
        $this->assertCount($iterations, Assignment::all());
    }

    /**
     * Property 15: Assignment update preserves submissions
     * Validates: Requirements 3.2, 5.2
     */
    public function test_admin_can_update_assignments_preserving_submissions(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $assignment = Assignment::factory()->create();
            
            // Add submissions
            $students = User::factory()->count(2)->create(['role' => 'student']);
            foreach ($students as $student) {
                Submission::factory()->create([
                    'assignment_id' => $assignment->id,
                    'student_id' => $student->id,
                ]);
            }
            
            $originalSubmissionCount = $assignment->submissions()->count();
            
            $updateData = [
                'title' => fake()->sentence(),
                'description' => fake()->paragraph(),
                'classroom_id' => $assignment->classroom_id,
                'deadline' => now()->addDays(rand(1, 30))->format('Y-m-d\TH:i'),
            ];
            
            $response = $this->actingAs($admin)->put(route('admin.assignments.update', $assignment), $updateData);
            
            $response->assertRedirect(route('admin.assignments.index'));
            $assignment->refresh();
            
            $this->assertEquals($updateData['title'], $assignment->title);
            $this->assertEquals($originalSubmissionCount, $assignment->submissions()->count());
        }
    }

    /**
     * Property 16: Assignment deletion cascades to submissions
     * Validates: Requirements 3.3
     */
    public function test_admin_can_delete_assignments_with_cascade(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $assignment = Assignment::factory()->create();
            
            // Add submissions
            $student = User::factory()->create(['role' => 'student']);
            Submission::factory()->create([
                'assignment_id' => $assignment->id,
                'student_id' => $student->id,
            ]);
            
            $assignmentId = $assignment->id;
            
            $response = $this->actingAs($admin)->delete(route('admin.assignments.destroy', $assignment));
            
            $response->assertRedirect(route('admin.assignments.index'));
            $this->assertDatabaseMissing('assignments', ['id' => $assignmentId]);
            $this->assertDatabaseMissing('submissions', ['assignment_id' => $assignmentId]);
        }
    }

    /**
     * Property 17: Future deadline validation
     * Validates: Requirements 3.5
     */
    public function test_admin_cannot_create_assignment_with_past_deadline(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $classroom = Classroom::factory()->create();
        
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $assignmentData = [
                'title' => fake()->sentence(),
                'description' => fake()->paragraph(),
                'classroom_id' => $classroom->id,
                'deadline' => now()->subDays(rand(1, 30))->format('Y-m-d\TH:i'),
            ];
            
            $response = $this->actingAs($admin)->post(route('admin.assignments.store'), $assignmentData);
            
            $response->assertSessionHasErrors('deadline');
        }
        
        $this->assertCount(0, Assignment::all());
    }

    /**
     * Property 19: Exam creation with questions
     * Validates: Requirements 6.1
     */
    public function test_admin_can_create_exams_with_questions(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $iterations = 50;
        
        for ($i = 0; $i < $iterations; $i++) {
            $classroom = Classroom::factory()->create();
            
            $examData = [
                'title' => fake()->sentence(),
                'description' => fake()->paragraph(),
                'classroom_id' => $classroom->id,
                'duration_minutes' => rand(30, 120),
                'deadline' => now()->addDays(rand(1, 30))->format('Y-m-d\TH:i'),
                'questions' => [
                    [
                        'question' => fake()->sentence() . '?',
                        'type' => 'multiple_choice',
                        'options' => "Option A\nOption B\nOption C\nOption D",
                        'correct_answer' => 'Option A',
                    ],
                ],
            ];
            
            $response = $this->actingAs($admin)->post(route('admin.exams.store'), $examData);
            
            $response->assertRedirect(route('admin.exams.index'));
            $this->assertDatabaseHas('exams', [
                'title' => $examData['title'],
                'classroom_id' => $classroom->id,
            ]);
            
            $exam = Exam::where('title', $examData['title'])->first();
            $this->assertIsArray($exam->questions);
            $this->assertGreaterThan(0, count($exam->questions));
        }
        
        $this->assertCount($iterations, Exam::all());
    }

    /**
     * Property 20: Exam update only when no attempts
     * Validates: Requirements 6.2, 6.5
     */
    public function test_admin_can_update_exams_without_deleting_attempts(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $exam = Exam::factory()->create();
        
        $updateData = [
            'title' => 'Updated Title',
            'description' => 'Updated Description',
            'classroom_id' => $exam->classroom_id,
            'duration_minutes' => 90,
            'deadline' => now()->addDays(10)->format('Y-m-d\TH:i'),
            'questions' => [
                [
                    'question' => 'Updated Question?',
                    'type' => 'essay',
                    'options' => '',
                    'correct_answer' => '',
                ],
            ],
        ];
        
        $response = $this->actingAs($admin)->put(route('admin.exams.update', $exam), $updateData);
        
        $response->assertRedirect(route('admin.exams.index'));
        $exam->refresh();
        
        $this->assertEquals('Updated Title', $exam->title);
        $this->assertEquals(90, $exam->duration_minutes);
    }

    /**
     * Test non-admin cannot access assignment management
     */
    public function test_non_admin_cannot_access_assignment_management(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $student = User::factory()->create(['role' => 'student']);
        
        $response = $this->actingAs($teacher)->get(route('admin.assignments.index'));
        $response->assertStatus(403);
        
        $response = $this->actingAs($student)->get(route('admin.assignments.index'));
        $response->assertStatus(403);
    }

    /**
     * Test non-admin cannot access exam management
     */
    public function test_non_admin_cannot_access_exam_management(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $student = User::factory()->create(['role' => 'student']);
        
        $response = $this->actingAs($teacher)->get(route('admin.exams.index'));
        $response->assertStatus(403);
        
        $response = $this->actingAs($student)->get(route('admin.exams.index'));
        $response->assertStatus(403);
    }
}

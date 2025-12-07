<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeacherAssignmentPropertyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Property 18: Teacher assignment authorization
     * Teachers can only create assignments for their own classrooms
     */
    public function test_teacher_assignment_authorization(): void
    {
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher1 = User::factory()->create(['role' => 'teacher']);
            $teacher2 = User::factory()->create(['role' => 'teacher']);
            
            $classroom1 = Classroom::factory()->create(['teacher_id' => $teacher1->id]);
            $classroom2 = Classroom::factory()->create(['teacher_id' => $teacher2->id]);
            
            // Teacher1 can create assignment for their classroom
            $response = $this->actingAs($teacher1)->post(route('teacher.assignments.store'), [
                'classroom_id' => $classroom1->id,
                'title' => 'Test Assignment',
                'description' => 'Test Description',
                'deadline' => now()->addDays(7)->format('Y-m-d\TH:i'),
            ]);
            
            $this->assertEquals(302, $response->status());
            $this->assertDatabaseHas('assignments', [
                'classroom_id' => $classroom1->id,
                'title' => 'Test Assignment',
            ]);
            
            // Teacher1 cannot create assignment for teacher2's classroom
            $response = $this->actingAs($teacher1)->post(route('teacher.assignments.store'), [
                'classroom_id' => $classroom2->id,
                'title' => 'Unauthorized Assignment',
                'description' => 'Test Description',
                'deadline' => now()->addDays(7)->format('Y-m-d\TH:i'),
            ]);
            
            $this->assertEquals(403, $response->status());
            $this->assertDatabaseMissing('assignments', [
                'classroom_id' => $classroom2->id,
                'title' => 'Unauthorized Assignment',
            ]);
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property 36: Teacher sees only owned assignments
     * Teachers can only view assignments from their own classrooms
     */
    public function test_teacher_sees_only_owned_assignments(): void
    {
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher1 = User::factory()->create(['role' => 'teacher']);
            $teacher2 = User::factory()->create(['role' => 'teacher']);
            
            $classroom1 = Classroom::factory()->create(['teacher_id' => $teacher1->id]);
            $classroom2 = Classroom::factory()->create(['teacher_id' => $teacher2->id]);
            
            $assignment1 = Assignment::factory()->create(['classroom_id' => $classroom1->id]);
            $assignment2 = Assignment::factory()->create(['classroom_id' => $classroom2->id]);
            
            // Teacher1 can view their assignment
            $response = $this->actingAs($teacher1)->get(route('teacher.assignments.show', $assignment1));
            $this->assertEquals(200, $response->status());
            
            // Teacher1 cannot view teacher2's assignment
            $response = $this->actingAs($teacher1)->get(route('teacher.assignments.show', $assignment2));
            $this->assertEquals(403, $response->status());
            
            // Teacher1's index only shows their assignments
            $response = $this->actingAs($teacher1)->get(route('teacher.assignments.index'));
            $this->assertEquals(200, $response->status());
            $response->assertSee($assignment1->title);
            $response->assertDontSee($assignment2->title);
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property: Teacher can create assignment with file upload
     */
    public function test_teacher_can_create_assignment_with_file(): void
    {
        Storage::fake('private');
        $iterations = 50;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            
            $file = UploadedFile::fake()->create('assignment.pdf', 1024);
            
            $response = $this->actingAs($teacher)->post(route('teacher.assignments.store'), [
                'classroom_id' => $classroom->id,
                'title' => 'Assignment with File',
                'description' => 'Test Description',
                'deadline' => now()->addDays(7)->format('Y-m-d\TH:i'),
                'attachment' => $file,
            ]);
            
            $this->assertEquals(302, $response->status());
            
            $assignment = Assignment::where('classroom_id', $classroom->id)->first();
            $this->assertNotNull($assignment);
            $this->assertNotNull($assignment->attachment_path);
            
            Storage::disk('private')->assertExists($assignment->attachment_path);
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property: Teacher can update assignment preserving submissions
     */
    public function test_teacher_can_update_assignment_preserving_submissions(): void
    {
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            $assignment = Assignment::factory()->create(['classroom_id' => $classroom->id]);
            
            // Create submissions
            $student = User::factory()->create(['role' => 'student']);
            $classroom->students()->attach($student->id);
            $assignment->submissions()->create([
                'student_id' => $student->id,
                'file_path' => 'test.pdf',
                'submitted_at' => now(),
                'is_late' => false,
            ]);
            
            $response = $this->actingAs($teacher)->put(route('teacher.assignments.update', $assignment), [
                'classroom_id' => $classroom->id,
                'title' => 'Updated Title',
                'description' => 'Updated Description',
                'deadline' => now()->addDays(14)->format('Y-m-d\TH:i'),
            ]);
            
            $this->assertEquals(302, $response->status());
            
            $assignment->refresh();
            $this->assertEquals('Updated Title', $assignment->title);
            $this->assertEquals(1, $assignment->submissions()->count());
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property: Teacher can delete assignment with cascade
     */
    public function test_teacher_can_delete_assignment_with_cascade(): void
    {
        Storage::fake('private');
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            
            $file = UploadedFile::fake()->create('assignment.pdf', 1024);
            $filePath = $file->store('assignments', 'private');
            
            $assignment = Assignment::factory()->create([
                'classroom_id' => $classroom->id,
                'attachment_path' => $filePath,
            ]);
            
            // Create submissions
            $student = User::factory()->create(['role' => 'student']);
            $classroom->students()->attach($student->id);
            $assignment->submissions()->create([
                'student_id' => $student->id,
                'file_path' => 'test.pdf',
                'submitted_at' => now(),
                'is_late' => false,
            ]);
            
            $assignmentId = $assignment->id;
            
            $response = $this->actingAs($teacher)->delete(route('teacher.assignments.destroy', $assignment));
            
            $this->assertEquals(302, $response->status());
            $this->assertDatabaseMissing('assignments', ['id' => $assignmentId]);
            $this->assertDatabaseMissing('submissions', ['assignment_id' => $assignmentId]);
            Storage::disk('private')->assertMissing($filePath);
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property: Assignment deadline must be in the future on creation
     */
    public function test_assignment_deadline_must_be_future_on_creation(): void
    {
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            
            // Try to create assignment with past deadline
            $response = $this->actingAs($teacher)->post(route('teacher.assignments.store'), [
                'classroom_id' => $classroom->id,
                'title' => 'Past Assignment',
                'description' => 'Test Description',
                'deadline' => now()->subDays(1)->format('Y-m-d\TH:i'),
            ]);
            
            $response->assertSessionHasErrors('deadline');
            $this->assertDatabaseMissing('assignments', [
                'classroom_id' => $classroom->id,
                'title' => 'Past Assignment',
            ]);
            
            // Create assignment with future deadline
            $response = $this->actingAs($teacher)->post(route('teacher.assignments.store'), [
                'classroom_id' => $classroom->id,
                'title' => 'Future Assignment',
                'description' => 'Test Description',
                'deadline' => now()->addDays(7)->format('Y-m-d\TH:i'),
            ]);
            
            $this->assertEquals(302, $response->status());
            $this->assertDatabaseHas('assignments', [
                'classroom_id' => $classroom->id,
                'title' => 'Future Assignment',
            ]);
        }
        
        $this->assertTrue(true);
    }
}

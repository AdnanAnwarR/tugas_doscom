<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentSubmissionPropertyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Property 25: On-time submission marking
     * Submissions before deadline are marked as on-time
     * **Validates: Requirements 8.1**
     */
    public function test_on_time_submission_marking(): void
    {
        Storage::fake('private');
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $student = User::factory()->create(['role' => 'student']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            $classroom->students()->attach($student->id);
            
            $assignment = Assignment::factory()->create([
                'classroom_id' => $classroom->id,
                'deadline' => now()->addDays(7),
            ]);
            
            $file = UploadedFile::fake()->create('submission.pdf', 1024);
            
            $response = $this->actingAs($student)->post(route('student.submissions.submit', $assignment), [
                'file' => $file,
            ]);
            
            $this->assertEquals(302, $response->status());
            
            $submission = $assignment->submissions()->where('student_id', $student->id)->first();
            $this->assertNotNull($submission);
            $this->assertFalse($submission->is_late);
            $this->assertNotNull($submission->submitted_at);
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property 26: Late submission marking
     * Submissions after deadline are marked as late
     * **Validates: Requirements 8.2**
     */
    public function test_late_submission_marking(): void
    {
        Storage::fake('private');
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $student = User::factory()->create(['role' => 'student']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            $classroom->students()->attach($student->id);
            
            $assignment = Assignment::factory()->create([
                'classroom_id' => $classroom->id,
                'deadline' => now()->subDays(1), // Past deadline
            ]);
            
            $file = UploadedFile::fake()->create('submission.pdf', 1024);
            
            $response = $this->actingAs($student)->post(route('student.submissions.submit', $assignment), [
                'file' => $file,
            ]);
            
            $this->assertEquals(302, $response->status());
            
            $submission = $assignment->submissions()->where('student_id', $student->id)->first();
            $this->assertNotNull($submission);
            $this->assertTrue($submission->is_late);
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property 27: Submission update before deadline
     * Students can resubmit before deadline
     * **Validates: Requirements 8.3**
     */
    public function test_submission_update_before_deadline(): void
    {
        Storage::fake('private');
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $student = User::factory()->create(['role' => 'student']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            $classroom->students()->attach($student->id);
            
            $assignment = Assignment::factory()->create([
                'classroom_id' => $classroom->id,
                'deadline' => now()->addDays(7),
            ]);
            
            // First submission
            $file1 = UploadedFile::fake()->create('submission1.pdf', 1024);
            $response = $this->actingAs($student)->post(route('student.submissions.submit', $assignment), [
                'file' => $file1,
            ]);
            
            $this->assertEquals(302, $response->status());
            $this->assertEquals(1, $assignment->submissions()->where('student_id', $student->id)->count());
            
            // Resubmission before deadline
            $file2 = UploadedFile::fake()->create('submission2.pdf', 1024);
            $response = $this->actingAs($student)->post(route('student.submissions.submit', $assignment), [
                'file' => $file2,
            ]);
            
            $this->assertEquals(302, $response->status());
            $this->assertEquals(1, $assignment->submissions()->where('student_id', $student->id)->count());
            
            $submission = $assignment->submissions()->where('student_id', $student->id)->first();
            $this->assertFalse($submission->is_late);
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property 28: File validation
     * Only allowed file types and sizes are accepted
     * **Validates: Requirements 8.5**
     */
    public function test_file_validation(): void
    {
        Storage::fake('private');
        $iterations = 50;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $student = User::factory()->create(['role' => 'student']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            $classroom->students()->attach($student->id);
            
            $assignment = Assignment::factory()->create([
                'classroom_id' => $classroom->id,
                'deadline' => now()->addDays(7),
            ]);
            
            // Test invalid file type
            $invalidFile = UploadedFile::fake()->create('submission.txt', 1024);
            $response = $this->actingAs($student)->post(route('student.submissions.submit', $assignment), [
                'file' => $invalidFile,
            ]);
            
            $response->assertSessionHasErrors('file');
            
            // Test file too large (>10MB)
            $largeFile = UploadedFile::fake()->create('submission.pdf', 11000);
            $response = $this->actingAs($student)->post(route('student.submissions.submit', $assignment), [
                'file' => $largeFile,
            ]);
            
            $response->assertSessionHasErrors('file');
            
            // Test valid file types
            $validTypes = ['pdf', 'doc', 'docx', 'zip'];
            foreach ($validTypes as $type) {
                $validFile = UploadedFile::fake()->create("submission.{$type}", 1024);
                $response = $this->actingAs($student)->post(route('student.submissions.submit', $assignment), [
                    'file' => $validFile,
                ]);
                
                $this->assertEquals(302, $response->status());
            }
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property: Cannot resubmit after deadline
     */
    public function test_cannot_resubmit_after_deadline(): void
    {
        Storage::fake('private');
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $student = User::factory()->create(['role' => 'student']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            $classroom->students()->attach($student->id);
            
            $assignment = Assignment::factory()->create([
                'classroom_id' => $classroom->id,
                'deadline' => now()->addHours(1),
            ]);
            
            // First submission before deadline
            $file1 = UploadedFile::fake()->create('submission1.pdf', 1024);
            $response = $this->actingAs($student)->post(route('student.submissions.submit', $assignment), [
                'file' => $file1,
            ]);
            
            $this->assertEquals(302, $response->status());
            
            // Update deadline to past
            $assignment->update(['deadline' => now()->subHours(1)]);
            
            // Try to resubmit after deadline
            $file2 = UploadedFile::fake()->create('submission2.pdf', 1024);
            $response = $this->actingAs($student)->post(route('student.submissions.submit', $assignment), [
                'file' => $file2,
            ]);
            
            $response->assertSessionHas('error');
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property: Student can only submit to enrolled classrooms
     */
    public function test_student_can_only_submit_to_enrolled_classrooms(): void
    {
        Storage::fake('private');
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $student = User::factory()->create(['role' => 'student']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            
            $assignment = Assignment::factory()->create([
                'classroom_id' => $classroom->id,
                'deadline' => now()->addDays(7),
            ]);
            
            $file = UploadedFile::fake()->create('submission.pdf', 1024);
            
            // Try to submit without enrollment
            $response = $this->actingAs($student)->post(route('student.submissions.submit', $assignment), [
                'file' => $file,
            ]);
            
            $this->assertEquals(403, $response->status());
            
            // Enroll and try again
            $classroom->students()->attach($student->id);
            
            $response = $this->actingAs($student)->post(route('student.submissions.submit', $assignment), [
                'file' => $file,
            ]);
            
            $this->assertEquals(302, $response->status());
        }
        
        $this->assertTrue(true);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentClassroomPropertyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Property 22: Student enrollment adds to classroom
     * Students can enroll in classrooms using valid class codes
     * **Validates: Requirements 7.1**
     */
    public function test_student_enrollment_adds_to_classroom(): void
    {
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $student = User::factory()->create(['role' => 'student']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            
            $response = $this->actingAs($student)->post(route('student.classes.enroll'), [
                'class_code' => $classroom->class_code,
            ]);
            
            $this->assertEquals(302, $response->status());
            $this->assertTrue($classroom->students()->where('user_id', $student->id)->exists());
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property 23: Duplicate enrollment prevention
     * Students cannot enroll in the same classroom twice
     * **Validates: Requirements 7.4**
     */
    public function test_duplicate_enrollment_prevention(): void
    {
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $student = User::factory()->create(['role' => 'student']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            
            // First enrollment
            $response = $this->actingAs($student)->post(route('student.classes.enroll'), [
                'class_code' => $classroom->class_code,
            ]);
            
            $this->assertEquals(302, $response->status());
            $this->assertEquals(1, $classroom->students()->where('user_id', $student->id)->count());
            
            // Second enrollment attempt
            $response = $this->actingAs($student)->post(route('student.classes.enroll'), [
                'class_code' => $classroom->class_code,
            ]);
            
            $response->assertSessionHasErrors('class_code');
            $this->assertEquals(1, $classroom->students()->where('user_id', $student->id)->count());
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property 24: Class code validation
     * Invalid class codes are rejected
     * **Validates: Requirements 7.5**
     */
    public function test_class_code_validation(): void
    {
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $student = User::factory()->create(['role' => 'student']);
            
            // Try with invalid class code
            $response = $this->actingAs($student)->post(route('student.classes.enroll'), [
                'class_code' => 'INVALID',
            ]);
            
            $response->assertSessionHasErrors('class_code');
            
            // Try with empty class code
            $response = $this->actingAs($student)->post(route('student.classes.enroll'), [
                'class_code' => '',
            ]);
            
            $response->assertSessionHasErrors('class_code');
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property 37: Student sees only enrolled classrooms
     * Students can only view classrooms they are enrolled in
     * **Validates: Requirements 7.2**
     */
    public function test_student_sees_only_enrolled_classrooms(): void
    {
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $student = User::factory()->create(['role' => 'student']);
            
            $classroom1 = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            $classroom2 = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            
            // Enroll in classroom1 only
            $classroom1->students()->attach($student->id);
            
            // Student can view enrolled classroom
            $response = $this->actingAs($student)->get(route('student.classes.show', $classroom1));
            $this->assertEquals(200, $response->status());
            
            // Student cannot view non-enrolled classroom
            $response = $this->actingAs($student)->get(route('student.classes.show', $classroom2));
            $this->assertEquals(403, $response->status());
            
            // Index only shows enrolled classrooms
            $response = $this->actingAs($student)->get(route('student.classes.index'));
            $this->assertEquals(200, $response->status());
            $response->assertSee($classroom1->name);
            $response->assertDontSee($classroom2->name);
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property: Class code is case-insensitive
     */
    public function test_class_code_is_case_insensitive(): void
    {
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $student = User::factory()->create(['role' => 'student']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            
            // Try with lowercase class code
            $response = $this->actingAs($student)->post(route('student.classes.enroll'), [
                'class_code' => strtolower($classroom->class_code),
            ]);
            
            $this->assertEquals(302, $response->status());
            $this->assertTrue($classroom->students()->where('user_id', $student->id)->exists());
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property: Student can view classroom details after enrollment
     */
    public function test_student_can_view_classroom_details_after_enrollment(): void
    {
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $student = User::factory()->create(['role' => 'student']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            
            // Enroll student
            $classroom->students()->attach($student->id);
            
            // Student can view classroom details
            $response = $this->actingAs($student)->get(route('student.classes.show', $classroom));
            $this->assertEquals(200, $response->status());
            $response->assertSee($classroom->name);
            $response->assertSee($classroom->description);
            $response->assertSee($classroom->teacher->name);
        }
        
        $this->assertTrue(true);
    }

    /**
     * Property: Non-student cannot access student routes
     */
    public function test_non_student_cannot_access_student_routes(): void
    {
        $iterations = 50;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $admin = User::factory()->create(['role' => 'admin']);
            
            // Teacher cannot access
            $response = $this->actingAs($teacher)->get(route('student.classes.index'));
            $this->assertEquals(403, $response->status());
            
            // Admin cannot access
            $response = $this->actingAs($admin)->get(route('student.classes.index'));
            $this->assertEquals(403, $response->status());
        }
        
        $this->assertTrue(true);
    }
}

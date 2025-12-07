<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Exam;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherClassroomPropertyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Property 12: Teacher classroom name uniqueness
     * Validates: Requirements 4.5
     */
    public function test_teacher_cannot_create_duplicate_classroom_names(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        
        // Create first classroom
        $classData = [
            'name' => 'Mathematics 101',
            'description' => 'Basic mathematics course',
        ];
        
        $response = $this->actingAs($teacher)->post(route('teacher.classes.store'), $classData);
        $response->assertRedirect(route('teacher.classes.index'));
        
        // Try to create another classroom with same name
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $response = $this->actingAs($teacher)->post(route('teacher.classes.store'), $classData);
            $response->assertSessionHasErrors('name');
        }
        
        // Only one classroom should exist
        $this->assertCount(1, Classroom::where('teacher_id', $teacher->id)->get());
    }

    /**
     * Property 35: Teacher sees only owned classrooms
     * Validates: Requirements 4.3
     */
    public function test_teacher_sees_only_owned_classrooms(): void
    {
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher1 = User::factory()->create(['role' => 'teacher']);
            $teacher2 = User::factory()->create(['role' => 'teacher']);
            
            // Create classrooms for both teachers
            $class1 = Classroom::factory()->create(['teacher_id' => $teacher1->id]);
            $class2 = Classroom::factory()->create(['teacher_id' => $teacher2->id]);
            
            // Teacher 1 should only see their own classroom
            $response = $this->actingAs($teacher1)->get(route('teacher.classes.index'));
            $response->assertStatus(200);
            $response->assertSee($class1->name);
            $response->assertDontSee($class2->name);
            
            // Teacher 2 should only see their own classroom
            $response = $this->actingAs($teacher2)->get(route('teacher.classes.index'));
            $response->assertStatus(200);
            $response->assertSee($class2->name);
            $response->assertDontSee($class1->name);
        }
    }

    /**
     * Test teacher can create classrooms
     */
    public function test_teacher_can_create_classrooms(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        
        $iterations = 50;
        
        for ($i = 0; $i < $iterations; $i++) {
            $classData = [
                'name' => fake()->unique()->words(3, true),
                'description' => fake()->sentence(),
            ];
            
            $response = $this->actingAs($teacher)->post(route('teacher.classes.store'), $classData);
            
            $response->assertRedirect(route('teacher.classes.index'));
            $this->assertDatabaseHas('classrooms', [
                'name' => $classData['name'],
                'teacher_id' => $teacher->id,
            ]);
        }
        
        $this->assertCount($iterations, Classroom::where('teacher_id', $teacher->id)->get());
    }

    /**
     * Test teacher can update own classrooms
     */
    public function test_teacher_can_update_own_classrooms(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        
        $iterations = 50;
        
        for ($i = 0; $i < $iterations; $i++) {
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            
            $updateData = [
                'name' => fake()->unique()->words(3, true),
                'description' => fake()->sentence(),
            ];
            
            $response = $this->actingAs($teacher)->put(route('teacher.classes.update', $classroom), $updateData);
            
            $response->assertRedirect(route('teacher.classes.index'));
            $classroom->refresh();
            
            $this->assertEquals($updateData['name'], $classroom->name);
            $this->assertEquals($updateData['description'], $classroom->description);
        }
    }

    /**
     * Test teacher cannot update other teacher's classrooms
     */
    public function test_teacher_cannot_update_other_teachers_classrooms(): void
    {
        $teacher1 = User::factory()->create(['role' => 'teacher']);
        $teacher2 = User::factory()->create(['role' => 'teacher']);
        
        $iterations = 50;
        
        for ($i = 0; $i < $iterations; $i++) {
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher1->id]);
            
            $updateData = [
                'name' => fake()->words(3, true),
                'description' => fake()->sentence(),
            ];
            
            $response = $this->actingAs($teacher2)->put(route('teacher.classes.update', $classroom), $updateData);
            
            $response->assertStatus(403);
        }
    }

    /**
     * Test teacher can delete empty classrooms
     */
    public function test_teacher_can_delete_empty_classrooms(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        
        $iterations = 50;
        
        for ($i = 0; $i < $iterations; $i++) {
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            $classroomId = $classroom->id;
            
            $response = $this->actingAs($teacher)->delete(route('teacher.classes.destroy', $classroom));
            
            $response->assertRedirect(route('teacher.classes.index'));
            $this->assertDatabaseMissing('classrooms', ['id' => $classroomId]);
        }
    }

    /**
     * Test teacher cannot delete classrooms with students
     */
    public function test_teacher_cannot_delete_classrooms_with_students(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        
        $iterations = 50;
        
        for ($i = 0; $i < $iterations; $i++) {
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            
            // Add a student
            $student = User::factory()->create(['role' => 'student']);
            $classroom->students()->attach($student->id);
            
            $response = $this->actingAs($teacher)->delete(route('teacher.classes.destroy', $classroom));
            
            $response->assertStatus(403);
            $this->assertDatabaseHas('classrooms', ['id' => $classroom->id]);
        }
    }

    /**
     * Test teacher cannot delete classrooms with assignments
     */
    public function test_teacher_cannot_delete_classrooms_with_assignments(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        
        $iterations = 50;
        
        for ($i = 0; $i < $iterations; $i++) {
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            
            // Add an assignment
            Assignment::factory()->create(['classroom_id' => $classroom->id]);
            
            $response = $this->actingAs($teacher)->delete(route('teacher.classes.destroy', $classroom));
            
            $response->assertStatus(403);
            $this->assertDatabaseHas('classrooms', ['id' => $classroom->id]);
        }
    }

    /**
     * Test teacher cannot delete classrooms with exams
     */
    public function test_teacher_cannot_delete_classrooms_with_exams(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        
        $iterations = 50;
        
        for ($i = 0; $i < $iterations; $i++) {
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            
            // Add an exam
            Exam::factory()->create(['classroom_id' => $classroom->id]);
            
            $response = $this->actingAs($teacher)->delete(route('teacher.classes.destroy', $classroom));
            
            $response->assertStatus(403);
            $this->assertDatabaseHas('classrooms', ['id' => $classroom->id]);
        }
    }

    /**
     * Test student cannot access teacher classroom management
     */
    public function test_student_cannot_access_teacher_classroom_management(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        
        $response = $this->actingAs($student)->get(route('teacher.classes.index'));
        $response->assertStatus(403);
    }

    /**
     * Test admin cannot access teacher classroom management
     */
    public function test_admin_cannot_access_teacher_classroom_management(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $response = $this->actingAs($admin)->get(route('teacher.classes.index'));
        $response->assertStatus(403);
    }
}

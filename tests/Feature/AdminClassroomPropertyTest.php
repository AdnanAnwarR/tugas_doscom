<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminClassroomPropertyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Property 9: Classroom creation with teacher assignment
     * Validates: Requirements 2.1, 4.1
     */
    public function test_admin_can_create_classrooms_with_teacher_assignment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            
            $classData = [
                'name' => fake()->words(3, true),
                'description' => fake()->sentence(),
                'teacher_id' => $teacher->id,
            ];
            
            $response = $this->actingAs($admin)->post(route('admin.classes.store'), $classData);
            
            $response->assertRedirect(route('admin.classes.index'));
            
            $this->assertDatabaseHas('classrooms', [
                'name' => $classData['name'],
                'teacher_id' => $teacher->id,
            ]);
            
            $classroom = Classroom::where('name', $classData['name'])->first();
            $this->assertNotNull($classroom->class_code);
            $this->assertEquals(6, strlen($classroom->class_code));
        }
        
        $this->assertCount($iterations, Classroom::all());
    }

    /**
     * Property 10: Classroom update preserves related data
     * Validates: Requirements 2.2
     */
    public function test_admin_can_update_classrooms_preserving_related_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            
            // Add some students
            $students = User::factory()->count(3)->create(['role' => 'student']);
            $classroom->students()->attach($students->pluck('id'));
            
            $originalClassCode = $classroom->class_code;
            $originalStudentCount = $classroom->students()->count();
            
            $newTeacher = User::factory()->create(['role' => 'teacher']);
            $updateData = [
                'name' => fake()->words(3, true),
                'description' => fake()->sentence(),
                'teacher_id' => $newTeacher->id,
            ];
            
            $response = $this->actingAs($admin)->put(route('admin.classes.update', $classroom), $updateData);
            
            $response->assertRedirect(route('admin.classes.index'));
            $classroom->refresh();
            
            $this->assertEquals($updateData['name'], $classroom->name);
            $this->assertEquals($newTeacher->id, $classroom->teacher_id);
            $this->assertEquals($originalClassCode, $classroom->class_code);
            $this->assertEquals($originalStudentCount, $classroom->students()->count());
        }
    }

    /**
     * Property 11: Classroom deletion cascades
     * Validates: Requirements 2.3
     */
    public function test_admin_can_delete_classrooms_with_cascade(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $teacher = User::factory()->create(['role' => 'teacher']);
            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            
            // Add students
            $students = User::factory()->count(2)->create(['role' => 'student']);
            $classroom->students()->attach($students->pluck('id'));
            
            $classroomId = $classroom->id;
            
            $response = $this->actingAs($admin)->delete(route('admin.classes.destroy', $classroom));
            
            $response->assertRedirect(route('admin.classes.index'));
            $this->assertDatabaseMissing('classrooms', ['id' => $classroomId]);
            
            // Check that pivot entries are also deleted
            $this->assertDatabaseMissing('classroom_student', ['classroom_id' => $classroomId]);
        }
    }

    /**
     * Property 13: Classroom requires teacher
     * Validates: Requirements 2.5
     */
    public function test_admin_cannot_create_classroom_with_non_teacher(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            // Try with student
            $student = User::factory()->create(['role' => 'student']);
            
            $classData = [
                'name' => fake()->words(3, true),
                'description' => fake()->sentence(),
                'teacher_id' => $student->id,
            ];
            
            $response = $this->actingAs($admin)->post(route('admin.classes.store'), $classData);
            
            $response->assertSessionHasErrors('teacher_id');
        }
        
        // No classrooms should be created
        $this->assertCount(0, Classroom::all());
    }

    /**
     * Test classroom stats are accurate
     */
    public function test_classroom_stats_are_accurate(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $teacher = User::factory()->create(['role' => 'teacher']);
        $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
        
        // Add students
        $students = User::factory()->count(5)->create(['role' => 'student']);
        $classroom->students()->attach($students->pluck('id'));
        
        $response = $this->actingAs($admin)->get(route('admin.classes.show', $classroom));
        
        $response->assertStatus(200);
        $response->assertViewHas('stats', function ($stats) {
            return $stats['students_count'] === 5 &&
                   $stats['assignments_count'] === 0 &&
                   $stats['exams_count'] === 0;
        });
    }

    /**
     * Test class code is unique
     */
    public function test_class_codes_are_unique(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $teacher = User::factory()->create(['role' => 'teacher']);
        
        $classCodes = [];
        
        for ($i = 0; $i < 50; $i++) {
            $classData = [
                'name' => fake()->words(3, true),
                'description' => fake()->sentence(),
                'teacher_id' => $teacher->id,
            ];
            
            $response = $this->actingAs($admin)->post(route('admin.classes.store'), $classData);
            $response->assertRedirect(route('admin.classes.index'));
            
            $classroom = Classroom::where('name', $classData['name'])->first();
            $this->assertNotContains($classroom->class_code, $classCodes);
            $classCodes[] = $classroom->class_code;
        }
        
        $this->assertCount(50, array_unique($classCodes));
    }

    /**
     * Test non-admin cannot access classroom management
     */
    public function test_non_admin_cannot_access_classroom_management(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $student = User::factory()->create(['role' => 'student']);
        
        // Teacher cannot access admin classroom management
        $response = $this->actingAs($teacher)->get(route('admin.classes.index'));
        $response->assertStatus(403);
        
        // Student cannot access
        $response = $this->actingAs($student)->get(route('admin.classes.index'));
        $response->assertStatus(403);
    }

    /**
     * Test classroom update does not change class code
     */
    public function test_classroom_update_does_not_change_class_code(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $teacher = User::factory()->create(['role' => 'teacher']);
        $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
        
        $originalClassCode = $classroom->class_code;
        
        $updateData = [
            'name' => 'Updated Name',
            'description' => 'Updated Description',
            'teacher_id' => $teacher->id,
        ];
        
        $response = $this->actingAs($admin)->put(route('admin.classes.update', $classroom), $updateData);
        
        $response->assertRedirect(route('admin.classes.index'));
        $classroom->refresh();
        
        $this->assertEquals($originalClassCode, $classroom->class_code);
    }
}

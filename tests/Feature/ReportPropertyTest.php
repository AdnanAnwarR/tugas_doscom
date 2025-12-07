<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Classroom;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\Submission;
use App\Models\ExamAttempt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportPropertyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Property 40: Report filtering correctness
     * Validates: Requirements 13.4
     */
    public function test_report_filtering_correctness(): void
    {
        for ($i = 0; $i < 100; $i++) {
            $admin = User::factory()->create(['role' => 'admin']);
            $teacher = User::factory()->create(['role' => 'teacher']);
            $student = User::factory()->create(['role' => 'student']);

            // Create classrooms with different dates
            $classroom1 = Classroom::factory()->create([
                'teacher_id' => $teacher->id,
                'created_at' => now()->subDays(10),
            ]);
            $classroom2 = Classroom::factory()->create([
                'teacher_id' => $teacher->id,
                'created_at' => now()->subDays(5),
            ]);

            $classroom1->students()->attach($student->id);
            $classroom2->students()->attach($student->id);

            // Create assignments with different deadlines
            $assignment1 = Assignment::factory()->create([
                'classroom_id' => $classroom1->id,
                'deadline' => now()->subDays(8),
            ]);
            $assignment2 = Assignment::factory()->create([
                'classroom_id' => $classroom2->id,
                'deadline' => now()->subDays(3),
            ]);

            // Test classroom report filtering by date
            $response = $this->actingAs($admin)->post(route('admin.reports.generate'), [
                'report_type' => 'classroom',
                'start_date' => now()->subDays(7)->format('Y-m-d'),
                'end_date' => now()->format('Y-m-d'),
            ]);

            $response->assertStatus(200);
            $response->assertViewHas('data');
            $data = $response->viewData('data');

            // Should only include classroom2 (created within date range)
            $this->assertCount(1, $data);
            $this->assertEquals($classroom2->id, $data[0]['classroom']->id);

            // Test assignment report filtering by classroom
            $response = $this->actingAs($admin)->post(route('admin.reports.generate'), [
                'report_type' => 'assignment',
                'classroom_id' => $classroom1->id,
            ]);

            $response->assertStatus(200);
            $response->assertViewHas('data');
            $data = $response->viewData('data');

            // Should only include assignments from classroom1
            $this->assertCount(1, $data);
            $this->assertEquals($assignment1->id, $data[0]['assignment']->id);

            // Clean up for next iteration
            User::query()->delete();
            Classroom::query()->delete();
            Assignment::query()->delete();
        }
    }

    /**
     * Test admin can generate classroom report
     */
    public function test_admin_can_generate_classroom_report(): void
    {
        for ($i = 0; $i < 50; $i++) {
            $admin = User::factory()->create(['role' => 'admin']);
            $teacher = User::factory()->create(['role' => 'teacher']);
            $student = User::factory()->create(['role' => 'student']);

            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            $classroom->students()->attach($student->id);

            $assignment = Assignment::factory()->create(['classroom_id' => $classroom->id]);
            $exam = Exam::factory()->create(['classroom_id' => $classroom->id]);

            Submission::factory()->create([
                'assignment_id' => $assignment->id,
                'student_id' => $student->id,
            ]);

            ExamAttempt::factory()->create([
                'exam_id' => $exam->id,
                'student_id' => $student->id,
                'score' => 85.5,
            ]);

            $response = $this->actingAs($admin)->post(route('admin.reports.generate'), [
                'report_type' => 'classroom',
            ]);

            $response->assertStatus(200);
            $response->assertViewHas('data');
            $data = $response->viewData('data');

            $this->assertCount(1, $data);
            $this->assertEquals(1, $data[0]['student_count']);
            $this->assertEquals(1, $data[0]['assignment_count']);
            $this->assertEquals(1, $data[0]['exam_count']);
            $this->assertEquals(85.5, $data[0]['average_grade']);

            // Clean up for next iteration
            User::query()->delete();
            Classroom::query()->delete();
            Assignment::query()->delete();
            Exam::query()->delete();
            Submission::query()->delete();
            ExamAttempt::query()->delete();
        }
    }

    /**
     * Test admin can generate assignment report
     */
    public function test_admin_can_generate_assignment_report(): void
    {
        for ($i = 0; $i < 50; $i++) {
            $admin = User::factory()->create(['role' => 'admin']);
            $teacher = User::factory()->create(['role' => 'teacher']);
            $student1 = User::factory()->create(['role' => 'student']);
            $student2 = User::factory()->create(['role' => 'student']);

            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            $classroom->students()->attach([$student1->id, $student2->id]);

            $assignment = Assignment::factory()->create(['classroom_id' => $classroom->id]);

            // One on-time submission, one late submission
            Submission::factory()->create([
                'assignment_id' => $assignment->id,
                'student_id' => $student1->id,
                'is_late' => false,
            ]);

            Submission::factory()->create([
                'assignment_id' => $assignment->id,
                'student_id' => $student2->id,
                'is_late' => true,
            ]);

            $response = $this->actingAs($admin)->post(route('admin.reports.generate'), [
                'report_type' => 'assignment',
            ]);

            $response->assertStatus(200);
            $response->assertViewHas('data');
            $data = $response->viewData('data');

            $this->assertCount(1, $data);
            $this->assertEquals(2, $data[0]['total_students']);
            $this->assertEquals(2, $data[0]['submitted_count']);
            $this->assertEquals(1, $data[0]['late_count']);
            $this->assertEquals(100, $data[0]['submission_rate']);
            $this->assertEquals(50, $data[0]['on_time_rate']);

            // Clean up for next iteration
            User::query()->delete();
            Classroom::query()->delete();
            Assignment::query()->delete();
            Submission::query()->delete();
        }
    }

    /**
     * Test admin can generate exam report
     */
    public function test_admin_can_generate_exam_report(): void
    {
        for ($i = 0; $i < 50; $i++) {
            $admin = User::factory()->create(['role' => 'admin']);
            $teacher = User::factory()->create(['role' => 'teacher']);
            $student1 = User::factory()->create(['role' => 'student']);
            $student2 = User::factory()->create(['role' => 'student']);

            $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
            $classroom->students()->attach([$student1->id, $student2->id]);

            $exam = Exam::factory()->create(['classroom_id' => $classroom->id]);

            ExamAttempt::factory()->create([
                'exam_id' => $exam->id,
                'student_id' => $student1->id,
                'score' => 90,
            ]);

            ExamAttempt::factory()->create([
                'exam_id' => $exam->id,
                'student_id' => $student2->id,
                'score' => 70,
            ]);

            $response = $this->actingAs($admin)->post(route('admin.reports.generate'), [
                'report_type' => 'exam',
            ]);

            $response->assertStatus(200);
            $response->assertViewHas('data');
            $data = $response->viewData('data');

            $this->assertCount(1, $data);
            $this->assertEquals(2, $data[0]['total_students']);
            $this->assertEquals(2, $data[0]['attempt_count']);
            $this->assertEquals(80, $data[0]['average_score']);
            $this->assertEquals(90, $data[0]['highest_score']);
            $this->assertEquals(70, $data[0]['lowest_score']);
            $this->assertEquals(100, $data[0]['completion_rate']);

            // Clean up for next iteration
            User::query()->delete();
            Classroom::query()->delete();
            Exam::query()->delete();
            ExamAttempt::query()->delete();
        }
    }

    /**
     * Test teacher can only generate reports for owned classrooms
     */
    public function test_teacher_can_only_generate_reports_for_owned_classrooms(): void
    {
        for ($i = 0; $i < 50; $i++) {
            $teacher1 = User::factory()->create(['role' => 'teacher']);
            $teacher2 = User::factory()->create(['role' => 'teacher']);

            $classroom1 = Classroom::factory()->create(['teacher_id' => $teacher1->id]);
            $classroom2 = Classroom::factory()->create(['teacher_id' => $teacher2->id]);

            // Teacher1 tries to generate report for their own classroom
            $response = $this->actingAs($teacher1)->post(route('teacher.reports.generate'), [
                'report_type' => 'classroom',
                'classroom_id' => $classroom1->id,
            ]);

            $response->assertStatus(200);

            // Teacher1 tries to generate report for teacher2's classroom
            $response = $this->actingAs($teacher1)->post(route('teacher.reports.generate'), [
                'report_type' => 'classroom',
                'classroom_id' => $classroom2->id,
            ]);

            $response->assertStatus(403);

            // Clean up for next iteration
            User::query()->delete();
            Classroom::query()->delete();
        }
    }

    /**
     * Test report validates required fields
     */
    public function test_report_validates_required_fields(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // Missing report_type
        $response = $this->actingAs($admin)->post(route('admin.reports.generate'), []);
        $response->assertSessionHasErrors('report_type');

        // Invalid report_type
        $response = $this->actingAs($admin)->post(route('admin.reports.generate'), [
            'report_type' => 'invalid',
        ]);
        $response->assertSessionHasErrors('report_type');

        // Invalid date range
        $response = $this->actingAs($admin)->post(route('admin.reports.generate'), [
            'report_type' => 'classroom',
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->subDays(5)->format('Y-m-d'),
        ]);
        $response->assertSessionHasErrors('end_date');
    }
}

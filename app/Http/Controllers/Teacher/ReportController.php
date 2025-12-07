<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\Submission;
use App\Models\ExamAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::where('teacher_id', Auth::id())->get();
        return view('teacher.reports.index', compact('classrooms'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:classroom,assignment,exam',
            'classroom_id' => 'nullable|exists:classrooms,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $reportType = $request->report_type;
        $classroomId = $request->classroom_id;
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        // Verify teacher owns the classroom if specified
        if ($classroomId) {
            $classroom = Classroom::findOrFail($classroomId);
            if ($classroom->teacher_id !== Auth::id()) {
                abort(403, 'Unauthorized access to classroom');
            }
        }

        $data = match ($reportType) {
            'classroom' => $this->generateClassroomReport($classroomId, $startDate, $endDate),
            'assignment' => $this->generateAssignmentReport($classroomId, $startDate, $endDate),
            'exam' => $this->generateExamReport($classroomId, $startDate, $endDate),
        };

        $classrooms = Classroom::where('teacher_id', Auth::id())->get();

        return view('teacher.reports.index', compact('data', 'reportType', 'classrooms', 'classroomId', 'startDate', 'endDate'));
    }

    private function generateClassroomReport($classroomId, $startDate, $endDate)
    {
        $query = Classroom::with(['students'])
            ->where('teacher_id', Auth::id());

        if ($classroomId) {
            $query->where('id', $classroomId);
        }

        if ($startDate) {
            $query->where('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }

        $classrooms = $query->get();

        $report = [];
        foreach ($classrooms as $classroom) {
            $submissions = Submission::whereHas('assignment', function ($q) use ($classroom) {
                $q->where('classroom_id', $classroom->id);
            })->get();

            $examAttempts = ExamAttempt::whereHas('exam', function ($q) use ($classroom) {
                $q->where('classroom_id', $classroom->id);
            })->get();

            $report[] = [
                'classroom' => $classroom,
                'student_count' => $classroom->students->count(),
                'assignment_count' => $classroom->assignments->count(),
                'exam_count' => $classroom->exams->count(),
                'average_grade' => $examAttempts->avg('score') ?? 0,
                'submission_rate' => $classroom->assignments->count() > 0
                    ? ($submissions->count() / ($classroom->assignments->count() * $classroom->students->count())) * 100
                    : 0,
            ];
        }

        return $report;
    }

    private function generateAssignmentReport($classroomId, $startDate, $endDate)
    {
        $query = Assignment::with(['classroom', 'submissions'])
            ->whereHas('classroom', function ($q) {
                $q->where('teacher_id', Auth::id());
            });

        if ($classroomId) {
            $query->where('classroom_id', $classroomId);
        }

        if ($startDate) {
            $query->where('deadline', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('deadline', '<=', $endDate);
        }

        $assignments = $query->get();

        $report = [];
        foreach ($assignments as $assignment) {
            $totalStudents = $assignment->classroom->students->count();
            $submittedCount = $assignment->submissions->count();
            $lateCount = $assignment->submissions->where('is_late', true)->count();

            $report[] = [
                'assignment' => $assignment,
                'total_students' => $totalStudents,
                'submitted_count' => $submittedCount,
                'late_count' => $lateCount,
                'submission_rate' => $totalStudents > 0 ? ($submittedCount / $totalStudents) * 100 : 0,
                'on_time_rate' => $submittedCount > 0 ? (($submittedCount - $lateCount) / $submittedCount) * 100 : 0,
            ];
        }

        return $report;
    }

    private function generateExamReport($classroomId, $startDate, $endDate)
    {
        $query = Exam::with(['classroom', 'attempts'])
            ->whereHas('classroom', function ($q) {
                $q->where('teacher_id', Auth::id());
            });

        if ($classroomId) {
            $query->where('classroom_id', $classroomId);
        }

        if ($startDate) {
            $query->where('deadline', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('deadline', '<=', $endDate);
        }

        $exams = $query->get();

        $report = [];
        foreach ($exams as $exam) {
            $attempts = $exam->attempts;
            $scores = $attempts->pluck('score');

            $report[] = [
                'exam' => $exam,
                'total_students' => $exam->classroom->students->count(),
                'attempt_count' => $attempts->count(),
                'average_score' => $scores->avg() ?? 0,
                'highest_score' => $scores->max() ?? 0,
                'lowest_score' => $scores->min() ?? 0,
                'completion_rate' => $exam->classroom->students->count() > 0
                    ? ($attempts->count() / $exam->classroom->students->count()) * 100
                    : 0,
            ];
        }

        return $report;
    }

    public function export(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:classroom,assignment,exam',
            'classroom_id' => 'nullable|exists:classrooms,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'format' => 'required|in:pdf,excel',
        ]);

        // Verify teacher owns the classroom if specified
        if ($request->classroom_id) {
            $classroom = Classroom::findOrFail($request->classroom_id);
            if ($classroom->teacher_id !== Auth::id()) {
                abort(403, 'Unauthorized access to classroom');
            }
        }

        $reportType = $request->report_type;
        $classroomId = $request->classroom_id;
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $format = $request->format;

        $data = match ($reportType) {
            'classroom' => $this->generateClassroomReport($classroomId, $startDate, $endDate),
            'assignment' => $this->generateAssignmentReport($classroomId, $startDate, $endDate),
            'exam' => $this->generateExamReport($classroomId, $startDate, $endDate),
        };

        if ($format === 'pdf') {
            return $this->exportToPdf($data, $reportType);
        } else {
            return $this->exportToExcel($data, $reportType);
        }
    }

    private function exportToPdf($data, $reportType)
    {
        // Placeholder for PDF export
        return response()->json(['message' => 'PDF export not yet implemented']);
    }

    private function exportToExcel($data, $reportType)
    {
        // Placeholder for Excel export
        return response()->json(['message' => 'Excel export not yet implemented']);
    }
}

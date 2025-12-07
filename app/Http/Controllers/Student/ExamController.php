<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Services\SubmissionService;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    protected SubmissionService $submissionService;

    public function __construct(SubmissionService $submissionService)
    {
        $this->submissionService = $submissionService;
    }

    /**
     * Display all exams from enrolled classrooms
     */
    public function index()
    {
        $student = auth()->user();
        $classroomIds = $student->enrolledClassrooms()->pluck('classrooms.id');
        
        $exams = Exam::whereIn('classroom_id', $classroomIds)
            ->with(['classroom.teacher', 'attempts' => function ($query) use ($student) {
                $query->where('student_id', $student->id);
            }])
            ->orderBy('deadline', 'desc')
            ->paginate(10);
        
        return view('student.exams.index', compact('exams'));
    }

    /**
     * Start exam - create exam attempt and display questions
     */
    public function start(Exam $exam)
    {
        // Check if student is enrolled in the classroom
        if (!$exam->classroom->students()->where('user_id', auth()->id())->exists()) {
            abort(403, 'You are not enrolled in this classroom.');
        }

        // Check if already attempted
        $existingAttempt = $this->submissionService->getExamAttempt($exam, auth()->user());
        if ($existingAttempt) {
            return redirect()->route('student.exams.result', $exam)
                ->with('info', 'You have already completed this exam.');
        }

        // Create attempt
        $attempt = $this->submissionService->startExamAttempt($exam, auth()->user());

        if (!$attempt) {
            return back()->with('error', 'Unable to start exam.');
        }

        return view('student.exams.take', compact('exam', 'attempt'));
    }

    /**
     * Submit exam - save answers and calculate score
     */
    public function submit(Request $request, Exam $exam)
    {
        // Check if student is enrolled
        if (!$exam->classroom->students()->where('user_id', auth()->id())->exists()) {
            abort(403, 'You are not enrolled in this classroom.');
        }

        $attempt = $this->submissionService->getExamAttempt($exam, auth()->user());

        if (!$attempt) {
            return back()->with('error', 'No exam attempt found.');
        }

        // Get answers from request
        $answers = $request->input('answers', []);

        // Submit attempt
        $this->submissionService->submitExamAttempt($attempt, $answers);

        return redirect()->route('student.exams.result', $exam)
            ->with('success', 'Exam submitted successfully.');
    }

    /**
     * Display exam result with score
     */
    public function result(Exam $exam)
    {
        // Check if student is enrolled
        if (!$exam->classroom->students()->where('user_id', auth()->id())->exists()) {
            abort(403, 'You are not enrolled in this classroom.');
        }

        $attempt = $this->submissionService->getExamAttempt($exam, auth()->user());

        if (!$attempt) {
            return redirect()->route('student.classes.show', $exam->classroom)
                ->with('error', 'You have not attempted this exam yet.');
        }

        return view('student.exams.result', compact('exam', 'attempt'));
    }
}

<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExamRequest;
use App\Http\Requests\UpdateExamRequest;
use App\Models\Classroom;
use App\Models\Exam;
use App\Services\ExamService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ExamController extends Controller
{
    use AuthorizesRequests;

    protected ExamService $examService;

    public function __construct(ExamService $examService)
    {
        $this->examService = $examService;
    }

    /**
     * Display exams from teacher's classrooms
     */
    public function index()
    {
        $exams = Exam::whereHas('classroom', function ($query) {
            $query->where('teacher_id', auth()->id());
        })->with(['classroom', 'attempts'])->latest()->get();

        return view('teacher.exams.index', compact('exams'));
    }

    /**
     * Show the form for creating a new exam
     */
    public function create()
    {
        $classrooms = Classroom::where('teacher_id', auth()->id())->get();
        return view('teacher.exams.create', compact('classrooms'));
    }

    /**
     * Store a newly created exam
     */
    public function store(StoreExamRequest $request)
    {
        $classroom = Classroom::findOrFail($request->classroom_id);
        $this->authorize('update', $classroom);

        $exam = $this->examService->createExam($request->validated());

        return redirect()->route('teacher.exams.index')
            ->with('success', 'Exam created successfully.');
    }

    /**
     * Display the specified exam with results
     */
    public function show(Exam $exam)
    {
        $this->authorize('view', $exam);

        $exam->load(['classroom', 'attempts.student']);
        $examResults = $this->examService->getExamResults($exam);

        return view('teacher.exams.show', compact('exam', 'examResults'));
    }

    /**
     * Show the form for editing the specified exam (only if no attempts)
     */
    public function edit(Exam $exam)
    {
        $this->authorize('update', $exam);

        if (!$this->examService->canModifyExam($exam)) {
            return redirect()->route('teacher.exams.index')
                ->with('error', 'Cannot edit exam that has attempts.');
        }

        $classrooms = Classroom::where('teacher_id', auth()->id())->get();
        return view('teacher.exams.edit', compact('exam', 'classrooms'));
    }

    /**
     * Update the specified exam (only if no attempts)
     */
    public function update(UpdateExamRequest $request, Exam $exam)
    {
        $this->authorize('update', $exam);

        if (!$this->examService->canModifyExam($exam)) {
            return redirect()->route('teacher.exams.index')
                ->with('error', 'Cannot update exam that has attempts.');
        }

        $classroom = Classroom::findOrFail($request->classroom_id);
        $this->authorize('update', $classroom);

        $this->examService->updateExam($exam, $request->validated());

        return redirect()->route('teacher.exams.index')
            ->with('success', 'Exam updated successfully.');
    }

    /**
     * Remove the specified exam
     */
    public function destroy(Exam $exam)
    {
        $this->authorize('delete', $exam);

        $this->examService->deleteExam($exam);

        return redirect()->route('teacher.exams.index')
            ->with('success', 'Exam deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExamRequest;
use App\Http\Requests\UpdateExamRequest;
use App\Models\Classroom;
use App\Models\Exam;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::with(['classroom.teacher'])
            ->withCount('attempts')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('admin.exams.index', compact('exams'));
    }

    public function create()
    {
        $classrooms = Classroom::with('teacher')->get();
        return view('admin.exams.create', compact('classrooms'));
    }

    public function store(StoreExamRequest $request)
    {
        $data = $request->validated();
        
        // Process questions to convert options from string to array
        if (isset($data['questions'])) {
            foreach ($data['questions'] as $key => $question) {
                if (isset($question['options']) && is_string($question['options'])) {
                    $data['questions'][$key]['options'] = array_filter(explode("\n", $question['options']));
                }
            }
        }
        
        Exam::create($data);
        
        return redirect()->route('admin.exams.index')
            ->with('success', 'Exam created successfully.');
    }

    public function show(Exam $exam)
    {
        $exam->load(['classroom.teacher', 'attempts.student']);
        
        return view('admin.exams.show', compact('exam'));
    }

    public function edit(Exam $exam)
    {
        $classrooms = Classroom::with('teacher')->get();
        return view('admin.exams.edit', compact('exam', 'classrooms'));
    }

    public function update(UpdateExamRequest $request, Exam $exam)
    {
        $data = $request->validated();
        
        // Process questions to convert options from string to array
        if (isset($data['questions'])) {
            foreach ($data['questions'] as $key => $question) {
                if (isset($question['options']) && is_string($question['options'])) {
                    $data['questions'][$key]['options'] = array_filter(explode("\n", $question['options']));
                }
            }
        }
        
        $exam->update($data);
        
        return redirect()->route('admin.exams.index')
            ->with('success', 'Exam updated successfully.');
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();
        
        return redirect()->route('admin.exams.index')
            ->with('success', 'Exam deleted successfully.');
    }
}

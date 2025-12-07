<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClassRequest;
use App\Http\Requests\UpdateClassRequest;
use App\Models\Classroom;
use App\Models\User;
use App\Services\ClassroomService;

class ClassController extends Controller
{
    protected $classroomService;

    public function __construct(ClassroomService $classroomService)
    {
        $this->classroomService = $classroomService;
    }

    public function index()
    {
        $classrooms = Classroom::with(['teacher', 'students'])
            ->withCount(['students', 'assignments', 'exams'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('admin.classes.index', compact('classrooms'));
    }

    public function create()
    {
        $teachers = User::where('role', 'teacher')->get();
        return view('admin.classes.create', compact('teachers'));
    }

    public function store(StoreClassRequest $request)
    {
        $this->classroomService->createClassroom($request->validated());
        
        return redirect()->route('admin.classes.index')
            ->with('success', 'Classroom created successfully.');
    }

    public function show(Classroom $class)
    {
        $class->load(['teacher', 'students', 'assignments', 'exams']);
        $stats = $this->classroomService->getClassroomStats($class);
        
        return view('admin.classes.show', compact('class', 'stats'));
    }

    public function edit(Classroom $class)
    {
        $teachers = User::where('role', 'teacher')->get();
        return view('admin.classes.edit', compact('class', 'teachers'));
    }

    public function update(UpdateClassRequest $request, Classroom $class)
    {
        $this->classroomService->updateClassroom($class, $request->validated());
        
        return redirect()->route('admin.classes.index')
            ->with('success', 'Classroom updated successfully.');
    }

    public function destroy(Classroom $class)
    {
        $this->classroomService->deleteClassroom($class);
        
        return redirect()->route('admin.classes.index')
            ->with('success', 'Classroom deleted successfully.');
    }
}

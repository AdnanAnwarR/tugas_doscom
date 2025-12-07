<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClassRequest;
use App\Http\Requests\UpdateClassRequest;
use App\Models\Classroom;
use App\Services\ClassroomService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class ClassController extends Controller
{
    use AuthorizesRequests;
    
    protected $classroomService;

    public function __construct(ClassroomService $classroomService)
    {
        $this->classroomService = $classroomService;
    }

    public function index()
    {
        $classrooms = Classroom::where('teacher_id', Auth::id())
            ->withCount(['students', 'assignments', 'exams'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('teacher.classes.index', compact('classrooms'));
    }

    public function create()
    {
        return view('teacher.classes.create');
    }

    public function store(StoreClassRequest $request)
    {
        // Validate unique classroom name per teacher
        $exists = Classroom::where('teacher_id', Auth::id())
            ->where('name', $request->name)
            ->exists();
        
        if ($exists) {
            return back()->withErrors(['name' => 'You already have a classroom with this name.'])->withInput();
        }
        
        $data = $request->validated();
        $data['teacher_id'] = Auth::id();
        
        $this->classroomService->createClassroom($data);
        
        return redirect()->route('teacher.classes.index')
            ->with('success', 'Classroom created successfully.');
    }

    public function show(Classroom $class)
    {
        $this->authorize('view', $class);
        
        $class->load(['students', 'assignments', 'exams']);
        $stats = $this->classroomService->getClassroomStats($class);
        
        return view('teacher.classes.show', compact('class', 'stats'));
    }

    public function edit(Classroom $class)
    {
        $this->authorize('update', $class);
        
        return view('teacher.classes.edit', compact('class'));
    }

    public function update(UpdateClassRequest $request, Classroom $class)
    {
        $this->authorize('update', $class);
        
        // Validate unique classroom name per teacher (excluding current classroom)
        $exists = Classroom::where('teacher_id', Auth::id())
            ->where('name', $request->name)
            ->where('id', '!=', $class->id)
            ->exists();
        
        if ($exists) {
            return back()->withErrors(['name' => 'You already have a classroom with this name.'])->withInput();
        }
        
        $this->classroomService->updateClassroom($class, $request->validated());
        
        return redirect()->route('teacher.classes.index')
            ->with('success', 'Classroom updated successfully.');
    }

    public function destroy(Classroom $class)
    {
        $this->authorize('delete', $class);
        
        $this->classroomService->deleteClassroom($class);
        
        return redirect()->route('teacher.classes.index')
            ->with('success', 'Classroom deleted successfully.');
    }
}

@extends('layouts.teacher')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">My Classrooms</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="card-title">My Classrooms</h3>
                    <a href="{{ route('teacher.classes.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create Classroom
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Class Code</th>
                            <th>Students</th>
                            <th>Assignments</th>
                            <th>Exams</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($classrooms as $classroom)
                        <tr>
                            <td>{{ $classroom->name }}</td>
                            <td><span class="badge badge-info">{{ $classroom->class_code }}</span></td>
                            <td>{{ $classroom->students_count }}</td>
                            <td>{{ $classroom->assignments_count }}</td>
                            <td>{{ $classroom->exams_count }}</td>
                            <td>
                                <a href="{{ route('teacher.classes.show', $classroom) }}" class="btn btn-sm btn-success">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="{{ route('teacher.classes.edit', $classroom) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                @if($classroom->students_count == 0 && $classroom->assignments_count == 0 && $classroom->exams_count == 0)
                                <form action="{{ route('teacher.classes.destroy', $classroom) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this classroom?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                                @else
                                <button type="button" class="btn btn-sm btn-secondary" disabled title="Cannot delete classroom with students or content">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">You haven't created any classrooms yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $classrooms->links() }}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

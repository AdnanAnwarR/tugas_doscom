@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Assignment Management</h1>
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

        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Assignments List</h3>
                    <a href="{{ route('admin.assignments.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create Assignment
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Classroom</th>
                            <th>Teacher</th>
                            <th>Deadline</th>
                            <th>Submissions</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignments as $assignment)
                        <tr>
                            <td>{{ $assignment->id }}</td>
                            <td>{{ $assignment->title }}</td>
                            <td>{{ $assignment->classroom->name }}</td>
                            <td>{{ $assignment->classroom->teacher->name }}</td>
                            <td>
                                {{ $assignment->deadline->format('Y-m-d H:i') }}
                                @if($assignment->isOverdue())
                                <span class="badge badge-danger">Overdue</span>
                                @endif
                            </td>
                            <td>{{ $assignment->submissions_count }}</td>
                            <td>
                                <a href="{{ route('admin.assignments.show', $assignment) }}" class="btn btn-sm btn-success">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="{{ route('admin.assignments.edit', $assignment) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.assignments.destroy', $assignment) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this assignment?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">No assignments found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $assignments->links() }}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

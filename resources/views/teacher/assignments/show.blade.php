@extends('layouts.teacher')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Assignment Details</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('teacher.assignments.index') }}">Assignments</a></li>
                    <li class="breadcrumb-item active">Details</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Assignment Information</h3>
                    </div>
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-sm-4">Title:</dt>
                            <dd class="col-sm-8">{{ $assignment->title }}</dd>

                            <dt class="col-sm-4">Classroom:</dt>
                            <dd class="col-sm-8">{{ $assignment->classroom->name }}</dd>

                            <dt class="col-sm-4">Deadline:</dt>
                            <dd class="col-sm-8">{{ $assignment->deadline->format('d M Y H:i') }}</dd>

                            <dt class="col-sm-4">Status:</dt>
                            <dd class="col-sm-8">
                                @if($assignment->isOverdue())
                                    <span class="badge badge-danger">Overdue</span>
                                @else
                                    <span class="badge badge-success">Active</span>
                                @endif
                            </dd>

                            <dt class="col-sm-4">Attachment:</dt>
                            <dd class="col-sm-8">
                                @if($assignment->attachment_path)
                                    <i class="fas fa-file text-success"></i> Yes
                                @else
                                    <i class="fas fa-times text-danger"></i> No
                                @endif
                            </dd>
                        </dl>

                        <div class="mt-3">
                            <strong>Description:</strong>
                            <p class="mt-2">{{ $assignment->description }}</p>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('teacher.assignments.edit', $assignment) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('teacher.assignments.destroy', $assignment) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Submission Status</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Submitted At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($submissionStatus as $status)
                                    <tr>
                                        <td>{{ $status['student']->name }}</td>
                                        <td>{{ $status['student']->email }}</td>
                                        <td>
                                            @if($status['submitted'])
                                                @if($status['is_late'])
                                                    <span class="badge badge-warning">Late</span>
                                                @else
                                                    <span class="badge badge-success">On Time</span>
                                                @endif
                                            @else
                                                <span class="badge badge-secondary">Not Submitted</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($status['submitted'])
                                                {{ $status['submitted_at']->format('d M Y H:i') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No students enrolled in this classroom.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

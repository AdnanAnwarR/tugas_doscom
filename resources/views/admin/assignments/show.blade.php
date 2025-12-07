@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">{{ $assignment->title }}</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Assignment Details</h3>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">Classroom:</dt>
                    <dd class="col-sm-9">{{ $assignment->classroom->name }}</dd>

                    <dt class="col-sm-3">Teacher:</dt>
                    <dd class="col-sm-9">{{ $assignment->classroom->teacher->name }}</dd>

                    <dt class="col-sm-3">Description:</dt>
                    <dd class="col-sm-9">{{ $assignment->description }}</dd>

                    <dt class="col-sm-3">Deadline:</dt>
                    <dd class="col-sm-9">
                        {{ $assignment->deadline->format('Y-m-d H:i') }}
                        @if($assignment->isOverdue())
                        <span class="badge badge-danger">Overdue</span>
                        @endif
                    </dd>

                    @if($assignment->attachment_path)
                    <dt class="col-sm-3">Attachment:</dt>
                    <dd class="col-sm-9">
                        <a href="{{ Storage::url($assignment->attachment_path) }}" target="_blank" class="btn btn-sm btn-info">
                            <i class="fas fa-download"></i> Download Attachment
                        </a>
                    </dd>
                    @endif

                    <dt class="col-sm-3">Created:</dt>
                    <dd class="col-sm-9">{{ $assignment->created_at->format('Y-m-d H:i') }}</dd>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Submissions ({{ $assignment->submissions->count() }})</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Submitted At</th>
                            <th>Status</th>
                            <th>File</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignment->submissions as $submission)
                        <tr>
                            <td>{{ $submission->student->name }}</td>
                            <td>{{ $submission->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                @if($submission->is_late)
                                <span class="badge badge-warning">Late</span>
                                @else
                                <span class="badge badge-success">On Time</span>
                                @endif
                            </td>
                            <td>
                                @if($submission->file_path)
                                <a href="{{ Storage::url($submission->file_path) }}" target="_blank" class="btn btn-sm btn-info">
                                    <i class="fas fa-download"></i> Download
                                </a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">No submissions yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mb-3">
            <a href="{{ route('admin.assignments.edit', $assignment) }}" class="btn btn-info">
                <i class="fas fa-edit"></i> Edit Assignment
            </a>
            <a href="{{ route('admin.assignments.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>
</section>
@endsection

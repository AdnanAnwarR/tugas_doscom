@extends('layouts.teacher')

@section('title', 'Teacher Dashboard')

@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="row">
    <!-- Total Classrooms -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $stats['total_classrooms'] }}</h3>
                <p>My Classes</p>
            </div>
            <div class="icon">
                <i class="fas fa-school"></i>
            </div>
            <a href="{{ route('teacher.classes.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Students -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $stats['total_students'] }}</h3>
                <p>Total Students</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <a href="{{ route('teacher.classes.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Assignments -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $stats['total_assignments'] }}</h3>
                <p>Assignments</p>
            </div>
            <div class="icon">
                <i class="fas fa-tasks"></i>
            </div>
            <a href="{{ route('teacher.assignments.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Exams -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $stats['total_exams'] }}</h3>
                <p>Exams</p>
            </div>
            <div class="icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <a href="{{ route('teacher.exams.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Submission Rate -->
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Submission Rate</h5>
                        <small class="text-muted">Overall assignment submission rate</small>
                    </div>
                    <div>
                        <h2 class="mb-0">{{ $stats['submission_rate'] }}%</h2>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 20px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $stats['submission_rate'] }}%;" aria-valuenow="{{ $stats['submission_rate'] }}" aria-valuemin="0" aria-valuemax="100">
                        {{ $stats['submission_rate'] }}%
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Upcoming Deadlines -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Upcoming Assignment Deadlines</h3>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($upcoming_deadlines as $assignment)
                    <li class="list-group-item">
                        <strong>{{ $assignment->title }}</strong>
                        <span class="badge badge-warning float-right">
                            {{ $assignment->deadline->diffForHumans() }}
                        </span>
                        <br>
                        <small class="text-muted">{{ $assignment->classroom->name }}</small>
                        <br>
                        <small class="text-muted">Due: {{ $assignment->deadline->format('M d, Y H:i') }}</small>
                    </li>
                    @empty
                    <li class="list-group-item text-muted">No upcoming deadlines</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <!-- Recent Submissions -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Submissions</h3>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($recent_submissions as $submission)
                    <li class="list-group-item">
                        <strong>{{ $submission->student->name }}</strong>
                        <span class="badge badge-{{ $submission->is_late ? 'warning' : 'success' }} float-right">
                            {{ $submission->is_late ? 'Late' : 'On Time' }}
                        </span>
                        <br>
                        <small class="text-muted">{{ $submission->assignment->title }}</small>
                        <br>
                        <small class="text-muted">{{ $submission->submitted_at->diffForHumans() }}</small>
                    </li>
                    @empty
                    <li class="list-group-item text-muted">No submissions yet</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Classes</h3>
                <div class="card-tools">
                    <a href="{{ route('teacher.classes.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Create New Class
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($recent_classrooms->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Class Name</th>
                                    <th>Class Code</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent_classrooms as $classroom)
                                <tr>
                                    <td>{{ $classroom->name }}</td>
                                    <td><code>{{ $classroom->class_code }}</code></td>
                                    <td>{{ $classroom->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('teacher.classes.show', $classroom) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No classes yet. Create your first class to get started!</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

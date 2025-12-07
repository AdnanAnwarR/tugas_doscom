@extends('layouts.student')

@section('title', 'Student Dashboard')

@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="row">
    <!-- Total Classes -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $stats['total_classrooms'] }}</h3>
                <p>Enrolled Classes</p>
            </div>
            <div class="icon">
                <i class="fas fa-school"></i>
            </div>
            <a href="{{ route('student.classes.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Assignments -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $stats['total_assignments'] }}</h3>
                <p>Total Assignments</p>
            </div>
            <div class="icon">
                <i class="fas fa-tasks"></i>
            </div>
            <a href="{{ route('student.assignments.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Completed Assignments -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $stats['completed_assignments'] }}</h3>
                <p>Completed</p>
            </div>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <a href="{{ route('student.assignments.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Exams -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $stats['total_exams'] }}</h3>
                <p>Total Exams</p>
            </div>
            <div class="icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <a href="{{ route('student.exams.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Completed Exams -->
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Exam Completion</h5>
                        <small class="text-muted">{{ $stats['completed_exams'] }} out of {{ $stats['total_exams'] }} exams completed</small>
                    </div>
                    <div>
                        <h2 class="mb-0">{{ $stats['total_exams'] > 0 ? round(($stats['completed_exams'] / $stats['total_exams']) * 100, 2) : 0 }}%</h2>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 20px;">
                    <div class="progress-bar bg-info" role="progressbar" style="width: {{ $stats['total_exams'] > 0 ? round(($stats['completed_exams'] / $stats['total_exams']) * 100, 2) : 0 }}%;" aria-valuenow="{{ $stats['total_exams'] > 0 ? round(($stats['completed_exams'] / $stats['total_exams']) * 100, 2) : 0 }}" aria-valuemin="0" aria-valuemax="100">
                        {{ $stats['total_exams'] > 0 ? round(($stats['completed_exams'] / $stats['total_exams']) * 100, 2) : 0 }}%
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Pending Assignments -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Pending Assignments</h3>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($pending_assignments as $assignment)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $assignment->title }}</strong>
                                <br>
                                <small class="text-muted">{{ $assignment->classroom->name }}</small>
                                <br>
                                <small class="text-muted">Due: {{ $assignment->deadline->format('M d, Y H:i') }}</small>
                            </div>
                            <span class="badge badge-{{ $assignment->deadline->isPast() ? 'danger' : 'warning' }}">
                                {{ $assignment->deadline->diffForHumans() }}
                            </span>
                        </div>
                    </li>
                    @empty
                    <li class="list-group-item text-muted">No pending assignments. Great job!</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <!-- Upcoming Exams -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Upcoming Exams</h3>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($upcoming_exams as $exam)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $exam->title }}</strong>
                                <br>
                                <small class="text-muted">{{ $exam->classroom->name }}</small>
                                <br>
                                <small class="text-muted">Duration: {{ $exam->duration_minutes }} minutes</small>
                                <br>
                                <small class="text-muted">Due: {{ $exam->deadline->format('M d, Y H:i') }}</small>
                            </div>
                            <span class="badge badge-info">
                                {{ $exam->deadline->diffForHumans() }}
                            </span>
                        </div>
                    </li>
                    @empty
                    <li class="list-group-item text-muted">No upcoming exams</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Grades -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Exam Grades</h3>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($recent_grades as $attempt)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $attempt->exam->title }}</strong>
                                <br>
                                <small class="text-muted">{{ $attempt->exam->classroom->name }}</small>
                                <br>
                                <small class="text-muted">{{ $attempt->updated_at->format('M d, Y') }}</small>
                            </div>
                            <span class="badge badge-{{ $attempt->score >= 75 ? 'success' : ($attempt->score >= 60 ? 'warning' : 'danger') }} badge-lg">
                                {{ number_format($attempt->score, 1) }}
                            </span>
                        </div>
                    </li>
                    @empty
                    <li class="list-group-item text-muted">No exam grades yet</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <!-- My Classes -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">My Classes</h3>
                <div class="card-tools">
                    <a href="{{ route('student.classes.join') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Join Class
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($enrolled_classrooms as $classroom)
                    <li class="list-group-item">
                        <strong>{{ $classroom->name }}</strong>
                        <a href="{{ route('student.classes.show', $classroom) }}" class="btn btn-sm btn-info float-right">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <br>
                        <small class="text-muted">Teacher: {{ $classroom->teacher->name }}</small>
                    </li>
                    @empty
                    <li class="list-group-item text-muted">You are not enrolled in any classes yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

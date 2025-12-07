@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="row">
    <!-- Total Users -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $stats['total_users'] }}</h3>
                <p>Total Users</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <a href="{{ route('admin.users.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Teachers -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $stats['total_teachers'] }}</h3>
                <p>Teachers</p>
            </div>
            <div class="icon">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <a href="{{ route('admin.users.index') }}?role=teacher" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Students -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $stats['total_students'] }}</h3>
                <p>Students</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <a href="{{ route('admin.users.index') }}?role=student" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Classrooms -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $stats['total_classrooms'] }}</h3>
                <p>Classrooms</p>
            </div>
            <div class="icon">
                <i class="fas fa-school"></i>
            </div>
            <a href="{{ route('admin.classes.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Total Assignments -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $stats['total_assignments'] }}</h3>
                <p>Assignments</p>
            </div>
            <div class="icon">
                <i class="fas fa-tasks"></i>
            </div>
            <a href="{{ route('admin.assignments.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Exams -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3>{{ $stats['total_exams'] }}</h3>
                <p>Exams</p>
            </div>
            <div class="icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <a href="{{ route('admin.exams.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Submissions -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-teal">
            <div class="inner">
                <h3>{{ $stats['total_submissions'] }}</h3>
                <p>Submissions</p>
            </div>
            <div class="icon">
                <i class="fas fa-file-upload"></i>
            </div>
            <a href="#" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Exam Attempts -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-purple">
            <div class="inner">
                <h3>{{ $stats['total_exam_attempts'] }}</h3>
                <p>Exam Attempts</p>
            </div>
            <div class="icon">
                <i class="fas fa-clipboard-check"></i>
            </div>
            <a href="#" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Users -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Users</h3>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($recent_users as $user)
                    <li class="list-group-item">
                        <strong>{{ $user->name }}</strong>
                        <span class="badge badge-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'teacher' ? 'success' : 'info') }} float-right">
                            {{ ucfirst($user->role) }}
                        </span>
                        <br>
                        <small class="text-muted">{{ $user->email }}</small>
                    </li>
                    @empty
                    <li class="list-group-item text-muted">No users yet</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <!-- Recent Classrooms -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Classrooms</h3>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($recent_classrooms as $classroom)
                    <li class="list-group-item">
                        <strong>{{ $classroom->name }}</strong>
                        <br>
                        <small class="text-muted">Teacher: {{ $classroom->teacher->name }}</small>
                        <br>
                        <small class="text-muted">Code: <code>{{ $classroom->class_code }}</code></small>
                    </li>
                    @empty
                    <li class="list-group-item text-muted">No classrooms yet</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <!-- Recent Submissions -->
    <div class="col-md-4">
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
@endsection

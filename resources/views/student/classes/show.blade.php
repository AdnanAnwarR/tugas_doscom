@extends('layouts.student')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">{{ $classroom->name }}</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('student.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('student.classes.index') }}">My Classes</a></li>
                    <li class="breadcrumb-item active">{{ $classroom->name }}</li>
                </ol>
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

        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Class Information</h3>
                    </div>
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-sm-5">Teacher:</dt>
                            <dd class="col-sm-7">{{ $classroom->teacher->name }}</dd>

                            <dt class="col-sm-5">Class Code:</dt>
                            <dd class="col-sm-7"><code>{{ $classroom->class_code }}</code></dd>

                            <dt class="col-sm-5">Students:</dt>
                            <dd class="col-sm-7">{{ $classroom->students->count() }}</dd>
                        </dl>

                        <div class="mt-3">
                            <strong>Description:</strong>
                            <p class="mt-2">{{ $classroom->description }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#assignments" role="tab">
                                    <i class="fas fa-tasks"></i> Assignments ({{ $classroom->assignments->count() }})
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#exams" role="tab">
                                    <i class="fas fa-file-alt"></i> Exams ({{ $classroom->exams->count() }})
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content">
                            <!-- Assignments Tab -->
                            <div class="tab-pane fade show active" id="assignments" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Title</th>
                                                <th>Deadline</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($classroom->assignments as $assignment)
                                                <tr>
                                                    <td>{{ $assignment->title }}</td>
                                                    <td>{{ $assignment->deadline->format('d M Y H:i') }}</td>
                                                    <td>
                                                        @php
                                                            $submission = $assignment->submissions()->where('student_id', auth()->id())->first();
                                                        @endphp
                                                        @if($submission)
                                                            @if($submission->is_late)
                                                                <span class="badge badge-warning">Submitted Late</span>
                                                            @else
                                                                <span class="badge badge-success">Submitted</span>
                                                            @endif
                                                        @elseif($assignment->isOverdue())
                                                            <span class="badge badge-danger">Overdue</span>
                                                        @else
                                                            <span class="badge badge-secondary">Not Submitted</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('student.submissions.show', $assignment) }}" class="btn btn-sm btn-info">
                                                            <i class="fas fa-eye"></i> View
                                                        </a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center">No assignments yet.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Exams Tab -->
                            <div class="tab-pane fade" id="exams" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Title</th>
                                                <th>Duration</th>
                                                <th>Deadline</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($classroom->exams as $exam)
                                                <tr>
                                                    <td>{{ $exam->title }}</td>
                                                    <td>{{ $exam->duration_minutes }} min</td>
                                                    <td>{{ $exam->deadline->format('d M Y H:i') }}</td>
                                                    <td>
                                                        @php
                                                            $attempt = $exam->attempts()->where('student_id', auth()->id())->first();
                                                        @endphp
                                                        @if($attempt)
                                                            <span class="badge badge-success">Completed</span>
                                                        @else
                                                            <span class="badge badge-secondary">Not Attempted</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($attempt)
                                                            <a href="{{ route('student.exams.result', $exam) }}" class="btn btn-sm btn-info">
                                                                <i class="fas fa-eye"></i> View Result
                                                            </a>
                                                        @else
                                                            <a href="{{ route('student.exams.start', $exam) }}" class="btn btn-sm btn-primary">
                                                                <i class="fas fa-play"></i> Start Exam
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center">No exams yet.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

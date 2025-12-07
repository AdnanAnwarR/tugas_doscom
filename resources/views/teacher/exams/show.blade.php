@extends('layouts.teacher')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Exam Details</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('teacher.exams.index') }}">Exams</a></li>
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
                        <h3 class="card-title">Exam Information</h3>
                    </div>
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-sm-5">Title:</dt>
                            <dd class="col-sm-7">{{ $exam->title }}</dd>

                            <dt class="col-sm-5">Classroom:</dt>
                            <dd class="col-sm-7">{{ $exam->classroom->name }}</dd>

                            <dt class="col-sm-5">Duration:</dt>
                            <dd class="col-sm-7">{{ $exam->duration_minutes }} minutes</dd>

                            <dt class="col-sm-5">Deadline:</dt>
                            <dd class="col-sm-7">{{ $exam->deadline->format('d M Y H:i') }}</dd>

                            <dt class="col-sm-5">Questions:</dt>
                            <dd class="col-sm-7">{{ count($exam->questions) }}</dd>

                            <dt class="col-sm-5">Attempts:</dt>
                            <dd class="col-sm-7">{{ $exam->attempts->count() }}</dd>
                        </dl>

                        <div class="mt-3">
                            <strong>Description:</strong>
                            <p class="mt-2">{{ $exam->description }}</p>
                        </div>
                    </div>
                    <div class="card-footer">
                        @if(!$exam->hasAttempts())
                            <a href="{{ route('teacher.exams.edit', $exam) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        @else
                            <button class="btn btn-secondary btn-sm" disabled title="Cannot edit exam with attempts">
                                <i class="fas fa-edit"></i> Edit (Locked)
                            </button>
                        @endif
                        <form action="{{ route('teacher.exams.destroy', $exam) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Questions</h3>
                    </div>
                    <div class="card-body">
                        @foreach($exam->questions as $index => $question)
                            <div class="mb-3">
                                <strong>{{ $index + 1 }}. {{ $question['question'] }}</strong>
                                <br>
                                <small class="text-muted">Type: {{ ucfirst(str_replace('_', ' ', $question['type'])) }}</small>
                                @if($question['type'] === 'multiple_choice' && isset($question['options']))
                                    <ul class="mt-1">
                                        @foreach($question['options'] as $option)
                                            <li>{{ $option }}</li>
                                        @endforeach
                                    </ul>
                                    @if(isset($question['correct_answer']))
                                        <small class="text-success">Correct: {{ $question['correct_answer'] }}</small>
                                    @endif
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Exam Results</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Score</th>
                                    <th>Submitted At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($examResults as $result)
                                    <tr>
                                        <td>{{ $result['student']->name }}</td>
                                        <td>{{ $result['student']->email }}</td>
                                        <td>
                                            @if($result['attempted'])
                                                <span class="badge badge-success">Completed</span>
                                            @else
                                                <span class="badge badge-secondary">Not Attempted</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($result['attempted'])
                                                {{ number_format($result['score'], 2) }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if($result['attempted'])
                                                {{ $result['submitted_at']->format('d M Y H:i') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No students enrolled in this classroom.</td>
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

@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">{{ $exam->title }}</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Exam Details</h3>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">Classroom:</dt>
                    <dd class="col-sm-9">{{ $exam->classroom->name }}</dd>

                    <dt class="col-sm-3">Teacher:</dt>
                    <dd class="col-sm-9">{{ $exam->classroom->teacher->name }}</dd>

                    <dt class="col-sm-3">Description:</dt>
                    <dd class="col-sm-9">{{ $exam->description }}</dd>

                    <dt class="col-sm-3">Duration:</dt>
                    <dd class="col-sm-9">{{ $exam->duration_minutes }} minutes</dd>

                    <dt class="col-sm-3">Deadline:</dt>
                    <dd class="col-sm-9">{{ $exam->deadline->format('Y-m-d H:i') }}</dd>

                    <dt class="col-sm-3">Questions:</dt>
                    <dd class="col-sm-9">{{ count($exam->questions) }}</dd>

                    <dt class="col-sm-3">Created:</dt>
                    <dd class="col-sm-9">{{ $exam->created_at->format('Y-m-d H:i') }}</dd>
                </dl>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Questions</h3>
            </div>
            <div class="card-body">
                @foreach($exam->questions as $index => $question)
                <div class="mb-3">
                    <h5>{{ $index + 1 }}. {{ $question['question'] }}</h5>
                    <p><strong>Type:</strong> {{ ucfirst(str_replace('_', ' ', $question['type'])) }}</p>
                    @if($question['type'] === 'multiple_choice' && isset($question['options']))
                    <p><strong>Options:</strong></p>
                    <ul>
                        @foreach($question['options'] as $option)
                        <li>{{ $option }}</li>
                        @endforeach
                    </ul>
                    <p><strong>Correct Answer:</strong> {{ $question['correct_answer'] ?? 'N/A' }}</p>
                    @endif
                </div>
                <hr>
                @endforeach
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Attempts ({{ $exam->attempts->count() }})</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Score</th>
                            <th>Submitted At</th>
                            <th>Auto-Submitted</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($exam->attempts as $attempt)
                        <tr>
                            <td>{{ $attempt->student->name }}</td>
                            <td>{{ $attempt->score ?? 'Not graded' }}</td>
                            <td>{{ $attempt->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                @if($attempt->is_auto_submitted)
                                <span class="badge badge-warning">Yes</span>
                                @else
                                <span class="badge badge-success">No</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">No attempts yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mb-3">
            <a href="{{ route('admin.exams.edit', $exam) }}" class="btn btn-info">
                <i class="fas fa-edit"></i> Edit Exam
            </a>
            <a href="{{ route('admin.exams.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>
</section>
@endsection

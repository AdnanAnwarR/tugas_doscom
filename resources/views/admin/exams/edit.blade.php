@extends('layouts.admin')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Edit Exam</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Exam Information</h3>
            </div>
            <form action="{{ route('admin.exams.update', $exam) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $exam->title) }}" required>
                        @error('title')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4" required>{{ old('description', $exam->description) }}</textarea>
                        @error('description')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="classroom_id">Classroom</label>
                        <select class="form-control @error('classroom_id') is-invalid @enderror" 
                                id="classroom_id" name="classroom_id" required>
                            <option value="">Select Classroom</option>
                            @foreach($classrooms as $classroom)
                            <option value="{{ $classroom->id }}" {{ old('classroom_id', $exam->classroom_id) == $classroom->id ? 'selected' : '' }}>
                                {{ $classroom->name }} ({{ $classroom->teacher->name }})
                            </option>
                            @endforeach
                        </select>
                        @error('classroom_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="duration_minutes">Duration (minutes)</label>
                                <input type="number" class="form-control @error('duration_minutes') is-invalid @enderror" 
                                       id="duration_minutes" name="duration_minutes" value="{{ old('duration_minutes', $exam->duration_minutes) }}" min="1" required>
                                @error('duration_minutes')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="deadline">Deadline</label>
                                <input type="datetime-local" class="form-control @error('deadline') is-invalid @enderror" 
                                       id="deadline" name="deadline" value="{{ old('deadline', $exam->deadline->format('Y-m-d\TH:i')) }}" required>
                                @error('deadline')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Questions</label>
                        <div id="questions-container">
                            @foreach(old('questions', $exam->questions) as $index => $question)
                            <div class="card mb-2 question-item">
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Question Text</label>
                                        <input type="text" class="form-control" name="questions[{{ $index }}][question]" value="{{ $question['question'] }}" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Type</label>
                                        <select class="form-control question-type" name="questions[{{ $index }}][type]" required>
                                            <option value="multiple_choice" {{ $question['type'] === 'multiple_choice' ? 'selected' : '' }}>Multiple Choice</option>
                                            <option value="essay" {{ $question['type'] === 'essay' ? 'selected' : '' }}>Essay</option>
                                        </select>
                                    </div>
                                    <div class="options-container" style="{{ $question['type'] === 'essay' ? 'display:none' : '' }}">
                                        <label>Options (one per line)</label>
                                        <textarea class="form-control" name="questions[{{ $index }}][options]" rows="3">{{ isset($question['options']) ? implode("\n", $question['options']) : '' }}</textarea>
                                        <div class="form-group mt-2">
                                            <label>Correct Answer</label>
                                            <input type="text" class="form-control" name="questions[{{ $index }}][correct_answer]" value="{{ $question['correct_answer'] ?? '' }}">
                                        </div>
                                    </div>
                                    @if($index > 0)
                                    <button type="button" class="btn btn-sm btn-danger remove-question">Remove</button>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-secondary" id="add-question">
                            <i class="fas fa-plus"></i> Add Question
                        </button>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Update Exam</button>
                    <a href="{{ route('admin.exams.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
let questionIndex = {{ count($exam->questions) }};

document.getElementById('add-question').addEventListener('click', function() {
    const container = document.getElementById('questions-container');
    const questionHtml = `
        <div class="card mb-2 question-item">
            <div class="card-body">
                <div class="form-group">
                    <label>Question Text</label>
                    <input type="text" class="form-control" name="questions[${questionIndex}][question]" required>
                </div>
                <div class="form-group">
                    <label>Type</label>
                    <select class="form-control question-type" name="questions[${questionIndex}][type]" required>
                        <option value="multiple_choice">Multiple Choice</option>
                        <option value="essay">Essay</option>
                    </select>
                </div>
                <div class="options-container">
                    <label>Options (one per line)</label>
                    <textarea class="form-control" name="questions[${questionIndex}][options]" rows="3"></textarea>
                    <div class="form-group mt-2">
                        <label>Correct Answer</label>
                        <input type="text" class="form-control" name="questions[${questionIndex}][correct_answer]">
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-danger remove-question">Remove</button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', questionHtml);
    questionIndex++;
});

document.getElementById('questions-container').addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-question')) {
        e.target.closest('.question-item').remove();
    }
});

document.getElementById('questions-container').addEventListener('change', function(e) {
    if (e.target.classList.contains('question-type')) {
        const optionsContainer = e.target.closest('.card-body').querySelector('.options-container');
        if (e.target.value === 'essay') {
            optionsContainer.style.display = 'none';
        } else {
            optionsContainer.style.display = 'block';
        }
    }
});
</script>
@endsection

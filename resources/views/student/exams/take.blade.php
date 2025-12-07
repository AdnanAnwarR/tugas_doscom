@extends('layouts.student')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">{{ $exam->title }}</h1>
            </div>
            <div class="col-sm-6">
                <div class="float-right">
                    <h3 id="timer" class="text-danger">
                        <i class="fas fa-clock"></i> <span id="time-remaining"></span>
                    </h3>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="alert alert-info">
            <h5><i class="icon fas fa-info"></i> Exam Instructions</h5>
            <p class="mb-0">
                Duration: {{ $exam->duration_minutes }} minutes | 
                Questions: {{ count($exam->questions) }} | 
                The exam will auto-submit when time expires.
            </p>
        </div>

        <form id="exam-form" action="{{ route('student.exams.submit', $exam) }}" method="POST">
            @csrf
            
            @foreach($exam->questions as $index => $question)
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Question {{ $index + 1 }} of {{ count($exam->questions) }}</h3>
                    </div>
                    <div class="card-body">
                        <p><strong>{{ $question['question'] }}</strong></p>

                        @if($question['type'] === 'multiple_choice')
                            @if(isset($question['options']))
                                <div class="form-group">
                                    @foreach($question['options'] as $optionIndex => $option)
                                        <div class="form-check">
                                            <input class="form-check-input" 
                                                   type="radio" 
                                                   name="answers[{{ $index }}]" 
                                                   id="q{{ $index }}_opt{{ $optionIndex }}" 
                                                   value="{{ $option }}"
                                                   required>
                                            <label class="form-check-label" for="q{{ $index }}_opt{{ $optionIndex }}">
                                                {{ $option }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @elseif($question['type'] === 'essay')
                            <div class="form-group">
                                <textarea class="form-control" 
                                          name="answers[{{ $index }}]" 
                                          rows="5" 
                                          placeholder="Type your answer here..."
                                          required></textarea>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach

            <div class="card">
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary btn-lg" id="submit-btn">
                        <i class="fas fa-check"></i> Submit Exam
                    </button>
                    <button type="button" class="btn btn-secondary btn-lg" onclick="return confirm('Are you sure you want to leave? Your progress will be lost.')">
                        Cancel
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Exam timer
    const durationMinutes = {{ $exam->duration_minutes }};
    const startedAt = new Date('{{ $attempt->started_at->toIso8601String() }}');
    const endTime = new Date(startedAt.getTime() + (durationMinutes * 60 * 1000));
    
    let warningShown = false;

    function updateTimer() {
        const now = new Date();
        const remaining = endTime - now;

        if (remaining <= 0) {
            // Time's up - auto submit
            document.getElementById('time-remaining').textContent = '00:00';
            document.getElementById('timer').classList.add('text-danger');
            alert('Time is up! The exam will be submitted automatically.');
            document.getElementById('exam-form').submit();
            return;
        }

        const minutes = Math.floor(remaining / 60000);
        const seconds = Math.floor((remaining % 60000) / 1000);
        
        document.getElementById('time-remaining').textContent = 
            String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');

        // Warning when 5 minutes left
        if (minutes < 5 && !warningShown) {
            warningShown = true;
            alert('Warning: Only 5 minutes remaining!');
            document.getElementById('timer').classList.remove('text-danger');
            document.getElementById('timer').classList.add('text-warning');
        }

        // Red when 1 minute left
        if (minutes < 1) {
            document.getElementById('timer').classList.remove('text-warning');
            document.getElementById('timer').classList.add('text-danger');
        }
    }

    // Update timer every second
    updateTimer();
    setInterval(updateTimer, 1000);

    // Prevent accidental page leave
    window.addEventListener('beforeunload', function (e) {
        e.preventDefault();
        e.returnValue = '';
    });

    // Remove warning when form is submitted
    document.getElementById('exam-form').addEventListener('submit', function() {
        window.removeEventListener('beforeunload', function() {});
    });
</script>
@endpush

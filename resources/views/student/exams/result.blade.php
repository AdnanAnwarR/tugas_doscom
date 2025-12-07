@extends('layouts.student')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Hasil Ujian</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('student.dashboard') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('student.classes.show', $exam->classroom) }}">{{ $exam->classroom->name }}</a></li>
                    <li class="breadcrumb-item active">Hasil</li>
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
                        <h3 class="card-title">Informasi Ujian</h3>
                    </div>
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-sm-5">Judul:</dt>
                            <dd class="col-sm-7">{{ $exam->title }}</dd>

                            <dt class="col-sm-5">Kelas:</dt>
                            <dd class="col-sm-7">{{ $exam->classroom->name }}</dd>

                            <dt class="col-sm-5">Durasi:</dt>
                            <dd class="col-sm-7">{{ $exam->duration_minutes }} menit</dd>

                            <dt class="col-sm-5">Jumlah Soal:</dt>
                            <dd class="col-sm-7">{{ count($exam->questions) }}</dd>
                        </dl>

                        <div class="mt-3">
                            <strong>Deskripsi:</strong>
                            <p class="mt-2">{{ $exam->description }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h3 class="card-title">Nilai Anda</h3>
                    </div>
                    <div class="card-body text-center">
                        <h1 class="display-1 text-primary">{{ number_format($attempt->score, 1) }}</h1>
                        <p class="lead">
                            @if($attempt->score >= 80)
                                <span class="badge badge-success badge-lg">Sangat Baik!</span>
                            @elseif($attempt->score >= 60)
                                <span class="badge badge-info badge-lg">Baik!</span>
                            @elseif($attempt->score >= 40)
                                <span class="badge badge-warning badge-lg">Cukup</span>
                            @else
                                <span class="badge badge-danger badge-lg">Perlu Ditingkatkan</span>
                            @endif
                        </p>
                        <p class="text-muted">
                            Dikumpulkan pada: {{ $attempt->submitted_at ? $attempt->submitted_at->format('d M Y H:i') : $attempt->created_at->format('d M Y H:i') }}
                        </p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Jawaban Anda</h3>
                    </div>
                    <div class="card-body">
                        @foreach($exam->questions as $index => $question)
                            <div class="mb-4">
                                <h5>Soal {{ $index + 1 }}: {{ $question['question'] }}</h5>
                                
                                @php
                                    // Get user answer safely
                                    $userAnswer = 'Tidak dijawab';
                                    if (is_array($attempt->answers) && isset($attempt->answers[$index])) {
                                        $answer = $attempt->answers[$index];
                                        // Convert array to string if needed
                                        $userAnswer = is_array($answer) ? json_encode($answer) : (string)$answer;
                                    }
                                @endphp
                                
                                @if($question['type'] === 'multiple_choice')
                                    <p class="mb-1"><strong>Jawaban Anda:</strong> {{ $userAnswer }}</p>
                                    
                                    @if(isset($question['correct_answer']))
                                        <p class="mb-1">
                                            <strong>Jawaban Benar:</strong> {{ $question['correct_answer'] }}
                                            @if($userAnswer !== 'Tidak dijawab' && $userAnswer === $question['correct_answer'])
                                                <span class="badge badge-success ml-2">Benar</span>
                                            @else
                                                <span class="badge badge-danger ml-2">Salah</span>
                                            @endif
                                        </p>
                                    @endif
                                @elseif($question['type'] === 'essay')
                                    <p class="mb-1"><strong>Jawaban Anda:</strong></p>
                                    <div class="alert alert-secondary">
                                        {{ $userAnswer }}
                                    </div>
                                    <p class="text-muted"><em>Soal essay tidak dinilai otomatis.</em></p>
                                @endif
                                
                                @if($index < count($exam->questions) - 1)
                                    <hr>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('student.classes.show', $exam->classroom) }}" class="btn btn-primary">
                            <i class="fas fa-arrow-left"></i> Kembali ke Kelas
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

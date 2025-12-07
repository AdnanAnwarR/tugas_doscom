@extends('layouts.student')

@section('title', 'Nilai Saya')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Nilai Saya</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <!-- Exam Grades -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Nilai Ujian</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Judul Ujian</th>
                            <th>Kelas</th>
                            <th>Tanggal Dikerjakan</th>
                            <th>Nilai</th>
                            <th>Grade</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($examGrades as $attempt)
                        <tr>
                            <td><strong>{{ $attempt->exam->title }}</strong></td>
                            <td>{{ $attempt->exam->classroom->name }}</td>
                            <td>
                                @if($attempt->submitted_at)
                                    {{ $attempt->submitted_at->format('d M Y H:i') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($attempt->score !== null)
                                    <span class="badge badge-{{ $attempt->score >= 75 ? 'success' : ($attempt->score >= 60 ? 'warning' : 'danger') }} badge-lg">
                                        {{ number_format($attempt->score, 1) }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($attempt->score !== null)
                                    @if($attempt->score >= 90)
                                        <span class="badge badge-success">A</span>
                                    @elseif($attempt->score >= 80)
                                        <span class="badge badge-success">B</span>
                                    @elseif($attempt->score >= 70)
                                        <span class="badge badge-info">C</span>
                                    @elseif($attempt->score >= 60)
                                        <span class="badge badge-warning">D</span>
                                    @else
                                        <span class="badge badge-danger">F</span>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($attempt->submitted_at)
                                    <a href="{{ route('student.exams.result', $attempt->exam) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> Lihat Detail
                                    </a>
                                @else
                                    <span class="badge badge-secondary">Belum Selesai</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada nilai ujian</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($examGrades->hasPages())
            <div class="card-footer">
                {{ $examGrades->links('pagination::bootstrap-4') }}
            </div>
            @endif
        </div>

        <!-- Assignment Submissions -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Pengumpulan Tugas</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Judul Tugas</th>
                            <th>Kelas</th>
                            <th>Tanggal Dikumpulkan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignmentSubmissions as $submission)
                        <tr>
                            <td><strong>{{ $submission->assignment->title }}</strong></td>
                            <td>{{ $submission->assignment->classroom->name }}</td>
                            <td>
                                @if($submission->submitted_at)
                                    {{ $submission->submitted_at->format('d M Y H:i') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($submission->submitted_at)
                                    @if($submission->is_late)
                                        <span class="badge badge-warning">Terlambat</span>
                                    @else
                                        <span class="badge badge-success">Tepat Waktu</span>
                                    @endif
                                @else
                                    <span class="badge badge-secondary">Belum Dikumpulkan</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('student.submissions.show', $submission->assignment) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada pengumpulan tugas</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($assignmentSubmissions->hasPages())
            <div class="card-footer">
                {{ $assignmentSubmissions->links('pagination::bootstrap-4') }}
            </div>
            @endif
        </div>

        <!-- Grade Summary -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Ringkasan Nilai Ujian</h3>
                    </div>
                    <div class="card-body">
                        @if($examGrades->total() > 0)
                            @php
                                $avgScore = $examGrades->avg('score');
                                $highestScore = $examGrades->max('score');
                                $lowestScore = $examGrades->min('score');
                            @endphp
                            <div class="row">
                                <div class="col-md-4 text-center">
                                    <h4>{{ number_format($avgScore, 1) }}</h4>
                                    <p class="text-muted">Rata-rata</p>
                                </div>
                                <div class="col-md-4 text-center">
                                    <h4 class="text-success">{{ number_format($highestScore, 1) }}</h4>
                                    <p class="text-muted">Tertinggi</p>
                                </div>
                                <div class="col-md-4 text-center">
                                    <h4 class="text-danger">{{ number_format($lowestScore, 1) }}</h4>
                                    <p class="text-muted">Terendah</p>
                                </div>
                            </div>
                        @else
                            <p class="text-muted text-center">Tidak ada nilai ujian untuk ditampilkan</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Ringkasan Tugas</h3>
                    </div>
                    <div class="card-body">
                        @if($assignmentSubmissions->total() > 0)
                            @php
                                $totalSubmissions = $assignmentSubmissions->total();
                                $lateSubmissions = $assignmentSubmissions->where('is_late', true)->count();
                                $onTimeSubmissions = $totalSubmissions - $lateSubmissions;
                                $onTimePercentage = ($onTimeSubmissions / $totalSubmissions) * 100;
                            @endphp
                            <div class="row">
                                <div class="col-md-4 text-center">
                                    <h4>{{ $totalSubmissions }}</h4>
                                    <p class="text-muted">Total</p>
                                </div>
                                <div class="col-md-4 text-center">
                                    <h4 class="text-success">{{ $onTimeSubmissions }}</h4>
                                    <p class="text-muted">Tepat Waktu</p>
                                </div>
                                <div class="col-md-4 text-center">
                                    <h4 class="text-warning">{{ $lateSubmissions }}</h4>
                                    <p class="text-muted">Terlambat</p>
                                </div>
                            </div>
                            <div class="progress mt-3">
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $onTimePercentage }}%">
                                    {{ number_format($onTimePercentage, 1) }}% Tepat Waktu
                                </div>
                            </div>
                        @else
                            <p class="text-muted text-center">Tidak ada pengumpulan tugas untuk ditampilkan</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@extends('layouts.student')

@section('title', 'Ujian Saya')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Ujian Saya</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Semua Ujian dari Kelas Saya</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Kelas</th>
                            <th>Guru</th>
                            <th>Durasi</th>
                            <th>Batas Waktu</th>
                            <th>Status</th>
                            <th>Nilai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($exams as $exam)
                        <tr>
                            <td>
                                <strong>{{ $exam->title }}</strong>
                                @if($exam->deadline->isPast())
                                    <span class="badge badge-danger ml-2">Kadaluarsa</span>
                                @elseif($exam->deadline->diffInDays() <= 3)
                                    <span class="badge badge-warning ml-2">Segera Berakhir</span>
                                @endif
                            </td>
                            <td>{{ $exam->classroom->name }}</td>
                            <td>{{ $exam->classroom->teacher->name }}</td>
                            <td>{{ $exam->duration_minutes }} menit</td>
                            <td>
                                {{ $exam->deadline->format('d M Y H:i') }}
                                <br>
                                <small class="text-muted">{{ $exam->deadline->diffForHumans() }}</small>
                            </td>
                            <td>
                                @if($exam->attempts->isNotEmpty() && $exam->attempts->first()->submitted_at)
                                    <span class="badge badge-success">Selesai</span>
                                    <br>
                                    <small class="text-muted">{{ $exam->attempts->first()->submitted_at->format('d M Y H:i') }}</small>
                                @else
                                    @if($exam->deadline->isPast())
                                        <span class="badge badge-danger">Terlewat</span>
                                    @else
                                        <span class="badge badge-secondary">Belum Dimulai</span>
                                    @endif
                                @endif
                            </td>
                            <td>
                                @if($exam->attempts->isNotEmpty() && $exam->attempts->first()->score !== null)
                                    @php
                                        $score = $exam->attempts->first()->score;
                                    @endphp
                                    <span class="badge badge-{{ $score >= 75 ? 'success' : ($score >= 60 ? 'warning' : 'danger') }} badge-lg">
                                        {{ number_format($score, 1) }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($exam->attempts->isNotEmpty())
                                    <a href="{{ route('student.exams.result', $exam) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> Lihat Hasil
                                    </a>
                                @elseif(!$exam->deadline->isPast())
                                    <a href="{{ route('student.exams.start', $exam) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-play"></i> Mulai Ujian
                                    </a>
                                @else
                                    <button class="btn btn-sm btn-secondary" disabled>
                                        <i class="fas fa-ban"></i> Kadaluarsa
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Tidak ada ujian tersedia</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($exams->hasPages())
            <div class="card-footer">
                {{ $exams->links() }}
            </div>
            @endif
        </div>
    </div>
</section>
@endsection

@extends('layouts.student')

@section('title', 'Tugas Saya')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Tugas Saya</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Semua Tugas dari Kelas Saya</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Kelas</th>
                            <th>Guru</th>
                            <th>Batas Waktu</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignments as $assignment)
                        <tr>
                            <td>
                                <strong>{{ $assignment->title }}</strong>
                                @if($assignment->deadline->isPast())
                                    <span class="badge badge-danger ml-2">Terlambat</span>
                                @elseif($assignment->deadline->diffInDays() <= 3)
                                    <span class="badge badge-warning ml-2">Segera Berakhir</span>
                                @endif
                            </td>
                            <td>{{ $assignment->classroom->name }}</td>
                            <td>{{ $assignment->classroom->teacher->name }}</td>
                            <td>
                                {{ $assignment->deadline->format('d M Y H:i') }}
                                <br>
                                <small class="text-muted">{{ $assignment->deadline->diffForHumans() }}</small>
                            </td>
                            <td>
                                @if($assignment->submissions->isNotEmpty())
                                    @php
                                        $submission = $assignment->submissions->first();
                                    @endphp
                                    @if($submission->is_late)
                                        <span class="badge badge-warning">Dikumpulkan Terlambat</span>
                                    @else
                                        <span class="badge badge-success">Sudah Dikumpulkan</span>
                                    @endif
                                    <br>
                                    <small class="text-muted">{{ $submission->submitted_at->format('d M Y H:i') }}</small>
                                @else
                                    <span class="badge badge-secondary">Belum Dikumpulkan</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('student.submissions.show', $assignment) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada tugas tersedia</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($assignments->hasPages())
            <div class="card-footer">
                {{ $assignments->links() }}
            </div>
            @endif
        </div>
    </div>
</section>
@endsection

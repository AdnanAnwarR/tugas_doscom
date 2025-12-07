@extends('layouts.teacher')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">My Exams</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Exams</li>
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

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Exam List</h3>
                <div class="card-tools">
                    <a href="{{ route('teacher.exams.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Create Exam
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table id="examsTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Classroom</th>
                            <th>Duration</th>
                            <th>Deadline</th>
                            <th>Attempts</th>
                            <th>Questions</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($exams as $exam)
                            <tr>
                                <td>{{ $exam->title }}</td>
                                <td>{{ $exam->classroom->name }}</td>
                                <td>{{ $exam->duration_minutes }} min</td>
                                <td>{{ $exam->deadline->format('d M Y H:i') }}</td>
                                <td>{{ $exam->attempts->count() }}</td>
                                <td>{{ count($exam->questions) }}</td>
                                <td>
                                    <a href="{{ route('teacher.exams.show', $exam) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if(!$exam->hasAttempts())
                                        <a href="{{ route('teacher.exams.edit', $exam) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @else
                                        <button class="btn btn-secondary btn-sm" disabled title="Cannot edit exam with attempts">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    @endif
                                    <form action="{{ route('teacher.exams.destroy', $exam) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No exams found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    $(function () {
        $("#examsTable").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print"]
        }).buttons().container().appendTo('#examsTable_wrapper .col-md-6:eq(0)');
    });
</script>
@endpush

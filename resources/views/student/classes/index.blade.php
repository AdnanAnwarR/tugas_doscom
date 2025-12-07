@extends('layouts.student')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">My Classes</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('student.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">My Classes</li>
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

        <div class="row mb-3">
            <div class="col-12">
                <a href="{{ route('student.classes.join') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Join New Class
                </a>
            </div>
        </div>

        <div class="row">
            @forelse($classrooms as $classroom)
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ $classroom->name }}</h3>
                        </div>
                        <div class="card-body">
                            <p class="text-muted">{{ Str::limit($classroom->description, 100) }}</p>
                            
                            <dl class="row mb-0">
                                <dt class="col-sm-6">Teacher:</dt>
                                <dd class="col-sm-6">{{ $classroom->teacher->name }}</dd>

                                <dt class="col-sm-6">Class Code:</dt>
                                <dd class="col-sm-6"><code>{{ $classroom->class_code }}</code></dd>

                                <dt class="col-sm-6">Assignments:</dt>
                                <dd class="col-sm-6">{{ $classroom->assignments->count() }}</dd>

                                <dt class="col-sm-6">Exams:</dt>
                                <dd class="col-sm-6">{{ $classroom->exams->count() }}</dd>
                            </dl>
                        </div>
                        <div class="card-footer">
                            <a href="{{ route('student.classes.show', $classroom) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i> View Details
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card">
                        <div class="card-body text-center">
                            <p class="mb-3">You are not enrolled in any classes yet.</p>
                            <a href="{{ route('student.classes.join') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Join Your First Class
                            </a>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection

@extends('layouts.student')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">{{ $assignment->title }}</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('student.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('student.classes.show', $assignment->classroom) }}">{{ $assignment->classroom->name }}</a></li>
                    <li class="breadcrumb-item active">Assignment</li>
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

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Assignment Details</h3>
                    </div>
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-sm-4">Classroom:</dt>
                            <dd class="col-sm-8">{{ $assignment->classroom->name }}</dd>

                            <dt class="col-sm-4">Teacher:</dt>
                            <dd class="col-sm-8">{{ $assignment->classroom->teacher->name }}</dd>

                            <dt class="col-sm-4">Deadline:</dt>
                            <dd class="col-sm-8">
                                {{ $assignment->deadline->format('d M Y H:i') }}
                                @if($assignment->isOverdue())
                                    <span class="badge badge-danger ml-2">Overdue</span>
                                @else
                                    <span class="badge badge-success ml-2">Active</span>
                                @endif
                            </dd>

                            <dt class="col-sm-4">Attachment:</dt>
                            <dd class="col-sm-8">
                                @if($assignment->attachment_path)
                                    <i class="fas fa-file text-success"></i> Available
                                @else
                                    <i class="fas fa-times text-muted"></i> None
                                @endif
                            </dd>
                        </dl>

                        <div class="mt-3">
                            <strong>Description:</strong>
                            <p class="mt-2">{{ $assignment->description }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Your Submission</h3>
                    </div>
                    <div class="card-body">
                        @if($submission)
                            <div class="alert alert-info">
                                <h5>
                                    <i class="icon fas fa-check"></i> Submitted
                                    @if($submission->is_late)
                                        <span class="badge badge-warning">Late</span>
                                    @else
                                        <span class="badge badge-success">On Time</span>
                                    @endif
                                </h5>
                                <p class="mb-0">
                                    <strong>Submitted at:</strong> {{ $submission->submitted_at->format('d M Y H:i') }}
                                </p>
                            </div>

                            @if($canSubmit)
                                <div class="alert alert-warning">
                                    <i class="fas fa-info-circle"></i> You can resubmit before the deadline.
                                </div>
                            @endif
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i> You have not submitted this assignment yet.
                            </div>
                        @endif

                        @if($canSubmit)
                            <form action="{{ route('student.submissions.submit', $assignment) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="file">
                                        {{ $submission ? 'Upload New File' : 'Upload File' }} 
                                        <span class="text-danger">*</span>
                                    </label>
                                    <div class="custom-file">
                                        <input type="file" name="file" id="file" class="custom-file-input @error('file') is-invalid @enderror" required>
                                        <label class="custom-file-label" for="file">Choose file</label>
                                    </div>
                                    <small class="form-text text-muted">
                                        Allowed: PDF, DOC, DOCX, ZIP (Max: 10MB)
                                    </small>
                                    @error('file')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-upload"></i> {{ $submission ? 'Resubmit' : 'Submit' }} Assignment
                                </button>
                                <a href="{{ route('student.classes.show', $assignment->classroom) }}" class="btn btn-secondary">
                                    Back to Classroom
                                </a>
                            </form>
                        @else
                            <div class="alert alert-danger">
                                <i class="fas fa-lock"></i> Submission is closed. The deadline has passed.
                            </div>
                            <a href="{{ route('student.classes.show', $assignment->classroom) }}" class="btn btn-secondary">
                                Back to Classroom
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Update file input label with selected filename
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });
</script>
@endpush

@extends('layouts.student')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Join Class</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('student.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('student.classes.index') }}">My Classes</a></li>
                    <li class="breadcrumb-item active">Join</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Enter Class Code</h3>
                    </div>
                    <form action="{{ route('student.classes.enroll') }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="form-group">
                                <label for="class_code">Class Code <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="class_code" 
                                       id="class_code" 
                                       class="form-control form-control-lg text-center @error('class_code') is-invalid @enderror" 
                                       value="{{ old('class_code') }}" 
                                       placeholder="Enter 6-character code"
                                       maxlength="6"
                                       style="letter-spacing: 0.5em; text-transform: uppercase;"
                                       required>
                                @error('class_code')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">
                                    Ask your teacher for the class code to join.
                                </small>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt"></i> Join Class
                            </button>
                            <a href="{{ route('student.classes.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">How to Join a Class</h3>
                    </div>
                    <div class="card-body">
                        <ol class="mb-0">
                            <li>Get the 6-character class code from your teacher</li>
                            <li>Enter the code in the field above</li>
                            <li>Click "Join Class" to enroll</li>
                            <li>You'll be able to see assignments and exams for that class</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Auto-uppercase class code input
    document.getElementById('class_code').addEventListener('input', function(e) {
        this.value = this.value.toUpperCase();
    });
</script>
@endpush

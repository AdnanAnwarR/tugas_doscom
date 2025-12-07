@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Reports</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Generate Report</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.reports.generate') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="report_type">Report Type</label>
                                <select name="report_type" id="report_type" class="form-control @error('report_type') is-invalid @enderror" required>
                                    <option value="">Select Type</option>
                                    <option value="classroom" {{ old('report_type', $reportType ?? '') == 'classroom' ? 'selected' : '' }}>Classroom Report</option>
                                    <option value="assignment" {{ old('report_type', $reportType ?? '') == 'assignment' ? 'selected' : '' }}>Assignment Report</option>
                                    <option value="exam" {{ old('report_type', $reportType ?? '') == 'exam' ? 'selected' : '' }}>Exam Report</option>
                                </select>
                                @error('report_type')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="classroom_id">Classroom (Optional)</label>
                                <select name="classroom_id" id="classroom_id" class="form-control @error('classroom_id') is-invalid @enderror">
                                    <option value="">All Classrooms</option>
                                    @foreach($classrooms as $classroom)
                                        <option value="{{ $classroom->id }}" {{ old('classroom_id', $classroomId ?? '') == $classroom->id ? 'selected' : '' }}>
                                            {{ $classroom->name }} ({{ $classroom->teacher->name }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('classroom_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="start_date">Start Date</label>
                                <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', $startDate ?? '') }}">
                                @error('start_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="end_date">End Date</label>
                                <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date', $endDate ?? '') }}">
                                @error('end_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-primary btn-block">Generate</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if(isset($data) && isset($reportType))
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ ucfirst($reportType) }} Report</h3>
                    <div class="card-tools">
                        <form action="{{ route('admin.reports.export') }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="report_type" value="{{ $reportType }}">
                            <input type="hidden" name="classroom_id" value="{{ $classroomId ?? '' }}">
                            <input type="hidden" name="start_date" value="{{ $startDate ?? '' }}">
                            <input type="hidden" name="end_date" value="{{ $endDate ?? '' }}">
                            <button type="submit" name="format" value="pdf" class="btn btn-sm btn-danger">
                                <i class="fas fa-file-pdf"></i> Export PDF
                            </button>
                            <button type="submit" name="format" value="excel" class="btn btn-sm btn-success">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    @if($reportType === 'classroom')
                        @include('admin.reports.partials.classroom', ['data' => $data])
                    @elseif($reportType === 'assignment')
                        @include('admin.reports.partials.assignment', ['data' => $data])
                    @elseif($reportType === 'exam')
                        @include('admin.reports.partials.exam', ['data' => $data])
                    @endif
                </div>
            </div>
        @endif
    </div>
</section>
@endsection

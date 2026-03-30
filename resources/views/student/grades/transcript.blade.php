@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary"><i class="fas fa-file-alt me-2"></i>Academic Transcript</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <button onclick="window.print()" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-print me-1"></i>Print
                </button>
                <a href="{{ route('student.grades.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Back to Grades
                </a>
            </div>
        </div>
    </div>

    <!-- Transcript Summary -->
    <div class="content-card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="fas fa-info-circle me-2"></i>Transcript Summary</h5>
        </div>
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-3">
                    <h4>{{ number_format($overallStats['overall_gpa'] ?? 0, 2) }}</h4>
                    <p class="text-muted mb-0">Overall GPA</p>
                </div>
                <div class="col-md-3">
                    <h4>{{ $overallStats['total_courses'] ?? 0 }}</h4>
                    <p class="text-muted mb-0">Total Courses</p>
                </div>
                <div class="col-md-3">
                    <h4>{{ $overallStats['total_credits'] ?? 0 }}</h4>
                    <p class="text-muted mb-0">Total Credits</p>
                </div>
                <div class="col-md-3">
                    <h4>{{ $overallStats['passed_courses'] ?? 0 }}</h4>
                    <p class="text-muted mb-0">Passed Courses</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Course List -->
    <div class="content-card">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="fas fa-list me-2"></i>Course Details</h5>
        </div>
        <div class="card-body">
            @if($transcriptData && $transcriptData->count() > 0)
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>Course Code</th>
                                <th>Course Title</th>
                                <th>Credits</th>
                                <th>Grade</th>
                                <th>GPA</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transcriptData as $data)
                                <tr>
                                    <td>{{ $data['course']->code }}</td>
                                    <td>{{ $data['course']->title }}</td>
                                    <td>{{ $data['credits'] }}</td>
                                    <td>
                                        <span class="badge bg-{{ $data['grade']['grade_color'] ?? 'secondary' }}">
                                            {{ $data['grade']['overall_letter'] }}
                                        </span>
                                    </td>
                                    <td>{{ number_format($data['grade']['overall_gpa'], 2) }}</td>
                                    <td>
                                        @if($data['grade']['passed'] ?? false)
                                            <span class="badge bg-success">Passed</span>
                                        @else
                                            <span class="badge bg-danger">Failed</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No transcript data available yet.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    @media print {
        .btn-toolbar {
            display: none;
        }
    }
</style>
@endpush

@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <!-- Courses Header -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary"><i class="fas fa-book-open me-2"></i>My Enrolled Courses</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <button type="button" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-download me-1"></i>Export Data
                </button>
            </div>
        </div>
    </div>

    <!-- Courses List -->
    <div class="row">
        @forelse($courses as $courseData)
            @php
                $studentCourse = $courseData['student_course'];
                $course = $courseData['course'];
                $courseGrade = $courseData['course_grade'];
                $progressPercentage = $courseData['progress_percentage'];
                
                // Determine badge color based on grade
                $badgeColor = 'secondary';
                if ($courseGrade['overall_percentage'] >= 85) $badgeColor = 'success';
                elseif ($courseGrade['overall_percentage'] >= 70) $badgeColor = 'info';
                elseif ($courseGrade['overall_percentage'] >= 50) $badgeColor = 'warning';
                elseif ($courseGrade['overall_percentage'] >= 25) $badgeColor = 'primary';
                else $badgeColor = 'danger';
            @endphp
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="content-card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 text-primary">{{ $course->title }}</h5>
                        <span class="badge bg-{{ $badgeColor }}">{{ $courseGrade['overall_letter'] ?? 'N/A' }}</span>
                    </div>
                    <div class="card-body">
                        <p class="card-text mb-2">
                            <strong><i class="fas fa-user-tie me-2"></i>Teacher:</strong> 
                            {{ $course->teacher->user->name ?? 'N/A' }}
                        </p>
                        
                        @if(isset($studentCourse->enrollment_date))
                        <p class="card-text mb-2">
                            <strong><i class="fas fa-calendar-alt me-2"></i>Enrolled:</strong> 
                            {{ \Carbon\Carbon::parse($studentCourse->enrollment_date)->format('M d, Y') }}
                        </p>
                        @endif
                        
                        <div class="row text-center mt-3 mb-3">
                            <div class="col-6 border-end">
                                <div class="text-muted small">Assignments</div>
                                <div class="h5 mb-0">{{ $courseData['graded_assignments'] }}/{{ $courseData['total_assignments'] }}</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted small">Exams</div>
                                <div class="h5 mb-0">{{ $courseData['graded_exams'] }}/{{ $courseData['total_exams'] }}</div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="small"><strong>Overall Progress:</strong></span>
                                <span class="small"><strong>{{ round($progressPercentage) }}%</strong></span>
                            </div>
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar bg-success progress-bar-striped" 
                                     role="progressbar" 
                                     style="width: {{ $progressPercentage }}%;" 
                                     aria-valuenow="{{ $progressPercentage }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    {{ round($progressPercentage) }}%
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3 p-3 bg-light rounded">
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="text-muted small">Overall Grade</div>
                                    <div class="h4 mb-0 text-{{ $badgeColor }}">{{ $courseGrade['overall_letter'] ?? 'N/A' }}</div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted small">GPA</div>
                                    <div class="h4 mb-0">{{ number_format($courseGrade['overall_gpa'] ?? 0, 2) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top">
                        <div class="d-grid">
                            <a href="{{ route('student.courses.show', $course->id) }}" class="btn btn-primary-modern">
                                <i class="fas fa-eye me-2"></i>View Course Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="content-card text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-book-open fa-4x text-muted"></i>
                    </div>
                    <h4 class="text-muted">No Enrolled Courses</h4>
                    <p class="text-muted mb-4">You are not currently enrolled in any active courses.</p>
                    <a href="{{ route('student.dashboard') }}" class="btn btn-primary-modern">
                        <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    @if($courses->count() > 0)
    <!-- Summary Cards -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="stats-card primary text-white fade-in-up">
                <div class="stats-icon">
                    <i class="fas fa-book"></i>
                </div>
                <div class="h3 mb-0">{{ $courses->count() }}</div>
                <div class="small">Active Courses</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card success text-white fade-in-up">
                <div class="stats-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="h3 mb-0">{{ number_format(collect($courses)->avg('course_grade.overall_percentage'), 1) }}%</div>
                <div class="small">Average Grade</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card info text-white fade-in-up">
                <div class="stats-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <div class="h3 mb-0">{{ collect($courses)->sum('total_assignments') }}</div>
                <div class="small">Total Assignments</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card warning text-white fade-in-up">
                <div class="stats-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="h3 mb-0">{{ number_format(collect($courses)->avg('course_grade.overall_gpa'), 2) }}</div>
                <div class="small">Overall GPA</div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    .progress-bar {
        transition: width 0.6s ease;
    }
    
    .stats-card {
        cursor: default;
    }
</style>
@endpush

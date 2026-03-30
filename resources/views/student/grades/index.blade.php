@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary"><i class="fas fa-graduation-cap me-2"></i>My Grades</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <a href="{{ route('student.grades.transcript') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-file-alt me-1"></i>View Transcript
                </a>
            </div>
        </div>
    </div>

    <!-- Overall GPA Card -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="content-card text-center">
                <div class="card-body">
                    <i class="fas fa-graduation-cap fa-3x text-primary mb-3"></i>
                    <h3 class="mb-0">{{ number_format($overallGPA, 2) }}</h3>
                    <p class="text-muted mb-0">Overall GPA</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="content-card text-center">
                <div class="card-body">
                    <i class="fas fa-book-open fa-3x text-success mb-3"></i>
                    <h3 class="mb-0">{{ $courseGrades->count() }}</h3>
                    <p class="text-muted mb-0">Courses</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="content-card text-center">
                <div class="card-body">
                    <i class="fas fa-chart-line fa-3x text-info mb-3"></i>
                    <h3 class="mb-0">{{ $courseGrades->count() > 0 ? number_format($courseGrades->sum(function($g) { return $g['course_grade']['overall_percentage'] ?? 0; }) / $courseGrades->count(), 1) : 0 }}%</h3>
                    <p class="text-muted mb-0">Average</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Grades -->
    <div class="content-card">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="fas fa-list me-2"></i>Course Grades</h5>
        </div>
        <div class="card-body">
            @if($courseGrades->count() > 0)
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Assignment Marks</th>
                                <th>Exam Marks</th>
                                <th>Total Score</th>
                                <th>Grade</th>
                                <th>GPA</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($courseGrades as $gradeData)
                                @php
                                    $courseGrade = $gradeData['course_grade'];
                                @endphp
                                <tr>
                                    <td>
                                        <strong>{{ $gradeData['course']->title }}</strong>
                                        <br><small class="text-muted">{{ $gradeData['course']->code }}</small>
                                    </td>
                                    <td>
                                        <span class="text-success">{{ number_format($courseGrade['assignment_marks'] ?? 0, 2) }}</span> / 40
                                    </td>
                                    <td>
                                        <span class="text-info">{{ number_format($courseGrade['exam_marks'] ?? 0, 2) }}</span> / 60
                                    </td>
                                    <td>
                                        <strong>{{ number_format($courseGrade['overall_percentage'] ?? 0, 1) }}%</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $courseGrade['grade_color'] ?? 'secondary' }}">
                                            {{ $courseGrade['overall_letter'] ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        <strong>{{ number_format($courseGrade['overall_gpa'] ?? 0, 2) }}</strong>
                                    </td>
                                    <td>
                                        <a href="{{ route('student.grades.course', $gradeData['course']->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye me-1"></i>View Details
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-graduation-cap fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No grades available yet.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .table-modern tbody tr:hover {
        background-color: #f8f9fa;
        transition: background-color 0.2s ease;
    }
</style>
@endpush

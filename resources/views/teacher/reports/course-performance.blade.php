@extends('layouts.teacher')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h1><i class="fas fa-chart-bar me-3"></i>Course Performance Report</h1>
                        <p class="text-muted mb-0">{{ $course->title }}</p>
                    </div>
                    <a href="{{ route('teacher.reports.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Reports
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Info -->
    <div class="card-modern mb-4">
        <div class="card-body-modern">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 class="mb-2">{{ $course->title }}</h4>
                    <p class="text-muted mb-3">{{ $course->description }}</p>
                    <div>
                        <span class="badge bg-primary me-2"><i class="fas fa-certificate me-1"></i>{{ $course->credits }} Credits</span>
                        <span class="badge bg-success"><i class="fas fa-users me-1"></i>{{ $students->count() }} Students</span>
                    </div>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="mb-2">
                        <small class="text-muted d-block mb-1">Course Code</small>
                        <strong>{{ $course->course_type }}</strong>
                    </div>
                    <div>
                        <small class="text-muted d-block mb-1">Status</small>
                        <span class="badge bg-{{ $course->status == 'published' ? 'success' : 'warning' }}">
                            {{ ucfirst($course->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Student Performance Table -->
    <div class="card-modern mb-4">
        <div class="card-header-modern">
            <h5 class="mb-0"><i class="fas fa-users me-2"></i>Student Performance Details</h5>
        </div>
        <div class="card-body-modern">
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th class="text-center">Submissions</th>
                            <th class="text-center">Graded</th>
                            <th class="text-center">Avg Grade</th>
                            <th class="text-center">Total Lessons</th>
                            <th class="text-center">Present</th>
                            <th class="text-center">Attendance %</th>
                            <th class="text-center">Performance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $data)
                        <tr>
                            <td><strong>{{ $data['student']->student_id }}</strong></td>
                            <td>{{ $data['student']->user->name }}</td>
                            <td class="text-center">
                                <span class="badge bg-primary">{{ $data['assignment_submissions'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-success">{{ $data['graded_assignments'] }}</span>
                            </td>
                            <td class="text-center">
                                @if($data['avg_assignment_grade'])
                                    <strong class="{{ $data['avg_assignment_grade'] >= 70 ? 'text-success' : ($data['avg_assignment_grade'] >= 50 ? 'text-warning' : 'text-danger') }}">
                                        {{ number_format($data['avg_assignment_grade'], 2) }}%
                                    </strong>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $data['total_lessons'] }}</td>
                            <td class="text-center text-success"><strong>{{ $data['present_lessons'] }}</strong></td>
                            <td class="text-center">
                                <strong class="{{ $data['attendance_percentage'] >= 75 ? 'text-success' : 'text-danger' }}">
                                    {{ number_format($data['attendance_percentage'], 2) }}%
                                </strong>
                            </td>
                            <td class="text-center">
                                @php
                                    $grade = $data['avg_assignment_grade'] ?? 0;
                                    $attendance = $data['attendance_percentage'];
                                    $performance = ($grade + $attendance) / 2;
                                @endphp
                                @if($performance >= 80)
                                    <span class="badge bg-success">Excellent</span>
                                @elseif($performance >= 65)
                                    <span class="badge bg-primary">Good</span>
                                @elseif($performance >= 50)
                                    <span class="badge bg-warning">Average</span>
                                @else
                                    <span class="badge bg-danger">Poor</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="fas fa-user-slash fa-3x text-muted mb-3 d-block"></i>
                                <h5>No students enrolled</h5>
                                <p class="text-muted mb-0">There are no students enrolled in this course yet.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="row g-4">
        <div class="col-md-3">
            <div class="stats-card primary">
                <div class="stats-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3 class="mb-1">{{ $students->count() }}</h3>
                <p class="text-muted mb-0">Total Students</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card success">
                <div class="stats-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3 class="mb-1 text-success">
                    @php
                        $avgGrade = $students->filter(function($s) { 
                            return $s['avg_assignment_grade']; 
                        })->avg('avg_assignment_grade');
                    @endphp
                    {{ $avgGrade ? number_format($avgGrade, 1) : 'N/A' }}
                </h3>
                <p class="text-muted mb-0">Avg Grade</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card info">
                <div class="stats-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h3 class="mb-1 text-primary">
                    {{ $students->count() > 0 ? number_format($students->avg('attendance_percentage'), 1) : 'N/A' }}
                </h3>
                <p class="text-muted mb-0">Avg Attendance</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card warning">
                <div class="stats-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h3 class="mb-1 text-warning">
                    {{ $students->filter(function($s) { 
                        return (($s['avg_assignment_grade'] ?? 0) + $s['attendance_percentage']) / 2 < 65; 
                    })->count() }}
                </h3>
                <p class="text-muted mb-0">Need Attention</p>
            </div>
        </div>
    </div>
</div>
@endsection




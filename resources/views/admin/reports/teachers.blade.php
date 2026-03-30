@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-0"><i class="fas fa-chalkboard-teacher me-2"></i>Teacher Performance Reports</h1>
                    <p class="text-muted">Comprehensive teacher activity and performance metrics</p>
                </div>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Reports
                </a>
            </div>
        </div>
    </div>

    <!-- Teacher Performance Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Teacher Performance Details</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Teacher ID</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th class="text-center">Courses</th>
                            <th class="text-center">Students</th>
                            <th class="text-center">Assignments</th>
                            <th class="text-center">Exams</th>
                            <th class="text-center">Submissions</th>
                            <th class="text-center">Graded</th>
                            <th class="text-center">Pending</th>
                            <th class="text-center">Performance</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teachers as $teacherData)
                        <tr>
                            <td><strong>{{ $teacherData['teacher']->teacher_id }}</strong></td>
                            <td>
                                <div>
                                    <div><strong>{{ $teacherData['teacher']->user->name }}</strong></div>
                                    <small class="text-muted">{{ $teacherData['teacher']->user->email }}</small>
                                </div>
                            </td>
                            <td>{{ $teacherData['teacher']->department ?? 'N/A' }}</td>
                            <td class="text-center">
                                <span class="badge bg-primary rounded-pill">{{ $teacherData['course_count'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-success rounded-pill">{{ $teacherData['student_count'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info rounded-pill">{{ $teacherData['assignment_count'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-warning rounded-pill">{{ $teacherData['exam_count'] }}</span>
                            </td>
                            <td class="text-center">{{ $teacherData['total_submissions'] }}</td>
                            <td class="text-center text-success">
                                <strong>{{ $teacherData['graded_submissions'] }}</strong>
                            </td>
                            <td class="text-center">
                                @if($teacherData['pending_submissions'] > 0)
                                    <span class="badge bg-danger">{{ $teacherData['pending_submissions'] }}</span>
                                @else
                                    <span class="text-success">0</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @php
                                    $totalAssessments = $teacherData['assignment_count'] + $teacherData['exam_count'];
                                    $gradingRate = $teacherData['total_submissions'] > 0 
                                        ? ($teacherData['graded_submissions'] / $teacherData['total_submissions']) * 100 
                                        : 0;
                                @endphp
                                @if($gradingRate >= 90)
                                    <span class="badge bg-success">Excellent</span>
                                @elseif($gradingRate >= 70)
                                    <span class="badge bg-primary">Good</span>
                                @elseif($gradingRate >= 50)
                                    <span class="badge bg-warning">Average</span>
                                @else
                                    <span class="badge bg-danger">Needs Attention</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.users.show', $teacherData['teacher']->user_id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="12" class="text-center py-4 text-muted">No teachers found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Teacher Summary -->
    <div class="row g-4 mt-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Total Teachers</h6>
                    <h3 class="mb-0">{{ $teachers->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-start border-primary border-4">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Total Courses</h6>
                    <h3 class="mb-0 text-primary">{{ $teachers->sum('course_count') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-start border-success border-4">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Total Students</h6>
                    <h3 class="mb-0 text-success">{{ $teachers->sum('student_count') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-start border-warning border-4">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Pending Grading</h6>
                    <h3 class="mb-0 text-warning">{{ $teachers->sum('pending_submissions') }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Chart -->
    <div class="row g-4 mt-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Teacher Activity Overview</h5>
                </div>
                <div class="card-body">
                    <canvas id="teacherActivityChart" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const teacherData = @json($teachers);
    
    // Teacher Activity Chart
    const ctx = document.getElementById('teacherActivityChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: teacherData.map(t => t.teacher.user.name),
            datasets: [{
                label: 'Courses',
                data: teacherData.map(t => t.course_count),
                backgroundColor: 'rgba(59, 130, 246, 0.8)',
            }, {
                label: 'Students',
                data: teacherData.map(t => t.student_count),
                backgroundColor: 'rgba(34, 197, 94, 0.8)',
            }, {
                label: 'Assignments',
                data: teacherData.map(t => t.assignment_count),
                backgroundColor: 'rgba(251, 191, 36, 0.8)',
            }, {
                label: 'Exams',
                data: teacherData.map(t => t.exam_count),
                backgroundColor: 'rgba(239, 68, 68, 0.8)',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
});
</script>
@endsection




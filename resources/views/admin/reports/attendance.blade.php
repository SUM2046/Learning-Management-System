@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-0"><i class="fas fa-calendar-check me-2"></i>Attendance Reports</h1>
                    <p class="text-muted">Comprehensive attendance tracking and analysis</p>
                </div>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Reports
                </a>
            </div>
        </div>
    </div>

    <!-- Attendance Statistics -->
    <div class="row g-4 mb-4">
        <div class="col-md-2">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h4 class="mb-1">{{ number_format($attendanceStats['total_records']) }}</h4>
                    <p class="text-muted small mb-0">Total Records</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm border-start border-success border-4">
                <div class="card-body text-center">
                    <h4 class="mb-1 text-success">{{ number_format($attendanceStats['present']) }}</h4>
                    <p class="text-muted small mb-0">Present</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm border-start border-danger border-4">
                <div class="card-body text-center">
                    <h4 class="mb-1 text-danger">{{ number_format($attendanceStats['absent']) }}</h4>
                    <p class="text-muted small mb-0">Absent</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm border-start border-warning border-4">
                <div class="card-body text-center">
                    <h4 class="mb-1 text-warning">{{ number_format($attendanceStats['late']) }}</h4>
                    <p class="text-muted small mb-0">Late</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm border-start border-info border-4">
                <div class="card-body text-center">
                    <h4 class="mb-1 text-info">{{ number_format($attendanceStats['excused']) }}</h4>
                    <p class="text-muted small mb-0">Excused</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm border-start border-primary border-4">
                <div class="card-body text-center">
                    <h4 class="mb-1 text-primary">{{ number_format($attendanceStats['present_percentage']) }}%</h4>
                    <p class="text-muted small mb-0">Attendance Rate</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Attendance Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="attendanceDistChart" height="250"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Weekly Attendance Trend</h5>
                </div>
                <div class="card-body">
                    <canvas id="weeklyTrendChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance by Batch -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0"><i class="fas fa-users me-2"></i>Attendance by Batch</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Batch</th>
                            <th>Degree</th>
                            <th class="text-center">Total Records</th>
                            <th class="text-center">Present</th>
                            <th class="text-center">Attendance %</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendanceByBatch as $data)
                        <tr>
                            <td><strong>{{ $data['batch']->batch_id }}</strong></td>
                            <td>{{ $data['batch']->degree->name ?? 'N/A' }}</td>
                            <td class="text-center">{{ $data['total_records'] }}</td>
                            <td class="text-center text-success">{{ $data['present_records'] }}</td>
                            <td class="text-center">
                                <strong class="{{ $data['attendance_percentage'] >= 75 ? 'text-success' : 'text-danger' }}">
                                    {{ number_format($data['attendance_percentage'], 2) }}%
                                </strong>
                            </td>
                            <td class="text-center">
                                @if($data['attendance_percentage'] >= 90)
                                    <span class="badge bg-success">Excellent</span>
                                @elseif($data['attendance_percentage'] >= 75)
                                    <span class="badge bg-primary">Good</span>
                                @elseif($data['attendance_percentage'] >= 60)
                                    <span class="badge bg-warning">Fair</span>
                                @else
                                    <span class="badge bg-danger">Poor</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No data available</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Low Attendance Students -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Students with Low Attendance (Below 75%)</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Batch</th>
                            <th class="text-center">Total Lessons</th>
                            <th class="text-center">Present</th>
                            <th class="text-center">Absent</th>
                            <th class="text-center">Attendance %</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowAttendanceStudents as $data)
                        <tr>
                            <td><strong>{{ $data['student']->student_id }}</strong></td>
                            <td>{{ $data['student']->user->name }}</td>
                            <td>{{ $data['student']->batch->batch_id ?? 'N/A' }}</td>
                            <td class="text-center">{{ $data['stats']['total'] }}</td>
                            <td class="text-center text-success">{{ $data['stats']['present'] }}</td>
                            <td class="text-center text-danger">{{ $data['stats']['absent'] }}</td>
                            <td class="text-center">
                                <strong class="text-danger">{{ number_format($data['stats']['attendance_percentage'], 2) }}%</strong>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.users.show', $data['student']->user_id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No students with low attendance</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const stats = @json($attendanceStats);
    
    // Attendance Distribution Chart
    const distCtx = document.getElementById('attendanceDistChart').getContext('2d');
    new Chart(distCtx, {
        type: 'pie',
        data: {
            labels: ['Present', 'Absent', 'Late', 'Excused'],
            datasets: [{
                data: [stats.present, stats.absent, stats.late, stats.excused],
                backgroundColor: [
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(239, 68, 68, 0.8)',
                    'rgba(251, 191, 36, 0.8)',
                    'rgba(59, 130, 246, 0.8)'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });

    // Weekly Trend Chart
    const weeklyCtx = document.getElementById('weeklyTrendChart').getContext('2d');
    const weeklyData = @json($weeklyTrend);
    
    new Chart(weeklyCtx, {
        type: 'line',
        data: {
            labels: weeklyData.map(item => 'Week ' + item.week),
            datasets: [{
                label: 'Present',
                data: weeklyData.map(item => item.present),
                borderColor: 'rgba(34, 197, 94, 1)',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                tension: 0.4,
                fill: true
            }, {
                label: 'Absent',
                data: weeklyData.map(item => item.absent),
                borderColor: 'rgba(239, 68, 68, 1)',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.4,
                fill: true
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
                        stepSize: 10
                    }
                }
            }
        }
    });
});
</script>
@endsection




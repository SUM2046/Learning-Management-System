@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2 mb-0"><i class="fas fa-tachometer-alt me-2"></i>Dashboard Overview</h1>
            <p class="text-muted">Welcome back, {{ Auth::user()->name }}! Here's what's happening today.</p>
        </div>
                </div>

    <!-- Main Statistics Cards -->
    <div class="row g-4 mb-4">
                    <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-primary border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Students</p>
                            <h2 class="mb-0 fw-bold">{{ number_format($stats['total_students']) }}</h2>
                            <small class="text-success"><i class="fas fa-arrow-up"></i> Active Learners</small>
                            </div>
                        <div class="icon-box bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-user-graduate fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

                    <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-success border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Teachers</p>
                            <h2 class="mb-0 fw-bold">{{ number_format($stats['total_teachers']) }}</h2>
                            <small class="text-success"><i class="fas fa-check-circle"></i> Educators</small>
                            </div>
                        <div class="icon-box bg-success bg-opacity-10 text-success">
                            <i class="fas fa-chalkboard-teacher fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

                    <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-info border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Courses</p>
                            <h2 class="mb-0 fw-bold">{{ number_format($stats['total_courses']) }}</h2>
                            <small class="text-info"><i class="fas fa-book"></i> Programs</small>
                            </div>
                        <div class="icon-box bg-info bg-opacity-10 text-info">
                            <i class="fas fa-book fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

                    <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-warning border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Active Enrollments</p>
                            <h2 class="mb-0 fw-bold">{{ number_format($stats['active_enrollments']) }}</h2>
                            <small class="text-warning"><i class="fas fa-users"></i> Enrolled</small>
                            </div>
                        <div class="icon-box bg-warning bg-opacity-10 text-warning">
                            <i class="fas fa-user-check fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Overview -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-gradient-success text-white h-100">
                <div class="card-body">
                    <h6 class="mb-2 opacity-75">Total Revenue</h6>
                    <h3 class="mb-0 fw-bold">${{ number_format($financialStats['total_revenue'], 2) }}</h3>
                    <small class="opacity-75">
                        <i class="fas fa-check-circle"></i> {{ $financialStats['completed_payment_count'] }} completed
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-gradient-warning text-white h-100">
                <div class="card-body">
                    <h6 class="mb-2 opacity-75">Pending Payments</h6>
                    <h3 class="mb-0 fw-bold">${{ number_format($financialStats['pending_payments'], 2) }}</h3>
                    <small class="opacity-75">
                        <i class="fas fa-clock"></i> {{ $financialStats['pending_payment_count'] }} pending
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-gradient-danger text-white h-100">
                <div class="card-body">
                    <h6 class="mb-2 opacity-75">Overdue Amount</h6>
                    <h3 class="mb-0 fw-bold">${{ number_format($financialStats['overdue_payments'], 2) }}</h3>
                    <small class="opacity-75">
                        <i class="fas fa-exclamation-triangle"></i> Requires attention
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-gradient-info text-white h-100">
                <div class="card-body">
                    <h6 class="mb-2 opacity-75">This Month Revenue</h6>
                    <h3 class="mb-0 fw-bold">${{ number_format($financialStats['this_month_revenue'], 2) }}</h3>
                    <small class="opacity-75">
                        <i class="fas fa-calendar-alt"></i> {{ now()->format('F Y') }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <!-- Enrollment Trend Chart -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="fas fa-chart-line me-2 text-primary"></i>Enrollment Trend (Last 6 Months)</h5>
                </div>
                <div class="card-body">
                    <canvas id="enrollmentTrendChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <!-- Revenue Trend Chart -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2 text-success"></i>Revenue Trend (Last 6 Months)</h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueTrendChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Distribution Charts -->
    <div class="row g-4 mb-4">
        <!-- User Distribution -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="fas fa-users me-2 text-info"></i>User Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="userDistributionChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Enrollment Status -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="fas fa-chart-pie me-2 text-warning"></i>Enrollment Status</h5>
                </div>
                <div class="card-body">
                    <canvas id="enrollmentStatusChart" height="200"></canvas>
                        </div>
                    </div>
                </div>

        <!-- Attendance Overview -->
                    <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="fas fa-calendar-check me-2 text-danger"></i>Attendance Overview</h5>
                </div>
                <div class="card-body">
                    <canvas id="attendanceChart" height="200"></canvas>
                    <div class="text-center mt-3">
                        <h4 class="mb-0 fw-bold">{{ $attendanceStats['present_percentage'] }}%</h4>
                        <small class="text-muted">Overall Attendance Rate</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="row g-4 mb-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="fas fa-list-ul me-2 text-primary"></i>System Overview</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                                <div>
                                    <small class="text-muted d-block">Total Batches</small>
                                    <h4 class="mb-0">{{ $stats['total_batches'] }}</h4>
                                </div>
                                <i class="fas fa-users fa-2x text-primary opacity-50"></i>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                                <div>
                                    <small class="text-muted d-block">Published Courses</small>
                                    <h4 class="mb-0">{{ $courseStats['published'] }}</h4>
                                </div>
                                <i class="fas fa-book-open fa-2x text-success opacity-50"></i>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                                <div>
                                    <small class="text-muted d-block">Total Assignments</small>
                                    <h4 class="mb-0">{{ $courseStats['total_assignments'] }}</h4>
                    </div>
                                <i class="fas fa-tasks fa-2x text-info opacity-50"></i>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                                <div>
                                    <small class="text-muted d-block">Total Exams</small>
                                    <h4 class="mb-0">{{ $courseStats['total_exams'] }}</h4>
                    </div>
                                <i class="fas fa-file-alt fa-2x text-warning opacity-50"></i>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="fas fa-star me-2 text-warning"></i>Top Performers</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @forelse($topStudents as $index => $data)
                        <div class="list-group-item border-0 px-0 py-2">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center" 
                                         style="width: 30px; height: 30px; font-size: 12px; font-weight: bold;">
                                        #{{ $index + 1 }}
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-bold small">{{ $data['student']->user->name }}</div>
                                    <small class="text-muted">{{ $data['student']->student_id }}</small>
                                </div>
                                <div>
                                    <span class="badge bg-success">{{ number_format($data['avg_grade'], 2) }}%</span>
                                </div>
                            </div>
                        </div>
                        @empty
                        <p class="text-muted text-center py-3 mb-0">No data available</p>
                        @endforelse
                    </div>
                </div>
            </div>
                </div>
            </div>

    <!-- Recent Activities -->
    <div class="row g-4 mb-4">
        <!-- Recent Enrollments -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-user-plus me-2 text-primary"></i>Recent Enrollments</h5>
                        <a href="{{ route('admin.enrollments.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Student</th>
                                    <th>Batch</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentEnrollments as $enrollment)
                                <tr>
                                    <td>
                                        <div class="small fw-bold">{{ $enrollment->student->user->name ?? 'N/A' }}</div>
                                        <small class="text-muted">{{ $enrollment->degree->name ?? 'N/A' }}</small>
                                    </td>
                                    <td><span class="badge bg-secondary">{{ $enrollment->batch->batch_id ?? 'N/A' }}</span></td>
                                    <td><small>{{ $enrollment->enrollment_date->format('M d, Y') }}</small></td>
                                    <td><span class="badge bg-{{ $enrollment->status_badge_color }}">{{ ucfirst($enrollment->status) }}</span></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">No recent enrollments</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                </div>
            </div>

        <!-- Recent Payments -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-dollar-sign me-2 text-success"></i>Recent Payments</h5>
                        <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-success">View All</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Student</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Method</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentPayments as $payment)
                                <tr>
                                    <td>
                                        <div class="small fw-bold">{{ $payment->student->user->name ?? 'N/A' }}</div>
                                        <small class="text-muted">{{ $payment->payment_id }}</small>
                                    </td>
                                    <td><span class="text-success fw-bold">${{ number_format($payment->total_amount, 2) }}</span></td>
                                    <td><small>{{ $payment->payment_date ? $payment->payment_date->format('M d, Y') : 'N/A' }}</small></td>
                                    <td><span class="badge bg-{{ $payment->method_badge_color }}">{{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}</span></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">No recent payments</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
                                        </div>
                                    </div>

    <!-- Quick Actions -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="fas fa-bolt me-2 text-warning"></i>Quick Actions</h5>
                                    </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary w-100 py-3">
                                <i class="fas fa-user-plus fa-2x d-block mb-2"></i>
                                Add New User
                            </a>
                                </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.courses.create') }}" class="btn btn-outline-success w-100 py-3">
                                <i class="fas fa-book fa-2x d-block mb-2"></i>
                                Create Course
                            </a>
                            </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.batches.create') }}" class="btn btn-outline-info w-100 py-3">
                                <i class="fas fa-users fa-2x d-block mb-2"></i>
                                Create Batch
                            </a>
                            </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-warning w-100 py-3">
                                <i class="fas fa-chart-bar fa-2x d-block mb-2"></i>
                                View Reports
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Enrollment Trend Chart
    const enrollmentCtx = document.getElementById('enrollmentTrendChart').getContext('2d');
    const enrollmentData = @json($enrollmentTrend);
    
    new Chart(enrollmentCtx, {
        type: 'line',
        data: {
            labels: enrollmentData.map(item => item.month),
            datasets: [{
                label: 'Enrollments',
                data: enrollmentData.map(item => item.count),
                borderColor: 'rgb(79, 70, 229)',
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                tension: 0.4,
                fill: true,
                pointRadius: 5,
                pointBackgroundColor: 'rgb(79, 70, 229)',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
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

    // Revenue Trend Chart
    const revenueCtx = document.getElementById('revenueTrendChart').getContext('2d');
    const revenueData = @json($revenueTrend);
    
    new Chart(revenueCtx, {
        type: 'bar',
        data: {
            labels: revenueData.map(item => item.month),
            datasets: [{
                label: 'Revenue',
                data: revenueData.map(item => item.revenue),
                backgroundColor: 'rgba(34, 197, 94, 0.8)',
                borderColor: 'rgba(34, 197, 94, 1)',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // User Distribution Chart
    const userCtx = document.getElementById('userDistributionChart').getContext('2d');
    const userData = @json($usersByRole);
    
    new Chart(userCtx, {
        type: 'doughnut',
        data: {
            labels: userData.map(item => item.role.charAt(0).toUpperCase() + item.role.slice(1)),
            datasets: [{
                data: userData.map(item => item.count),
                backgroundColor: [
                    'rgba(239, 68, 68, 0.8)',
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(59, 130, 246, 0.8)'
                ],
                borderWidth: 2,
                borderColor: '#fff'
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

    // Enrollment Status Chart
    const enrollStatusCtx = document.getElementById('enrollmentStatusChart').getContext('2d');
    const enrollStatusData = @json($enrollmentsByStatus);
    
    new Chart(enrollStatusCtx, {
        type: 'pie',
        data: {
            labels: enrollStatusData.map(item => item.status.charAt(0).toUpperCase() + item.status.slice(1)),
            datasets: [{
                data: enrollStatusData.map(item => item.count),
                backgroundColor: [
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(251, 191, 36, 0.8)',
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(239, 68, 68, 0.8)',
                    'rgba(156, 163, 175, 0.8)'
                ],
                borderWidth: 2,
                borderColor: '#fff'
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

    // Attendance Chart
    const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
    const attendanceData = @json($attendanceStats);
    
    new Chart(attendanceCtx, {
        type: 'doughnut',
        data: {
            labels: ['Present', 'Absent', 'Late'],
            datasets: [{
                data: [attendanceData.present, attendanceData.absent, attendanceData.late],
                backgroundColor: [
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(239, 68, 68, 0.8)',
                    'rgba(251, 191, 36, 0.8)'
                ],
                borderWidth: 2,
                borderColor: '#fff'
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
});
</script>

<style>
.icon-box {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.bg-gradient-success {
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
}

.bg-gradient-warning {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
}

.bg-gradient-danger {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
}

.bg-gradient-info {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
}

.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
}
</style>
@endsection

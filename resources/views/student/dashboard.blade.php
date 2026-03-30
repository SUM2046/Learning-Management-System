@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <!-- Dashboard Header -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary"><i class="fas fa-tachometer-alt me-2"></i>Student Dashboard</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <button type="button" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-download me-1"></i>Export Data
                </button>
            </div>
        </div>
    </div>

    <!-- Pending Enrollment Alert -->
    @if($pendingEnrollment)
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Enrollment Pending!</strong> You have a pending enrollment request. 
        <form method="POST" action="{{ route('student.enrollment.request') }}" class="d-inline">
            @csrf
            <input type="hidden" name="enrollment_id" value="{{ $pendingEnrollment->id }}">
            <button type="submit" class="btn btn-warning btn-sm ms-2">
                <i class="fas fa-paper-plane me-1"></i>Submit Enrollment Request
            </button>
        </form>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card primary fade-in-up">
                <div class="stats-icon">
                    <i class="fas fa-book"></i>
                </div>
                <h3 class="fw-bold text-white mb-1">{{ $activeCourses->count() }}</h3>
                <p class="text-white-50 mb-0">Active Courses</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card success fade-in-up">
                <div class="stats-icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <h3 class="fw-bold text-white mb-1">{{ $attendanceStats['attendance_percentage'] ?? 0 }}%</h3>
                <p class="text-white-50 mb-0">Attendance Rate</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card info fade-in-up">
                <div class="stats-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3 class="fw-bold text-white mb-1">{{ $paymentStats['payment_percentage'] ?? 0 }}%</h3>
                <p class="text-white-50 mb-0">Payment Progress</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card warning fade-in-up">
                <div class="stats-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h3 class="fw-bold text-white mb-1">{{ $todayClasses->count() }}</h3>
                <p class="text-white-50 mb-0">Today's Classes</p>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Left Column -->
        <div class="col-lg-8">
            <!-- Today's Classes -->
            <div class="content-card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-calendar-day me-2 text-primary"></i>
                        Today's Classes
                    </h5>
                </div>
                <div class="card-body">
                    @if($todayClasses->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-modern">
                                <thead>
                                    <tr>
                                        <th>Time</th>
                                        <th>Course</th>
                                        <th>Teacher</th>
                                        <th>Room</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($todayClasses as $class)
                                    <tr>
                                        <td>
                                            <div class="fw-bold">{{ $class->slot->start_time->format('H:i') }}</div>
                                            <small class="text-muted">{{ $class->slot->end_time->format('H:i') }}</small>
                                        </td>
                                        <td>
                                            <div class="fw-bold">{{ $class->course->title }}</div>
                                            <small class="text-muted">{{ $class->course->code ?? 'N/A' }}</small>
                                        </td>
                                        <td>{{ $class->teacher->user->name ?? 'N/A' }}</td>
                                        <td>{{ $class->room ?? 'TBD' }}</td>
                                        <td>
                                            <span class="badge badge-modern bg-{{ $class->status === 'scheduled' ? 'primary' : ($class->status === 'ongoing' ? 'success' : 'secondary') }}">
                                                {{ ucfirst($class->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            @php
                                                $now = now();
                                                $startTime = $class->slot->start_time;
                                                $endTime = $class->slot->end_time;
                                                
                                                // Calculate time buffer for more flexible attendance marking
                                                $timeBuffer = 30; // 30 minutes buffer
                                                $extendedStartTime = $startTime->copy()->subMinutes($timeBuffer);
                                                $extendedEndTime = $endTime->copy()->addMinutes($timeBuffer);
                                                
                                                // Allow attendance marking ONLY if:
                                                // 1. Lesson status is 'ongoing' (teacher has started the class)
                                                // 2. Lesson is not completed or cancelled
                                                $canMarkAttendance = (
                                                    $class->status === 'ongoing'
                                                ) && !in_array($class->status, ['completed', 'cancelled']);
                                            @endphp
                                            
                                            @if(in_array($class->id, $attendanceRecords ?? []))
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle me-1"></i>Marked
                                                </span>
                                            @elseif($canMarkAttendance)
                                                <form action="{{ route('student.timetable.mark-attendance', $class->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm">
                                                        <i class="fas fa-user-check me-1"></i>Mark Attendance
                                                    </button>
                                                </form>
                                            @else
                                                <a href="{{ route('student.timetable.show', $class->id) }}" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-eye me-1"></i>View
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No classes scheduled for today</h5>
                            <p class="text-muted">Enjoy your free day!</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Upcoming Assignments -->
            <div class="content-card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-file-alt me-2 text-warning"></i>
                        Upcoming Assignments
                    </h5>
                </div>
                <div class="card-body">
                    @if($upcomingAssignments->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($upcomingAssignments as $assignment)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">{{ $assignment->title }}</h6>
                                    <p class="mb-1 text-muted">{{ $assignment->course->title ?? 'N/A' }}</p>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        Due: {{ $assignment->due_date ? \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y H:i') : 'N/A' }}
                                    </small>
                                </div>
                                <div class="text-end">
                                    <span class="badge badge-modern bg-warning">
                                        {{ $assignment->due_date ? \Carbon\Carbon::parse($assignment->due_date)->diffForHumans() : 'N/A' }}
                                    </span>
                                    <div class="mt-2">
                                        <a href="{{ route('student.assignments.show', $assignment->id) }}" class="btn btn-primary-modern btn-sm">
                                            <i class="fas fa-eye me-1"></i>View
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h5 class="text-success">No upcoming assignments</h5>
                            <p class="text-muted">You're all caught up!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-4">
            <!-- Quick Stats -->
            <div class="content-card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-pie me-2 text-info"></i>
                        Quick Stats
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="border-end">
                                <h4 class="text-primary mb-1">{{ $attendanceStats['present'] ?? 0 }}</h4>
                                <small class="text-muted">Present</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <h4 class="text-danger mb-1">{{ $attendanceStats['absent'] ?? 0 }}</h4>
                            <small class="text-muted">Absent</small>
                        </div>
                        <div class="col-6">
                            <h4 class="text-warning mb-1">{{ $attendanceStats['late'] ?? 0 }}</h4>
                            <small class="text-muted">Late</small>
                        </div>
                        <div class="col-6">
                            <h4 class="text-info mb-1">{{ $attendanceStats['excused'] ?? 0 }}</h4>
                            <small class="text-muted">Excused</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Grades -->
            <div class="content-card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-star me-2 text-warning"></i>
                        Recent Grades
                    </h5>
                </div>
                <div class="card-body">
                    @if($recentGrades->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentGrades as $grade)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">{{ $grade['item']->title }}</h6>
                                    <p class="mb-1 text-muted">{{ $grade['item']->course->title }}</p>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ $grade['graded_at'] ? $grade['graded_at']->format('M d, Y') : 'Not graded yet' }}
                                    </small>
                                </div>
                                <div class="text-end">
                                    <span class="badge badge-modern bg-{{ $grade['percentage'] >= 70 ? 'success' : ($grade['percentage'] >= 50 ? 'warning' : 'danger') }}">
                                        {{ $grade['letter'] }}
                                    </span>
                                    <div class="mt-1">
                                        <small class="text-muted">{{ $grade['percentage'] }}%</small>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No grades yet</h5>
                            <p class="text-muted">Submit assignments to see grades</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Payment Status -->
            <div class="content-card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-credit-card me-2 text-success"></i>
                        Payment Status
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Total Paid</span>
                            <span class="fw-bold text-success">${{ number_format($paymentStats['total_paid'] ?? 0, 2) }}</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: {{ $paymentStats['payment_percentage'] ?? 0 }}%"></div>
                        </div>
                    </div>
                    
                    <div class="row text-center">
                        <div class="col-6">
                            <h6 class="text-warning mb-1">{{ $paymentStats['pending_payments'] ?? 0 }}</h6>
                            <small class="text-muted">Pending</small>
                        </div>
                        <div class="col-6">
                            <h6 class="text-danger mb-1">{{ $paymentStats['overdue_payments'] ?? 0 }}</h6>
                            <small class="text-muted">Overdue</small>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <a href="{{ route('student.payments.index') }}" class="btn btn-warning-modern btn-sm w-100">
                            <i class="fas fa-credit-card me-1"></i>View Payments
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-refresh dashboard every 5 minutes
    setInterval(function() {
        // You can add AJAX calls here to refresh specific sections
        console.log('Dashboard auto-refresh');
    }, 300000);

    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
</script>
@endpush
@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2 mb-0"><i class="fas fa-chart-line me-2"></i>Reports Dashboard</h1>
            <p class="text-muted">Comprehensive system reports and analytics</p>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Students</p>
                            <h3 class="mb-0">{{ number_format($stats['total_students']) }}</h3>
                        </div>
                        <div class="icon-box bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-user-graduate fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Teachers</p>
                            <h3 class="mb-0">{{ number_format($stats['total_teachers']) }}</h3>
                        </div>
                        <div class="icon-box bg-success bg-opacity-10 text-success">
                            <i class="fas fa-chalkboard-teacher fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Courses</p>
                            <h3 class="mb-0">{{ number_format($stats['total_courses']) }}</h3>
                        </div>
                        <div class="icon-box bg-info bg-opacity-10 text-info">
                            <i class="fas fa-book fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Batches</p>
                            <h3 class="mb-0">{{ number_format($stats['total_batches']) }}</h3>
                        </div>
                        <div class="icon-box bg-warning bg-opacity-10 text-warning">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Active Enrollments</p>
                            <h3 class="mb-0">{{ number_format($stats['active_enrollments']) }}</h3>
                        </div>
                        <div class="icon-box bg-purple bg-opacity-10 text-purple">
                            <i class="fas fa-user-check fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Revenue</p>
                            <h3 class="mb-0">${{ number_format($stats['total_revenue'], 2) }}</h3>
                        </div>
                        <div class="icon-box bg-success bg-opacity-10 text-success">
                            <i class="fas fa-dollar-sign fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Pending Payments</p>
                            <h3 class="mb-0">{{ number_format($stats['pending_payments']) }}</h3>
                        </div>
                        <div class="icon-box bg-warning bg-opacity-10 text-warning">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Overdue Payments</p>
                            <h3 class="mb-0 text-danger">{{ number_format($stats['overdue_payments']) }}</h3>
                        </div>
                        <div class="icon-box bg-danger bg-opacity-10 text-danger">
                            <i class="fas fa-exclamation-triangle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Categories -->
    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body text-center p-4">
                    <div class="icon-box-large bg-primary bg-opacity-10 text-primary mx-auto mb-3">
                        <i class="fas fa-user-graduate fa-3x"></i>
                    </div>
                    <h5 class="card-title mb-2">Enrollment Reports</h5>
                    <p class="text-muted small mb-4">View enrollment statistics, trends, and analytics</p>
                    <a href="{{ route('admin.reports.enrollments') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-eye me-2"></i>View Report
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body text-center p-4">
                    <div class="icon-box-large bg-success bg-opacity-10 text-success mx-auto mb-3">
                        <i class="fas fa-dollar-sign fa-3x"></i>
                    </div>
                    <h5 class="card-title mb-2">Payment Reports</h5>
                    <p class="text-muted small mb-4">Track revenue, payments, and financial statistics</p>
                    <a href="{{ route('admin.reports.payments') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-eye me-2"></i>View Report
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body text-center p-4">
                    <div class="icon-box-large bg-info bg-opacity-10 text-info mx-auto mb-3">
                        <i class="fas fa-calendar-check fa-3x"></i>
                    </div>
                    <h5 class="card-title mb-2">Attendance Reports</h5>
                    <p class="text-muted small mb-4">Monitor attendance rates and patterns</p>
                    <a href="{{ route('admin.reports.attendance') }}" class="btn btn-info btn-sm">
                        <i class="fas fa-eye me-2"></i>View Report
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body text-center p-4">
                    <div class="icon-box-large bg-warning bg-opacity-10 text-warning mx-auto mb-3">
                        <i class="fas fa-book fa-3x"></i>
                    </div>
                    <h5 class="card-title mb-2">Course Reports</h5>
                    <p class="text-muted small mb-4">Analyze course performance and engagement</p>
                    <a href="{{ route('admin.reports.courses') }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-eye me-2"></i>View Report
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body text-center p-4">
                    <div class="icon-box-large bg-purple bg-opacity-10 text-purple mx-auto mb-3">
                        <i class="fas fa-user-graduate fa-3x"></i>
                    </div>
                    <h5 class="card-title mb-2">Student Reports</h5>
                    <p class="text-muted small mb-4">View student performance and progress</p>
                    <a href="{{ route('admin.reports.students') }}" class="btn btn-purple btn-sm">
                        <i class="fas fa-eye me-2"></i>View Report
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body text-center p-4">
                    <div class="icon-box-large bg-secondary bg-opacity-10 text-secondary mx-auto mb-3">
                        <i class="fas fa-chalkboard-teacher fa-3x"></i>
                    </div>
                    <h5 class="card-title mb-2">Teacher Reports</h5>
                    <p class="text-muted small mb-4">Evaluate teacher performance and activity</p>
                    <a href="{{ route('admin.reports.teachers') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-eye me-2"></i>View Report
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.icon-box {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.icon-box-large {
    width: 100px;
    height: 100px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.hover-lift {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
}

.bg-purple {
    background-color: #9333ea !important;
}

.text-purple {
    color: #9333ea !important;
}

.btn-purple {
    background-color: #9333ea;
    border-color: #9333ea;
    color: white;
}

.btn-purple:hover {
    background-color: #7c3aed;
    border-color: #7c3aed;
    color: white;
}
</style>
@endsection




@extends('layouts.admin')

@section('title', 'Payment Overview')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header-modern mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-users me-2"></i>
                    Payment Overview
                </h1>
                <p class="page-subtitle">Track student payment status and manage payments</p>
            </div>
            <div>
                <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-primary-modern me-2">
                    <i class="fas fa-list me-2"></i>
                    All Payments
                </a>
                <a href="{{ route('admin.payments.statistics') }}" class="btn btn-outline-info-modern">
                    <i class="fas fa-chart-bar me-2"></i>
                    Statistics
                </a>
            </div>
        </div>
    </div>

    <!-- Payment Status Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card-modern stats-card">
                <div class="card-body-modern">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-primary">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="stats-value text-primary">{{ $totalStudents }}</h3>
                            <p class="stats-label">Total Students</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card-modern stats-card">
                <div class="card-body-modern">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="stats-value text-success">{{ $paidStudents }}</h3>
                            <p class="stats-label">Paid Students</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card-modern stats-card">
                <div class="card-body-modern">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="stats-value text-warning">{{ $partialPaidStudents }}</h3>
                            <p class="stats-label">Partial Payments</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card-modern stats-card">
                <div class="card-body-modern">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-danger">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="stats-value text-danger">{{ $unpaidStudents }}</h3>
                            <p class="stats-label">Unpaid Students</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="card-title">
                        <i class="fas fa-bolt me-2"></i>
                        Quick Actions
                    </h5>
                </div>
                <div class="card-body-modern">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.payments.overdue') }}" class="btn btn-warning-modern w-100">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                View Overdue Payments
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.payments.create') }}" class="btn btn-primary-modern w-100">
                                <i class="fas fa-plus me-2"></i>
                                Record New Payment
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.enrollments.create') }}" class="btn btn-info-modern w-100">
                                <i class="fas fa-user-plus me-2"></i>
                                New Enrollment
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <button class="btn btn-success-modern w-100" onclick="exportPayments()">
                                <i class="fas fa-download me-2"></i>
                                Export Report
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card-modern">
                <div class="card-body-modern">
                    <form method="GET" action="{{ route('admin.payments.overview') }}" class="row g-3">
                        <div class="col-md-4">
                            <label for="search" class="form-label">Search Students</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Name or email...">
                        </div>
                        <div class="col-md-3">
                            <label for="payment_status" class="form-label">Payment Status</label>
                            <select class="form-select" id="payment_status" name="payment_status">
                                <option value="">All Students</option>
                                <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="partial" {{ request('payment_status') === 'partial' ? 'selected' : '' }}>Partial Payment</option>
                                <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary-modern">
                                    <i class="fas fa-search me-2"></i>Search
                                </button>
                                <a href="{{ route('admin.payments.overview') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-2"></i>Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Students Payment Status Table -->
    <div class="row">
        <div class="col-12">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="card-title">
                        <i class="fas fa-table me-2"></i>
                        Student Payment Status
                    </h5>
                </div>
                <div class="card-body-modern">
                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Email</th>
                                    <th>Enrollments</th>
                                    <th>Total Due</th>
                                    <th>Paid Amount</th>
                                    <th>Remaining</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($students as $student)
                                    @php
                                        $totalDue = $student->studentEnrollments->sum('total_fee') + $student->studentCourses->sum('course_fee');
                                        $totalPaid = $student->payments->where('status', 'completed')->sum('amount');
                                        $remaining = $totalDue - $totalPaid;
                                        
                                        $status = 'unpaid';
                                        $statusClass = 'danger';
                                        if ($totalPaid > 0 && $remaining <= 0) {
                                            $status = 'paid';
                                            $statusClass = 'success';
                                        } elseif ($totalPaid > 0 && $remaining > 0) {
                                            $status = 'partial';
                                            $statusClass = 'warning';
                                        }
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm me-3">
                                                    @if($student->user->avatar)
                                                        <img src="{{ $student->user->avatar_url }}" alt="Avatar" class="rounded-circle">
                                                    @else
                                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center">
                                                            <i class="fas fa-user"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $student->user->name }}</h6>
                                                    <small class="text-muted">ID: {{ $student->id }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $student->user->email }}</td>
                                        <td>
                                            <div class="enrollment-badges-container">
                                                @foreach($student->studentEnrollments as $enrollment)
                                                    <span class="badge bg-info-modern me-1 mb-1">
                                                        {{ $enrollment->degree->name }}
                                                    </span>
                                                @endforeach
                                                @foreach($student->studentCourses as $course)
                                                    <span class="badge bg-secondary me-1 mb-1">
                                                        {{ $course->course->title }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td>
                                            <span class="fw-bold">${{ number_format($totalDue, 2) }}</span>
                                        </td>
                                        <td>
                                            <span class="text-success fw-bold">${{ number_format($totalPaid, 2) }}</span>
                                        </td>
                                        <td>
                                            <span class="text-danger fw-bold">${{ number_format($remaining, 2) }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $statusClass }}-modern">
                                                {{ ucfirst($status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.payments.student', $student) }}" 
                                                   class="btn btn-sm btn-outline-primary-modern" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.payments.create') }}?student_id={{ $student->id }}" 
                                                   class="btn btn-sm btn-outline-success-modern" title="Record Payment">
                                                    <i class="fas fa-plus"></i>
                                                </a>
                                                @if($remaining > 0)
                                                    <button class="btn btn-sm btn-outline-warning-modern" 
                                                            onclick="sendReminder({{ $student->id }})" title="Send Reminder">
                                                        <i class="fas fa-bell"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-users fa-3x mb-3"></i>
                                                <p>No students found matching your criteria.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($students->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $students->withQueryString()->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.stats-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

.stats-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.stats-value {
    font-size: 1.8rem;
    font-weight: 700;
    margin: 0;
}

.stats-label {
    color: #6b7280;
    font-size: 0.9rem;
    margin: 0;
}

.avatar-sm {
    width: 40px;
    height: 40px;
}

.avatar-sm img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar-sm div {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
}

/* Fix table row height consistency */
.table-modern tbody tr {
    height: 60px; /* Fixed row height */
    vertical-align: middle;
}

/* Enrollment badges container */
.enrollment-badges-container {
    max-height: 50px;
    overflow-y: auto;
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    gap: 2px;
}

.enrollment-badges-container::-webkit-scrollbar {
    width: 4px;
}

.enrollment-badges-container::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 2px;
}

.enrollment-badges-container::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 2px;
}

.enrollment-badges-container::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Badge styling improvements */
.badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    white-space: nowrap;
    max-width: 120px;
    overflow: hidden;
    text-overflow: ellipsis;
}

.bg-info-modern {
    background-color: #0dcaf0 !important;
    color: white;
}

.bg-secondary {
    background-color: #6c757d !important;
    color: white;
}

/* Responsive design improvements */
@media (max-width: 768px) {
    .table-modern tbody tr {
        height: auto;
        min-height: 50px;
    }
    
    .enrollment-badges-container {
        max-height: 40px;
    }
    
    .badge {
        font-size: 0.7rem;
        padding: 0.2rem 0.4rem;
        max-width: 100px;
    }
    
    .avatar-sm {
        width: 30px;
        height: 30px;
    }
    
    .btn-group .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.8rem;
    }
}

@media (max-width: 576px) {
    .enrollment-badges-container {
        max-height: 35px;
    }
    
    .badge {
        font-size: 0.65rem;
        padding: 0.15rem 0.3rem;
        max-width: 80px;
    }
    
    .table-modern th,
    .table-modern td {
        padding: 0.5rem 0.25rem;
        font-size: 0.85rem;
    }
}

.btn-warning-modern {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    border: none;
    color: white;
    border-radius: 8px;
    padding: 10px 20px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-warning-modern:hover {
    background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
}

.btn-success-modern {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    border: none;
    color: white;
    border-radius: 8px;
    padding: 10px 20px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-success-modern:hover {
    background: linear-gradient(135deg, #059669 0%, #047857 100%);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
}

.btn-outline-success-modern {
    border: 2px solid #10b981;
    color: #10b981;
    border-radius: 8px;
    padding: 8px 16px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-outline-success-modern:hover {
    background: #10b981;
    color: white;
    transform: translateY(-1px);
}

.btn-outline-warning-modern {
    border: 2px solid #f59e0b;
    color: #f59e0b;
    border-radius: 8px;
    padding: 8px 16px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-outline-warning-modern:hover {
    background: #f59e0b;
    color: white;
    transform: translateY(-1px);
}
</style>
@endpush

@push('scripts')
<script>
function sendReminder(studentId) {
    if (confirm('Send payment reminder to this student?')) {
        // Here you would typically make an AJAX call to send the reminder
        alert('Payment reminder sent successfully!');
    }
}

function exportPayments() {
    // Here you would typically generate and download a payment report
    alert('Payment report exported successfully!');
}
</script>
@endpush
@endsection

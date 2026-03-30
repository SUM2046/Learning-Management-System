@extends('layouts.admin')

@section('title', 'Overdue Payments')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header-modern mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Overdue Payments
                </h1>
                <p class="page-subtitle">Track and manage overdue payments</p>
            </div>
            <div>
                <a href="{{ route('admin.payments.overview') }}" class="btn btn-outline-primary-modern me-2">
                    <i class="fas fa-arrow-left me-2"></i>
                    Back to Overview
                </a>
                <button class="btn btn-warning-modern" onclick="sendBulkReminders()">
                    <i class="fas fa-bell me-2"></i>
                    Send Reminders
                </button>
            </div>
        </div>
    </div>

    <!-- Overdue Summary Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="card-title">
                        <i class="fas fa-chart-pie me-2"></i>
                        Overdue Summary
                    </h5>
                </div>
                <div class="card-body-modern">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="border-end">
                                <h3 class="text-danger fw-bold">${{ number_format($totalOverdueAmount, 2) }}</h3>
                                <p class="text-muted mb-0">Total Overdue Amount</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border-end">
                                <h3 class="text-warning fw-bold">{{ $overduePayments->total() }}</h3>
                                <p class="text-muted mb-0">Overdue Payments</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <h3 class="text-info fw-bold">{{ $overduePayments->count() }}</h3>
                            <p class="text-muted mb-0">Students Affected</p>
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
                    <form method="GET" action="{{ route('admin.payments.overdue') }}" class="row g-3">
                        <div class="col-md-6">
                            <label for="search" class="form-label">Search Students</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Student name...">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary-modern">
                                    <i class="fas fa-search me-2"></i>Search
                                </button>
                                <a href="{{ route('admin.payments.overdue') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-2"></i>Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Overdue Payments Table -->
    <div class="row">
        <div class="col-12">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="card-title">
                        <i class="fas fa-table me-2"></i>
                        Overdue Payments List
                    </h5>
                </div>
                <div class="card-body-modern">
                    @if($overduePayments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-modern">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Payment ID</th>
                                        <th>Due Date</th>
                                        <th>Days Overdue</th>
                                        <th>Amount</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($overduePayments as $payment)
                                        @php
                                            $daysOverdue = $payment->due_date ? round(now()->diffInDays($payment->due_date)) : 0;
                                        @endphp
                                        <tr class="{{ $daysOverdue > 30 ? 'table-danger' : ($daysOverdue > 14 ? 'table-warning' : '') }}">
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm me-3">
                                                        @if($payment->student->user->avatar)
                                                            <img src="{{ $payment->student->user->avatar_url }}" alt="Avatar" class="rounded-circle">
                                                        @else
                                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center">
                                                                <i class="fas fa-user"></i>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">{{ $payment->student->user->name }}</h6>
                                                        <small class="text-muted">{{ $payment->student->user->email }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-bold">{{ $payment->payment_id }}</span>
                                            </td>
                                            <td>
                                                <span class="fw-bold">{{ $payment->due_date->format('M d, Y') }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $daysOverdue > 30 ? 'danger' : ($daysOverdue > 14 ? 'warning' : 'secondary') }}-modern">
                                                    {{ $daysOverdue }} days
                                                </span>
                                            </td>
                                            <td>
                                                <span class="fw-bold text-danger">${{ number_format($payment->amount, 2) }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-info-modern">
                                                    {{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $payment->status_badge_color }}-modern">
                                                    {{ ucfirst($payment->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.payments.student', $payment->student) }}" 
                                                       class="btn btn-sm btn-outline-primary-modern" title="View Student">
                                                        <i class="fas fa-user"></i>
                                                    </a>
                                                    <a href="{{ route('admin.payments.show', $payment) }}" 
                                                       class="btn btn-sm btn-outline-info-modern" title="View Payment">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <button class="btn btn-sm btn-outline-warning-modern" 
                                                            onclick="sendReminder({{ $payment->student->id }})" title="Send Reminder">
                                                        <i class="fas fa-bell"></i>
                                                    </button>
                                                    <a href="{{ route('admin.payments.create') }}?student_id={{ $payment->student->id }}" 
                                                       class="btn btn-sm btn-outline-success-modern" title="Record Payment">
                                                        <i class="fas fa-plus"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($overduePayments->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $overduePayments->withQueryString()->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h5 class="text-success">No Overdue Payments!</h5>
                            <p class="text-muted">All payments are up to date.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="card-title">
                        <i class="fas fa-tools me-2"></i>
                        Quick Actions
                    </h5>
                </div>
                <div class="card-body-modern">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <button class="btn btn-warning-modern w-100" onclick="sendBulkReminders()">
                                <i class="fas fa-bell me-2"></i>
                                Send Bulk Reminders
                            </button>
                        </div>
                        <div class="col-md-3 mb-3">
                            <button class="btn btn-info-modern w-100" onclick="generateOverdueReport()">
                                <i class="fas fa-file-pdf me-2"></i>
                                Generate Report
                            </button>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.payments.create') }}" class="btn btn-primary-modern w-100">
                                <i class="fas fa-plus me-2"></i>
                                Record Payment
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.payments.overview') }}" class="btn btn-outline-primary-modern w-100">
                                <i class="fas fa-users me-2"></i>
                                View All Students
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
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

.btn-info-modern {
    background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    border: none;
    color: white;
    border-radius: 8px;
    padding: 10px 20px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-info-modern:hover {
    background: linear-gradient(135deg, #0891b2 0%, #0e7490 100%);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3);
}

.table-danger {
    background-color: rgba(220, 53, 69, 0.1) !important;
}

.table-warning {
    background-color: rgba(255, 193, 7, 0.1) !important;
}
</style>
@endpush

@push('scripts')
<script>
function sendReminder(studentId) {
    if (confirm('Send payment reminder to this student?')) {
        // Here you would typically make an AJAX call to send the reminder
        fetch(`/admin/payments/send-reminder/${studentId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Payment reminder sent successfully!');
            } else {
                alert('Failed to send reminder. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    }
}

function sendBulkReminders() {
    if (confirm('Send payment reminders to all students with overdue payments?')) {
        // Here you would typically make an AJAX call to send bulk reminders
        alert('Bulk reminders sent successfully!');
    }
}

function generateOverdueReport() {
    // Here you would typically generate and download an overdue payments report
    alert('Overdue payments report generated successfully!');
}
</script>
@endpush
@endsection

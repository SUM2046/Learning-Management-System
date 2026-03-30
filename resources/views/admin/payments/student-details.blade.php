@extends('layouts.admin')

@section('title', 'Student Payment Details')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header-modern mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-user me-2"></i>
                    {{ $student->user->name }} - Payment Details
                </h1>
                <p class="page-subtitle">Complete payment history and status</p>
            </div>
            <div>
                <a href="{{ route('admin.payments.overview') }}" class="btn btn-outline-primary-modern me-2">
                    <i class="fas fa-arrow-left me-2"></i>
                    Back to Overview
                </a>
                <a href="{{ route('admin.payments.create') }}?student_id={{ $student->id }}" class="btn btn-primary-modern">
                    <i class="fas fa-plus me-2"></i>
                    Record Payment
                </a>
            </div>
        </div>
    </div>

    <!-- Student Info Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="card-title">
                        <i class="fas fa-user-circle me-2"></i>
                        Student Information
                    </h5>
                </div>
                <div class="card-body-modern">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                @if($student->user->avatar)
                                    <img src="{{ $student->user->avatar_url }}" alt="Avatar" class="rounded-circle mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                                @else
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                                        <i class="fas fa-user fa-2x"></i>
                                    </div>
                                @endif
                                <h5>{{ $student->user->name }}</h5>
                                <p class="text-muted">{{ $student->user->email }}</p>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Contact Information</h6>
                                    <p><strong>Email:</strong> {{ $student->user->email }}</p>
                                    @if($student->user->phone)
                                        <p><strong>Phone:</strong> {{ $student->user->phone }}</p>
                                    @endif
                                    @if($student->user->full_address)
                                        <p><strong>Address:</strong> {{ $student->user->full_address }}</p>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <h6>Enrollment Details</h6>
                                    @foreach($student->studentEnrollments as $enrollment)
                                        <p><strong>{{ $enrollment->degree->name }}:</strong> 
                                           <span class="badge bg-info-modern">{{ ucfirst($enrollment->status) }}</span>
                                        </p>
                                    @endforeach
                                    @foreach($student->studentCourses as $course)
                                        <p><strong>{{ $course->course->title }}:</strong> 
                                           <span class="badge bg-secondary">{{ ucfirst($course->status) }}</span>
                                        </p>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card-modern stats-card">
                <div class="card-body-modern">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-info">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="stats-value text-info">${{ number_format($totalDue, 2) }}</h3>
                            <p class="stats-label">Total Due</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card-modern stats-card">
                <div class="card-body-modern">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="stats-value text-success">${{ number_format($totalPaid, 2) }}</h3>
                            <p class="stats-label">Total Paid</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card-modern stats-card">
                <div class="card-body-modern">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon bg-danger">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="ms-3">
                            <h3 class="stats-value text-danger">${{ number_format($remainingAmount, 2) }}</h3>
                            <p class="stats-label">Remaining</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Progress -->
    @if($totalDue > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="card-title">
                        <i class="fas fa-chart-line me-2"></i>
                        Payment Progress
                    </h5>
                </div>
                <div class="card-body-modern">
                    @php
                        $progressPercentage = $totalDue > 0 ? ($totalPaid / $totalDue) * 100 : 0;
                    @endphp
                    <div class="progress mb-3" style="height: 20px;">
                        <div class="progress-bar bg-success-modern" 
                             style="width: {{ $progressPercentage }}%"
                             role="progressbar">
                            {{ number_format($progressPercentage, 1) }}%
                        </div>
                    </div>
                    <div class="row text-center">
                        <div class="col-md-4">
                            <small class="text-muted">Paid: ${{ number_format($totalPaid, 2) }}</small>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Remaining: ${{ number_format($remainingAmount, 2) }}</small>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Total: ${{ number_format($totalDue, 2) }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Installment Plans -->
    @if($student->studentEnrollments->where('payment_type', 'installment')->count() > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="card-title">
                        <i class="fas fa-calendar-alt me-2"></i>
                        Installment Plans
                    </h5>
                </div>
                <div class="card-body-modern">
                    @foreach($student->studentEnrollments->where('payment_type', 'installment') as $enrollment)
                        <div class="mb-4">
                            <h6 class="fw-bold text-primary-modern">{{ $enrollment->degree->name ?? 'N/A' }}</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Plan:</strong> {{ $enrollment->installmentPlan->name ?? 'N/A' }}</p>
                                    <p class="mb-1"><strong>Total Installments:</strong> {{ $enrollment->installmentPlan->total_installments ?? 'N/A' }}</p>
                                    <p class="mb-1"><strong>Interest Rate:</strong> {{ $enrollment->installmentPlan->interest_rate ?? 0 }}%</p>
                                    <p class="mb-1"><strong>Processing Fee:</strong> ${{ number_format($enrollment->installmentPlan->processing_fee ?? 0, 2) }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Grace Period:</strong> {{ $enrollment->installmentPlan->grace_period_days ?? 0 }} days</p>
                                    <p class="mb-1"><strong>Late Fee:</strong> {{ $enrollment->installmentPlan->late_fee_percentage ?? 0 }}% + ${{ number_format($enrollment->installmentPlan->late_fee_fixed ?? 0, 2) }}</p>
                                    <p class="mb-1"><strong>Total with Interest:</strong> ${{ number_format($enrollment->installmentPlan->calculateTotalWithInterest($enrollment->total_fee), 2) }}</p>
                                    <p class="mb-1"><strong>Per Installment:</strong> ${{ number_format($enrollment->installmentPlan->calculateInstallmentAmount($enrollment->total_fee), 2) }}</p>
                                </div>
                            </div>
                            
                            <!-- Installment Details -->
                            <div class="table-responsive mt-3">
                                <table class="table table-modern table-sm">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Due Date</th>
                                            <th>Amount</th>
                                            <th>Late Fee</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Paid Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($enrollment->installments as $installment)
                                            <tr class="{{ $installment->is_overdue ? 'table-danger' : '' }}">
                                                <td>{{ $installment->installment_number }}</td>
                                                <td>{{ $installment->due_date->format('M d, Y') }}</td>
                                                <td>${{ number_format($installment->amount, 2) }}</td>
                                                <td>${{ number_format($installment->late_fee, 2) }}</td>
                                                <td>${{ number_format($installment->total_amount, 2) }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $installment->status === 'paid' ? 'success' : ($installment->status === 'overdue' ? 'danger' : 'warning') }}-modern">
                                                        {{ ucfirst($installment->status) }}
                                                    </span>
                                                    @if($installment->is_overdue)
                                                        <span class="badge bg-danger-modern ms-1">
                                                            {{ $installment->days_overdue }} days overdue
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>{{ $installment->paid_date ? $installment->paid_date->format('M d, Y') : 'N/A' }}</td>
                                                <td>
                                                    @if($installment->status !== 'paid')
                                                        <a href="{{ route('admin.payments.create') }}?installment_id={{ $installment->id }}" class="btn btn-sm btn-outline-primary-modern">
                                                            <i class="fas fa-plus"></i> Pay
                                                        </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center text-muted">No installments found</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @if(!$loop->last)
                            <hr>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Payment History -->
    <div class="row">
        <div class="col-12">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="card-title">
                        <i class="fas fa-history me-2"></i>
                        Payment History
                    </h5>
                </div>
                <div class="card-body-modern">
                    @if($payments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-modern">
                                <thead>
                                    <tr>
                                        <th>Payment ID</th>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Method</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Reference</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($payments as $payment)
                                        <tr>
                                            <td>
                                                <span class="fw-bold">{{ $payment->payment_id }}</span>
                                            </td>
                                            <td>{{ $payment->payment_date->format('M d, Y') }}</td>
                                            <td>
                                                <span class="badge bg-info-modern">
                                                    {{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="fw-bold text-success">${{ number_format($payment->amount, 2) }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $payment->status_badge_color }}-modern">
                                                    {{ ucfirst($payment->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($payment->reference_number)
                                                    <small class="text-muted">{{ $payment->reference_number }}</small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.payments.show', $payment) }}" 
                                                       class="btn btn-sm btn-outline-primary-modern" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    @if($payment->receipt_path)
                                                        <a href="{{ route('admin.payments.receipt', $payment) }}" 
                                                           class="btn btn-sm btn-outline-success-modern" title="Download Receipt">
                                                            <i class="fas fa-download"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($payments->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $payments->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Payment History</h5>
                            <p class="text-muted">This student hasn't made any payments yet.</p>
                            <a href="{{ route('admin.payments.create') }}?student_id={{ $student->id }}" class="btn btn-primary-modern">
                                <i class="fas fa-plus me-2"></i>
                                Record First Payment
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Enrollment Details -->
    @if($student->studentEnrollments->count() > 0 || $student->studentCourses->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="card-title">
                        <i class="fas fa-graduation-cap me-2"></i>
                        Enrollment Details
                    </h5>
                </div>
                <div class="card-body-modern">
                    <div class="row">
                        @if($student->studentEnrollments->count() > 0)
                        <div class="col-md-6">
                            <h6>Degree Enrollments</h6>
                            @foreach($student->studentEnrollments as $enrollment)
                                <div class="border rounded p-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">{{ $enrollment->degree->name }}</h6>
                                            <small class="text-muted">Batch: {{ $enrollment->batch->batch_id }}</small>
                                        </div>
                                        <span class="badge bg-{{ $enrollment->status_badge_color }}-modern">
                                            {{ ucfirst($enrollment->status) }}
                                        </span>
                                    </div>
                                    <div class="mt-2">
                                        <div class="d-flex justify-content-between">
                                            <span>Total Fee:</span>
                                            <span class="fw-bold">${{ number_format($enrollment->total_fee, 2) }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Paid:</span>
                                            <span class="text-success">${{ number_format($enrollment->paid_amount, 2) }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Remaining:</span>
                                            <span class="text-danger">${{ number_format($enrollment->remaining_amount, 2) }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @endif

                        @if($student->studentCourses->count() > 0)
                        <div class="col-md-6">
                            <h6>Course Enrollments</h6>
                            @foreach($student->studentCourses as $course)
                                <div class="border rounded p-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">{{ $course->course->title }}</h6>
                                            <small class="text-muted">{{ $course->course->course_type }}</small>
                                        </div>
                                        <span class="badge bg-{{ $course->status_badge_color }}-modern">
                                            {{ ucfirst($course->status) }}
                                        </span>
                                    </div>
                                    <div class="mt-2">
                                        <div class="d-flex justify-content-between">
                                            <span>Course Fee:</span>
                                            <span class="fw-bold">${{ number_format($course->course_fee, 2) }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Paid:</span>
                                            <span class="text-success">${{ number_format($course->paid_amount, 2) }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Remaining:</span>
                                            <span class="text-danger">${{ number_format($course->remaining_amount, 2) }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span>Progress:</span>
                                            <span>{{ $course->progress_percentage }}%</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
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

.bg-success-modern {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
}

.progress-bar.bg-success-modern {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
}
</style>
@endpush
@endsection

@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header-modern mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title-modern">
                    <i class="fas fa-eye me-3"></i>Enrollment Details
                </h1>
                <p class="page-subtitle-modern">View enrollment information and payment history</p>
            </div>
            <div>
                <a href="{{ route('admin.enrollments.edit', $enrollment) }}" class="btn btn-outline-secondary btn-modern">
                    <i class="fas fa-edit me-2"></i>Edit Enrollment
                </a>
                <a href="{{ route('admin.enrollments.index') }}" class="btn btn-outline-secondary btn-modern ms-2">
                    <i class="fas fa-arrow-left me-2"></i>Back to Enrollments
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Enrollment Information -->
        <div class="col-lg-8">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Enrollment Information
                    </h5>
                </div>
                <div class="card-body-modern">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Student</label>
                            <div class="d-flex align-items-center">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">{{ $enrollment->student->user->name ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $enrollment->student->student_id ?? 'N/A' }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Status</label>
                            <div>
                                <span class="badge bg-{{ $enrollment->status_badge_color }} px-3 py-2">
                                    <i class="fas fa-{{ $enrollment->status === 'active' ? 'check-circle' : ($enrollment->status === 'pending' ? 'clock' : ($enrollment->status === 'completed' ? 'check' : 'times')) }} me-1"></i>
                                    {{ ucfirst($enrollment->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Batch</label>
                            <div>
                                <span class="badge bg-info px-3 py-2">
                                    <i class="fas fa-users me-1"></i>
                                    {{ $enrollment->batch->batch_id ?? 'N/A' }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Degree</label>
                            <div>
                                <span class="badge bg-primary px-3 py-2">
                                    <i class="fas fa-graduation-cap me-1"></i>
                                    {{ $enrollment->degree->name ?? 'N/A' }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Enrollment Date</label>
                            <div>{{ $enrollment->enrollment_date->format('M d, Y') }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Start Date</label>
                            <div>{{ $enrollment->start_date ? $enrollment->start_date->format('M d, Y') : 'Not set' }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">End Date</label>
                            <div>{{ $enrollment->end_date ? $enrollment->end_date->format('M d, Y') : 'Not set' }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Total Fee</label>
                            <div class="fw-bold text-primary">${{ number_format($enrollment->total_fee, 2) }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Paid Amount</label>
                            <div class="fw-bold text-success">${{ number_format($enrollment->paid_amount, 2) }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Remaining Amount</label>
                            <div class="fw-bold text-{{ $enrollment->remaining_amount > 0 ? 'danger' : 'success' }}">
                                ${{ number_format($enrollment->remaining_amount, 2) }}
                            </div>
                        </div>
                        @if($enrollment->notes)
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Notes</label>
                                <div class="bg-light p-3 rounded">{{ $enrollment->notes }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Courses -->
            @if($enrollment->studentCourses->count() > 0)
                <div class="card-modern mt-4">
                    <div class="card-header-modern">
                        <h5 class="mb-0">
                            <i class="fas fa-book me-2"></i>Enrolled Courses
                        </h5>
                    </div>
                    <div class="card-body-modern">
                        <div class="table-responsive">
                            <table class="table table-modern mb-0">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>Teacher</th>
                                        <th>Status</th>
                                        <th>Fee</th>
                                        <th>Progress</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($enrollment->studentCourses as $studentCourse)
                                        <tr>
                                            <td>
                                                <div class="fw-bold">{{ $studentCourse->course->title }}</div>
                                                <small class="text-muted">{{ Str::limit($studentCourse->course->description, 50) }}</small>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 25px; height: 25px;">
                                                        <i class="fas fa-user text-white" style="font-size: 10px;"></i>
                                                    </div>
                                                    <span>{{ $studentCourse->course->teacher->user->name ?? 'No Teacher' }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $studentCourse->status === 'active' ? 'success' : ($studentCourse->status === 'completed' ? 'primary' : 'secondary') }}">
                                                    {{ ucfirst($studentCourse->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="fw-bold text-primary">${{ number_format($studentCourse->course_fee, 2) }}</div>
                                            </td>
                                            <td>
                                                <div class="progress" style="width: 80px;">
                                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $studentCourse->progress_percentage }}%" aria-valuenow="{{ $studentCourse->progress_percentage }}" aria-valuemin="0" aria-valuemax="100">
                                                        {{ $studentCourse->progress_percentage }}%
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <div class="card-modern mt-4">
                    <div class="card-body-modern text-center py-5">
                        <i class="fas fa-book text-muted mb-3" style="font-size: 3rem;"></i>
                        <h5 class="text-muted">No Courses Enrolled</h5>
                        <p class="text-muted mb-0">This student hasn't enrolled in any courses yet.</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Payment History -->
        <div class="col-lg-4">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="mb-0">
                        <i class="fas fa-credit-card me-2"></i>Payment History
                    </h5>
                </div>
                <div class="card-body-modern">
                    @if($enrollment->payments->count() > 0)
                        @foreach($enrollment->payments as $payment)
                            <div class="border-bottom pb-3 mb-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="fw-bold">{{ $payment->payment_id }}</div>
                                        <small class="text-muted">{{ $payment->payment_date->format('M d, Y') }}</small>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-bold text-success">${{ number_format($payment->amount, 2) }}</div>
                                        <span class="badge bg-{{ $payment->status_badge_color }} badge-sm">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <small class="text-muted">
                                        <i class="fas fa-{{ $payment->payment_method === 'cash' ? 'money-bill' : 'credit-card' }} me-1"></i>
                                        {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                                    </small>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-credit-card fa-2x mb-2"></i>
                            <div>No payments recorded</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

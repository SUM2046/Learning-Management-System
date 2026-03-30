@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="page-header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h1><i class="fas fa-eye"></i> Payment Details</h1>
            <div>
                <a href="{{ route('admin.payments.edit', $payment) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5><i class="fas fa-info-circle"></i> Payment Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Payment ID:</strong><br>
                            <span class="text-primary">{{ $payment->payment_id }}</span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Status:</strong><br>
                            <span class="badge bg-{{ $payment->status === 'completed' ? 'success' : ($payment->status === 'pending' ? 'warning' : 'danger') }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Amount:</strong><br>
                            <span class="text-success font-weight-bold">${{ number_format($payment->amount, 2) }}</span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Total Amount:</strong><br>
                            <span class="text-success font-weight-bold">${{ number_format($payment->total_amount, 2) }}</span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Payment Type:</strong><br>
                            {{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Payment Method:</strong><br>
                            {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Payment Date:</strong><br>
                            {{ $payment->payment_date->format('M d, Y') }}
                        </div>
                        @if($payment->due_date)
                        <div class="col-md-6 mb-3">
                            <strong>Due Date:</strong><br>
                            {{ $payment->due_date->format('M d, Y') }}
                        </div>
                        @endif
                        @if($payment->reference_number)
                        <div class="col-md-6 mb-3">
                            <strong>Reference Number:</strong><br>
                            {{ $payment->reference_number }}
                        </div>
                        @endif
                        @if($payment->transaction_id)
                        <div class="col-md-6 mb-3">
                            <strong>Transaction ID:</strong><br>
                            {{ $payment->transaction_id }}
                        </div>
                        @endif
                        @if($payment->description)
                        <div class="col-12 mb-3">
                            <strong>Description:</strong><br>
                            {{ $payment->description }}
                        </div>
                        @endif
                        @if($payment->notes)
                        <div class="col-12 mb-3">
                            <strong>Notes:</strong><br>
                            {{ $payment->notes }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5><i class="fas fa-user"></i> Student Information</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="avatar-lg mx-auto mb-3">
                            @if($payment->student->user->avatar)
                                <img src="{{ $payment->student->user->avatar_url }}" alt="Avatar" class="rounded-circle" width="80" height="80">
                            @else
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; margin: 0 auto;">
                                    <i class="fas fa-user fa-2x"></i>
                                </div>
                            @endif
                        </div>
                        <h6>{{ $payment->student->user->name }}</h6>
                        <p class="text-muted">{{ $payment->student->user->email }}</p>
                    </div>
                    @if($payment->enrollment)
                    <div class="mt-3">
                        <strong>Enrollment:</strong><br>
                        {{ $payment->enrollment->degree->name ?? 'N/A' }}
                    </div>
                    @endif
                    @if($payment->studentCourse)
                    <div class="mt-3">
                        <strong>Course:</strong><br>
                        {{ $payment->studentCourse->course->title ?? 'N/A' }}
                    </div>
                    @endif
                </div>
            </div>

            @if($payment->receipt_path)
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5><i class="fas fa-file-pdf"></i> Receipt</h5>
                </div>
                <div class="card-body text-center">
                    <a href="{{ route('admin.payments.receipt', $payment) }}" class="btn btn-success btn-lg">
                        <i class="fas fa-download"></i> Download Receipt
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

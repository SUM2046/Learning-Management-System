@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary"><i class="fas fa-money-bill-wave me-2"></i>Payment Details</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('student.payments.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Back to Payments
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="content-card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Payment Information</h5>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Payment ID</dt>
                        <dd class="col-sm-8">{{ $payment->id }}</dd>
                        
                        <dt class="col-sm-4">Description</dt>
                        <dd class="col-sm-8">{{ $payment->description ?? 'N/A' }}</dd>
                        
                        <dt class="col-sm-4">Amount</dt>
                        <dd class="col-sm-8"><strong>${{ number_format($payment->amount, 2) }}</strong></dd>
                        
                        <dt class="col-sm-4">Status</dt>
                        <dd class="col-sm-8">
                            @if($payment->status === 'completed')
                                <span class="badge bg-success">Completed</span>
                            @elseif($payment->status === 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($payment->status === 'failed')
                                <span class="badge bg-danger">Failed</span>
                            @else
                                <span class="badge bg-secondary">{{ ucfirst($payment->status) }}</span>
                            @endif
                        </dd>
                        
                        <dt class="col-sm-4">Payment Method</dt>
                        <dd class="col-sm-8">
                            @if($payment->payment_method === 'stripe')
                                <i class="fab fa-stripe me-1"></i>Stripe
                            @elseif($payment->payment_method === 'bank_transfer')
                                <i class="fas fa-university me-1"></i>Bank Transfer
                            @else
                                {{ ucfirst($payment->payment_method ?? 'N/A') }}
                            @endif
                        </dd>
                        
                        <dt class="col-sm-4">Created At</dt>
                        <dd class="col-sm-8">{{ \Carbon\Carbon::parse($payment->created_at)->format('M d, Y h:i A') }}</dd>
                        
                        @if($payment->payment_date)
                            <dt class="col-sm-4">Payment Date</dt>
                            <dd class="col-sm-8">{{ \Carbon\Carbon::parse($payment->payment_date)->format('M d, Y h:i A') }}</dd>
                        @endif
                        
                        @if($payment->transaction_id)
                            <dt class="col-sm-4">Transaction ID</dt>
                            <dd class="col-sm-8"><code>{{ $payment->transaction_id }}</code></dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

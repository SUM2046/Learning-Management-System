@extends('layouts.admin')

@section('title', 'Payment Management')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h1><i class="fas fa-credit-card"></i> Payment Management</h1>
            <div>
                <a href="{{ route('admin.payments.overview') }}" class="btn btn-info">
                    <i class="fas fa-users"></i> Overview
                </a>
                <a href="{{ route('admin.payments.overdue') }}" class="btn btn-warning">
                    <i class="fas fa-exclamation-triangle"></i> Overdue
                </a>
                <a href="{{ route('admin.payments.statistics') }}" class="btn btn-secondary">
                    <i class="fas fa-chart-bar"></i> Statistics
                </a>
                <a href="{{ route('admin.payments.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> New Payment
                </a>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Search and Filter Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5><i class="fas fa-search"></i> Search & Filter</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.payments.index') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Search payments...">
                        </div>
                        <div class="col-md-2">
                            <label for="status_filter" class="form-label">Status</label>
                            <select class="form-select" id="status_filter" name="status_filter">
                                <option value="">All Status</option>
                                <option value="pending" {{ request('status_filter') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="completed" {{ request('status_filter') === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="failed" {{ request('status_filter') === 'failed' ? 'selected' : '' }}>Failed</option>
                                <option value="refunded" {{ request('status_filter') === 'refunded' ? 'selected' : '' }}>Refunded</option>
                                <option value="cancelled" {{ request('status_filter') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="method_filter" class="form-label">Method</label>
                            <select class="form-select" id="method_filter" name="method_filter">
                                <option value="">All Methods</option>
                                <option value="cash" {{ request('method_filter') === 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="bank_transfer" {{ request('method_filter') === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                <option value="credit_card" {{ request('method_filter') === 'credit_card' ? 'selected' : '' }}>Credit Card</option>
                                <option value="debit_card" {{ request('method_filter') === 'debit_card' ? 'selected' : '' }}>Debit Card</option>
                                <option value="online" {{ request('method_filter') === 'online' ? 'selected' : '' }}>Online</option>
                                <option value="check" {{ request('method_filter') === 'check' ? 'selected' : '' }}>Check</option>
                                <option value="other" {{ request('method_filter') === 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="type_filter" class="form-label">Type</label>
                            <select class="form-select" id="type_filter" name="type_filter">
                                <option value="">All Types</option>
                                <option value="degree_fee" {{ request('type_filter') === 'degree_fee' ? 'selected' : '' }}>Degree Fee</option>
                                <option value="course_fee" {{ request('type_filter') === 'course_fee' ? 'selected' : '' }}>Course Fee</option>
                                <option value="late_fee" {{ request('type_filter') === 'late_fee' ? 'selected' : '' }}>Late Fee</option>
                                <option value="other" {{ request('type_filter') === 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="student_filter" class="form-label">Student</label>
                            <select class="form-select" id="student_filter" name="student_filter">
                                <option value="">All Students</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}" {{ request('student_filter') == $student->id ? 'selected' : '' }}>
                                        {{ $student->user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                                <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5><i class="fas fa-list"></i> Payments List</h5>
                </div>
                <div class="card-body">
                    @if($payments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Student</th>
                                        <th>Type</th>
                                        <th>Method</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Receipt</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($payments as $payment)
                                        <tr>
                                            <td>
                                                <strong>{{ $payment->payment_id }}</strong>
                                            </td>
                                            <td>
                                                <div>
                                                    <strong>{{ $payment->student->user->name ?? 'N/A' }}</strong><br>
                                                    <small class="text-muted">{{ $payment->student->user->email ?? 'N/A' }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">
                                                    {{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                                                </span>
                                            </td>
                                            <td>
                                                <strong class="text-success">${{ number_format($payment->total_amount ?? $payment->amount, 2) }}</strong>
                                            </td>
                                            <td>
                                                @php
                                                    $statusColor = [
                                                        'completed' => 'success',
                                                        'pending' => 'warning',
                                                        'failed' => 'danger',
                                                        'refunded' => 'info',
                                                        'cancelled' => 'secondary'
                                                    ][$payment->status] ?? 'secondary';
                                                @endphp
                                                <span class="badge bg-{{ $statusColor }}">
                                                    {{ ucfirst($payment->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $payment->payment_date->format('M d, Y') }}</td>
                                            <td>
                                                @if($payment->receipt_path)
                                                    <a href="{{ route('admin.payments.receipt', $payment) }}" 
                                                       class="btn btn-sm btn-success" title="Download Receipt">
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('admin.payments.show', $payment) }}" 
                                                       class="btn btn-info" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.payments.edit', $payment) }}" 
                                                       class="btn btn-warning" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST" 
                                                          class="d-inline" onsubmit="return confirm('Are you sure you want to delete this payment?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger" title="Delete">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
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
                                {{ $payments->withQueryString()->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-credit-card fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No payments found</h5>
                            <p class="text-muted">Start by recording your first payment.</p>
                            <a href="{{ route('admin.payments.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Record First Payment
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
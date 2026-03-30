@extends('layouts.admin')

@section('title', 'Pending Payment Approvals')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clock me-2"></i>Pending Payment Approvals
                    </h3>
                    <div class="card-tools">
                        <span class="badge bg-warning">{{ $pendingPayments->total() }} Pending</span>
                    </div>
                </div>
                <div class="card-body">
                    @if($pendingPayments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Payment ID</th>
                                        <th>Student</th>
                                        <th>Course/Degree</th>
                                        <th>Amount</th>
                                        <th>Payment Method</th>
                                        <th>Submitted Date</th>
                                        <th>Slip</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingPayments as $payment)
                                        <tr>
                                            <td>
                                                <strong>{{ $payment->payment_id }}</strong>
                                            </td>
                                            <td>
                                                <div>
                                                    <strong>{{ $payment->student->user->name }}</strong><br>
                                                    <small class="text-muted">{{ $payment->student->user->email }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                @if($payment->enrollment)
                                                    <span class="badge bg-primary">{{ $payment->enrollment->degree->name }}</span>
                                                @elseif($payment->studentCourse)
                                                    <span class="badge bg-info">{{ $payment->studentCourse->course->title }}</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ ucfirst($payment->payment_type) }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <strong>${{ number_format($payment->total_amount, 2) }}</strong>
                                                @if($payment->late_fee > 0)
                                                    <br><small class="text-danger">+ ${{ number_format($payment->late_fee, 2) }} late fee</small>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</span>
                                            </td>
                                            <td>
                                                {{ $payment->created_at->format('M j, Y g:i A') }}
                                            </td>
                                            <td>
                                                @if($payment->slip_path)
                                                    <a href="{{ route('admin.payments.view-slip', $payment) }}" 
                                                       class="btn btn-sm btn-outline-primary" target="_blank">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                @else
                                                    <span class="text-muted">No slip</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <form method="POST" action="{{ route('admin.payments.approve-slip', $payment) }}" 
                                                          style="display: inline-block;" 
                                                          onsubmit="return confirmApproval('{{ $payment->payment_id }}', '{{ $payment->total_amount }}')">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-success">
                                                            <i class="fas fa-check"></i> Approve
                                                        </button>
                                                    </form>
                                                    <button type="button" class="btn btn-sm btn-danger" 
                                                            onclick="showRejectForm({{ $payment->id }}, '{{ $payment->payment_id }}', '{{ $payment->total_amount }}')">
                                                        <i class="fas fa-times"></i> Reject
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $pendingPayments->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h4>No Pending Approvals</h4>
                            <p class="text-muted">All payment slips have been processed.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Auto-refresh every 30 seconds to check for new pending payments
    setInterval(function() {
        if (document.visibilityState === 'visible') {
            location.reload();
        }
    }, 30000);

    // Confirm approval with simple prompt
    function confirmApproval(paymentId, amount) {
        return confirm(`Are you sure you want to approve payment ${paymentId} for $${parseFloat(amount).toFixed(2)}?\n\nThis action cannot be undone.`);
    }

    // Show rejection form with prompt
    function showRejectForm(paymentId, paymentIdStr, amount) {
        const reason = prompt(`Reject Payment ${paymentIdStr} ($${parseFloat(amount).toFixed(2)})\n\nPlease provide a reason for rejection:`);
        
        if (reason === null) {
            // User cancelled
            return;
        }
        
        if (reason.trim() === '') {
            alert('Rejection reason is required.');
            return;
        }
        
        // Create and submit rejection form
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/payments/${paymentId}/reject-slip`;
        form.style.display = 'none';
        
        // Add CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) {
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = csrfToken.getAttribute('content');
            form.appendChild(csrfInput);
        }
        
        // Add rejection reason
        const reasonInput = document.createElement('input');
        reasonInput.type = 'hidden';
        reasonInput.name = 'rejection_reason';
        reasonInput.value = reason.trim();
        form.appendChild(reasonInput);
        
        // Submit form
        document.body.appendChild(form);
        form.submit();
    }

    // Add CSRF token to page if not present
    document.addEventListener('DOMContentLoaded', function() {
        if (!document.querySelector('meta[name="csrf-token"]')) {
            const meta = document.createElement('meta');
            meta.name = 'csrf-token';
            meta.content = '{{ csrf_token() }}';
            document.head.appendChild(meta);
        }
    });
</script>
@endsection

@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary"><i class="fas fa-money-bill-wave me-2"></i>My Payments</h1>
        <!-- Debug button for testing modals -->
        <button type="button" class="btn btn-sm btn-outline-info" onclick="testModal()">
            <i class="fas fa-bug me-1"></i>Test Modal
        </button>
    </div>

    <!-- Payment Stats -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="content-card text-center">
                <div class="card-body">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h3 class="mb-0">${{ number_format($stats['total_paid'] ?? 0, 2) }}</h3>
                    <p class="text-muted mb-0">Total Paid</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="content-card text-center">
                <div class="card-body">
                    <i class="fas fa-exclamation-circle fa-3x text-danger mb-3"></i>
                    <h3 class="mb-0">${{ number_format($stats['total_due'] ?? 0, 2) }}</h3>
                    <p class="text-muted mb-0">Total Due</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="content-card text-center">
                <div class="card-body">
                    <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                    <h3 class="mb-0">{{ $stats['pending_payments'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Pending</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="content-card text-center">
                <div class="card-body">
                    <i class="fas fa-times-circle fa-3x text-danger mb-3"></i>
                    <h3 class="mb-0">{{ $stats['overdue_payments'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Overdue</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Degree Enrollment Payments -->
    @if($enrollmentsWithDue && $enrollmentsWithDue->count() > 0)
        @foreach($enrollmentsWithDue as $enrollment)
            <div class="content-card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-graduation-cap me-2"></i>
                        {{ $enrollment->degree->name ?? 'Degree Enrollment' }} Payment
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Total Fee:</strong> ${{ number_format($enrollment->total_fee, 2) }}
                        </div>
                        <div class="col-md-4">
                            <strong>Paid:</strong> ${{ number_format($enrollment->paid_amount, 2) }}
                        </div>
                        <div class="col-md-4">
                            <strong>Remaining:</strong> <span class="text-danger">${{ number_format($enrollment->remaining_amount, 2) }}</span>
                        </div>
                    </div>
                    
                    @if($enrollment->isInstallmentPlan() && $enrollment->installments->count() > 0)
                        <!-- Installment Plan -->
                        <div class="alert alert-info">
                            <h6 class="alert-heading"><i class="fas fa-calendar-alt me-1"></i>Installment Plan</h6>
                            <p class="mb-2">You have <strong>{{ $enrollment->installments->count() }}</strong> installments to pay.</p>
                        </div>
                        
                        <div class="row">
                            @foreach($enrollment->installments as $installment)
                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3 {{ $installment->is_overdue ? 'border-danger' : '' }}">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="mb-1">Installment #{{ $installment->installment_number }}</h6>
                                                <p class="mb-0 small text-muted">
                                                    Due: {{ $installment->due_date->format('M d, Y') }}
                                                    @if($installment->is_overdue)
                                                        <span class="badge bg-danger ms-2">{{ $installment->days_overdue }} days overdue</span>
                                                    @endif
                                                </p>
                                            </div>
                                            <span class="badge bg-{{ $installment->status === 'paid' ? 'success' : 'warning' }}">
                                                {{ ucfirst($installment->status) }}
                                            </span>
                                        </div>
                                        <div class="mb-2">
                                            <strong>Amount:</strong> ${{ number_format($installment->total_amount, 2) }}
                                            @if($installment->late_fee > 0)
                                                <small class="text-danger">(Late fee: ${{ number_format($installment->late_fee, 2) }})</small>
                                            @endif
                                        </div>
                                        @if($installment->status !== 'paid')
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn btn-sm btn-outline-primary w-100" onclick="openBankPaymentModal('installment', {{ $installment->id }}, {{ $installment->total_amount / 2 }}, {{ $enrollment->id }})">
                                                    <i class="fas fa-upload me-1"></i>Pay Half (Bank Transfer)
                                                </button>
                                                <form action="{{ route('student.enrollments.payment', $enrollment->id) }}" method="POST" class="flex-grow-1">
                                                    @csrf
                                                    <input type="hidden" name="payment_type" value="installment">
                                                    <input type="hidden" name="installment_id" value="{{ $installment->id }}">
                                                    <input type="hidden" name="payment_method" value="stripe">
                                                    <button type="submit" class="btn btn-sm btn-primary w-100">
                                                        <i class="fas fa-credit-card me-1"></i>Pay Online (Stripe)
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <!-- Full Payment Option -->
                        <div class="alert alert-warning">
                            <strong>Full Payment Required:</strong> ${{ number_format($enrollment->remaining_amount, 2) }}
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-primary w-100" onclick="openBankPaymentModal('full', null, {{ $enrollment->remaining_amount }}, {{ $enrollment->id }})">
                                <i class="fas fa-upload me-1"></i>Pay Full (Bank Transfer)
                            </button>
                            {{-- Stripe payment button hidden for now --}}
                            {{-- <form action="{{ route('student.enrollments.payment', $enrollment->id) }}" method="POST" class="flex-grow-1">
                                @csrf
                                <input type="hidden" name="payment_type" value="full">
                                <input type="hidden" name="payment_method" value="stripe">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-credit-card me-1"></i>Pay Full (Stripe)
                                </button>
                            </form> --}}
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    @endif

    <!-- Add Payment Section -->
    @if($stats['total_due'] > 0 && (!$pendingPayments || $pendingPayments->count() == 0) && (!$enrollmentsWithDue || $enrollmentsWithDue->count() == 0))
        <div class="content-card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-plus-circle me-2"></i>Add Payment</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">You have a total due of <strong>${{ number_format($stats['total_due'], 2) }}</strong>. Please contact the administration to make a payment.</p>
                @if($coursesWithPendingPayments && $coursesWithPendingPayments->count() > 0)
                    <div class="alert alert-info">
                        <h6 class="alert-heading"><i class="fas fa-info-circle me-1"></i>Courses with pending payments:</h6>
                        <ul class="mb-0">
                            @foreach($coursesWithPendingPayments as $studentCourse)
                                <li>{{ $studentCourse->course->title ?? 'N/A' }} - 
                                    @if($studentCourse->course_fee > 0)
                                        ${{ number_format($studentCourse->course_fee, 2) }}
                                    @else
                                        <span class="text-success">No fee</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="d-flex gap-2">
                    <a href="tel:+1234567890" class="btn btn-primary">
                        <i class="fas fa-phone me-1"></i>Call Admin
                    </a>
                    <a href="mailto:admin@lms.edu" class="btn btn-outline-primary">
                        <i class="fas fa-envelope me-1"></i>Email Admin
                    </a>
                </div>
            </div>
        </div>
    @endif

    <!-- Pending Payments (Slip Upload) -->
    @if($pendingPayments && $pendingPayments->count() > 0)
        <div class="content-card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-upload me-2"></i>Pending Payments - Upload Slip</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($pendingPayments as $payment)
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6 class="mb-1">{{ $payment->description ?? 'Payment' }}</h6>
                                        <p class="text-muted mb-0 small">Amount: ${{ number_format($payment->amount, 2) }}</p>
                                    </div>
                                                                         @if($payment->status === 'pending_approval')
                                         <span class="badge bg-info">Pending Approval</span>
                                     @elseif($payment->status === 'pending')
                                         <span class="badge bg-warning">Pending</span>
                                     @else
                                         <span class="badge bg-secondary">{{ ucfirst($payment->status) }}</span>
                                     @endif
                                </div>
                                
                                @if($payment->slip_path)
                                    <div class="alert alert-info mb-2">
                                        <i class="fas fa-check-circle me-1"></i>Slip uploaded - Waiting for approval
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewSlip({{ $payment->id }})">
                                            <i class="fas fa-eye me-1"></i>View Slip
                                        </button>
                                        <button class="btn btn-sm btn-outline-info" onclick="uploadSlip({{ $payment->id }})">
                                            <i class="fas fa-upload me-1"></i>Change Slip
                                        </button>
                                    </div>
                                @else
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-primary" onclick="uploadSlip({{ $payment->id }})">
                                            <i class="fas fa-upload me-1"></i>Upload Slip
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- Payment History -->
    <div class="content-card">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="fas fa-history me-2"></i>Payment History</h5>
        </div>
        <div class="card-body">
            @if($payments && $payments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payments as $payment)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($payment->created_at)->format('M d, Y') }}</td>
                                    <td>{{ $payment->description ?? 'Payment' }}</td>
                                    <td><strong>${{ number_format($payment->amount, 2) }}</strong></td>
                                    <td>
                                        @if($payment->payment_method === 'stripe')
                                            <i class="fab fa-stripe me-1"></i>Stripe
                                        @elseif($payment->payment_method === 'bank_transfer')
                                            <i class="fas fa-university me-1"></i>Bank Transfer
                                        @elseif($payment->payment_method === 'online')
                                            <i class="fas fa-globe me-1"></i>Online
                                        @else
                                            {{ ucfirst($payment->payment_method ?? 'N/A') }}
                                        @endif
                                    </td>
                                    <td>
                                        @if($payment->status === 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @elseif($payment->status === 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($payment->status === 'failed')
                                            <span class="badge bg-danger">Failed</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($payment->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('student.payments.show', $payment->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye me-1"></i>View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $payments->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-money-bill-wave fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No payments found.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Upload Slip Modal -->
<div class="modal fade" id="uploadSlipModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Payment Slip</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="uploadSlipForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="slip_file" class="form-label">Select Slip File</label>
                        <input type="file" class="form-control" id="slip_file" name="slip_file" accept=".pdf,.jpg,.jpeg,.png" required>
                        <small class="text-muted">Allowed formats: PDF, JPG, PNG (Max 5MB)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Upload Slip</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bank Payment Modal -->
<div class="modal fade" id="bankPaymentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bank Transfer Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="bankPaymentForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="payment_amount" class="form-label">Payment Amount <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="payment_amount" name="amount" step="0.01" min="0.01" required>
                                </div>
                                <small class="text-muted">Enter the amount you are paying</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="reference_number" class="form-label">Bank Reference Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="reference_number" name="reference_number" required>
                                <small class="text-muted">Enter the bank transaction reference number</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="bank_slip_file" class="form-label">Upload Bank Slip <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="bank_slip_file" name="slip_file" accept=".pdf,.jpg,.jpeg,.png" required>
                        <small class="text-muted">Upload your bank transfer slip (PDF, JPG, PNG - Max 5MB)</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="payment_notes" class="form-label">Additional Notes</label>
                        <textarea class="form-control" id="payment_notes" name="notes" rows="3" placeholder="Any additional information about this payment..."></textarea>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Important:</strong> Your payment will be marked as pending until admin approval. Please ensure all information is accurate.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload me-1"></i>Submit Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Define functions immediately to prevent "not defined" errors
window.openBankPaymentModal = function(paymentType, installmentId, amount, enrollmentId) {
    console.log('openBankPaymentModal called with:', { paymentType, installmentId, amount, enrollmentId });
    try {
        const form = document.getElementById('bankPaymentForm');
        if (!form) {
            alert('Bank payment form not found. Please refresh the page.');
            return;
        }
        
        form.action = `/student/enrollments/${enrollmentId}/payment`;
        
        // Clear any existing hidden fields
        form.querySelectorAll('input[type="hidden"]').forEach(input => {
            if (['payment_type', 'payment_method', 'installment_id'].includes(input.name)) {
                input.remove();
            }
        });
        
        // Set hidden fields
        const paymentTypeInput = document.createElement('input');
        paymentTypeInput.type = 'hidden';
        paymentTypeInput.name = 'payment_type';
        paymentTypeInput.value = paymentType;
        form.appendChild(paymentTypeInput);
        
        const paymentMethodInput = document.createElement('input');
        paymentMethodInput.type = 'hidden';
        paymentMethodInput.name = 'payment_method';
        paymentMethodInput.value = 'bank_transfer';
        form.appendChild(paymentMethodInput);
        
        if (installmentId) {
            const installmentInput = document.createElement('input');
            installmentInput.type = 'hidden';
            installmentInput.name = 'installment_id';
            installmentInput.value = installmentId;
            form.appendChild(installmentInput);
        }
        
        // Set amount field
        const amountField = document.getElementById('payment_amount');
        if (amountField) {
            // Remove max attribute to allow flexible amounts
            amountField.removeAttribute('max');
            amountField.value = amount.toFixed(2);
        }
        
        // Clear other fields
        const refNum = document.getElementById('reference_number');
        const slipFile = document.getElementById('bank_slip_file');
        const notes = document.getElementById('payment_notes');
        if (refNum) refNum.value = '';
        if (slipFile) slipFile.value = '';
        if (notes) notes.value = '';
        
        const modalElement = document.getElementById('bankPaymentModal');
        if (!modalElement) {
            alert('Bank payment modal not found. Please refresh the page.');
            return;
        }
        
        // Use Bootstrap 5 modal if available
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        } else if (typeof $ !== 'undefined' && $.fn.modal) {
            $('#bankPaymentModal').modal('show');
        } else {
            alert('Modal library not found. Please refresh the page.');
        }
    } catch (error) {
        console.error('Error opening bank payment modal:', error);
        alert('Error opening bank payment form. Please refresh the page.');
    }
};

window.openStripePaymentModal = function(paymentType, installmentId, amount, enrollmentId) {
    console.log('openStripePaymentModal called with:', { paymentType, installmentId, amount, enrollmentId });
    
    try {
        if (typeof window.currentPaymentData === 'undefined') {
            window.currentPaymentData = {};
        }
        window.currentPaymentData = {
            paymentType,
            installmentId,
            amount,
            enrollmentId
        };
        
        const container = document.getElementById('stripe-payment-container');
        if (container) {
            container.innerHTML = `
                <div class="text-center mb-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Initializing secure payment...</p>
                </div>
            `;
        }
        
        const payButton = document.getElementById('stripe-pay-button');
        if (payButton) {
            payButton.style.display = 'none';
        }
        
        const modalElement = document.getElementById('stripePaymentModal');
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
            
            if (typeof window.initializeStripePayment === 'function') {
                window.initializeStripePayment();
            }
        } else {
            alert('Modal library not found. Please refresh the page.');
        }
    } catch (error) {
        console.error('Error opening Stripe payment modal:', error);
        alert('Error opening payment form. Please refresh the page.');
    }
};

// Make functions global so they can be called from onclick attributes
window.uploadSlip = function(paymentId) {
    console.log('uploadSlip called with paymentId:', paymentId);
    try {
        const form = document.getElementById('uploadSlipForm');
        console.log('Form found:', form);
        if (!form) {
            console.error('Upload form not found');
            alert('Upload form not found. Please refresh the page.');
            return;
        }
        
        form.action = `/student/payments/${paymentId}/upload-slip`;
        console.log('Form action set to:', form.action);
        
        const modalElement = document.getElementById('uploadSlipModal');
        console.log('Modal element found:', modalElement);
        if (!modalElement) {
            console.error('Modal not found');
            alert('Modal not found. Please refresh the page.');
            return;
        }
        
        // Use Bootstrap 5 modal if available
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            console.log('Using Bootstrap 5 modal');
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
            console.log('Modal show called');
        } else if (typeof $ !== 'undefined' && $.fn.modal) {
            console.log('Using jQuery Bootstrap modal');
            // Fallback to jQuery Bootstrap modal
            $('#uploadSlipModal').modal('show');
        } else {
            console.error('No modal library found');
            alert('Modal library not found. Please refresh the page.');
        }
    } catch (error) {
        console.error('Error opening upload modal:', error);
        alert('Error opening upload form. Please refresh the page.');
    }
};

window.viewSlip = function(paymentId) {
    try {
        window.open(`/student/payments/${paymentId}/view-slip`, '_blank');
    } catch (error) {
        console.error('Error viewing slip:', error);
        alert('Error viewing slip.');
    }
};

// Test function to verify modal functionality
window.testModal = function() {
    console.log('Testing modal functionality...');
    console.log('Bootstrap available:', typeof bootstrap !== 'undefined');
    console.log('jQuery available:', typeof $ !== 'undefined');
    
    const modalElement = document.getElementById('uploadSlipModal');
    console.log('Upload slip modal found:', modalElement);
    
    const bankModalElement = document.getElementById('bankPaymentModal');
    console.log('Bank payment modal found:', bankModalElement);
    
    if (modalElement && typeof bootstrap !== 'undefined') {
        try {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
            console.log('Test modal opened successfully');
        } catch (error) {
            console.error('Error opening test modal:', error);
            alert('Error opening test modal: ' + error.message);
        }
    } else {
        alert('Modal or Bootstrap not available');
    }
};
</script>
@endpush

@push('styles')
<style>
    .table-modern tbody tr:hover {
        background-color: #f8f9fa;
        transition: background-color 0.2s ease;
    }
</style>
@endpush

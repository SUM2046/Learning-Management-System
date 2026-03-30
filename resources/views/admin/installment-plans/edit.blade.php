@extends('layouts.admin')

@section('title', 'Edit Installment Plan')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header-modern mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-edit me-2"></i>Edit Installment Plan
                </h1>
                <p class="page-subtitle">Edit installment payment plan: {{ $installmentPlan->name }}</p>
            </div>
            <div>
                <a href="{{ route('admin.installment-plans.index') }}" class="btn btn-outline-secondary btn-modern">
                    <i class="fas fa-arrow-left me-2"></i>Back to Plans
                </a>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success-modern alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger-modern alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('admin.installment-plans.update', $installmentPlan) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <!-- Basic Information -->
            <div class="col-lg-8">
                <div class="card-modern">
                    <div class="card-header-modern">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>Plan Information
                        </h5>
                    </div>
                    <div class="card-body-modern">
                        <div class="row">
                            <!-- Plan Name -->
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Plan Name *</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $installmentPlan->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="col-md-6 mb-3">
                                <label for="description" class="form-label">Description</label>
                                <input type="text" class="form-control @error('description') is-invalid @enderror" id="description" name="description" value="{{ old('description', $installmentPlan->description) }}">
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Total Installments -->
                            <div class="col-md-6 mb-3">
                                <label for="total_installments" class="form-label">Total Installments *</label>
                                <input type="number" class="form-control @error('total_installments') is-invalid @enderror" id="total_installments" name="total_installments" value="{{ old('total_installments', $installmentPlan->total_installments) }}" min="1" max="60" required>
                                <small class="form-text text-muted">Number of installments (1-60)</small>
                                @error('total_installments')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Interest Rate -->
                            <div class="col-md-6 mb-3">
                                <label for="interest_rate" class="form-label">Interest Rate (%) *</label>
                                <input type="number" class="form-control @error('interest_rate') is-invalid @enderror" id="interest_rate" name="interest_rate" value="{{ old('interest_rate', $installmentPlan->interest_rate) }}" min="0" max="100" step="0.01" required>
                                <small class="form-text text-muted">Annual interest rate (0-100%)</small>
                                @error('interest_rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Processing Fee -->
                            <div class="col-md-6 mb-3">
                                <label for="processing_fee" class="form-label">Processing Fee ($)</label>
                                <input type="number" class="form-control @error('processing_fee') is-invalid @enderror" id="processing_fee" name="processing_fee" value="{{ old('processing_fee', $installmentPlan->processing_fee ?? 0) }}" min="0" step="0.01">
                                <small class="form-text text-muted">One-time processing fee</small>
                                @error('processing_fee')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Interval Days -->
                            <div class="col-md-6 mb-3">
                                <label for="interval_days" class="form-label">Payment Interval (Days) *</label>
                                <input type="number" class="form-control @error('interval_days') is-invalid @enderror" id="interval_days" name="interval_days" value="{{ old('interval_days', $installmentPlan->interval_days) }}" min="1" max="365" required>
                                <small class="form-text text-muted">Days between installments (1-365)</small>
                                @error('interval_days')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Late Fee Settings -->
            <div class="col-lg-4">
                <div class="card-modern">
                    <div class="card-header-modern">
                        <h5 class="mb-0">
                            <i class="fas fa-exclamation-triangle me-2"></i>Late Fee Settings
                        </h5>
                    </div>
                    <div class="card-body-modern">
                        <!-- Late Fee Percentage -->
                        <div class="mb-3">
                            <label for="late_fee_percentage" class="form-label">Late Fee Percentage (%)</label>
                            <input type="number" class="form-control @error('late_fee_percentage') is-invalid @enderror" id="late_fee_percentage" name="late_fee_percentage" value="{{ old('late_fee_percentage', $installmentPlan->late_fee_percentage ?? 0) }}" min="0" max="100" step="0.01">
                            @error('late_fee_percentage')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Fixed Late Fee -->
                        <div class="mb-3">
                            <label for="late_fee_fixed" class="form-label">Fixed Late Fee ($)</label>
                            <input type="number" class="form-control @error('late_fee_fixed') is-invalid @enderror" id="late_fee_fixed" name="late_fee_fixed" value="{{ old('late_fee_fixed', $installmentPlan->late_fee_fixed ?? 0) }}" min="0" step="0.01">
                            @error('late_fee_fixed')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Grace Period -->
                        <div class="mb-3">
                            <label for="grace_period_days" class="form-label">Grace Period (Days)</label>
                            <input type="number" class="form-control @error('grace_period_days') is-invalid @enderror" id="grace_period_days" name="grace_period_days" value="{{ old('grace_period_days', $installmentPlan->grace_period_days ?? 0) }}" min="0" max="30">
                            <small class="form-text text-muted">Days before late fee is applied</small>
                            @error('grace_period_days')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $installmentPlan->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Active Plan
                                </label>
                            </div>
                        </div>

                        <!-- Default Plan -->
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_default" name="is_default" value="1" {{ old('is_default', $installmentPlan->is_default) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_default">
                                    Set as Default Plan
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Preview Section -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card-modern">
                    <div class="card-header-modern">
                        <h5 class="mb-0">
                            <i class="fas fa-calculator me-2"></i>Plan Preview
                        </h5>
                    </div>
                    <div class="card-body-modern">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="text-center">
                                    <h6 class="text-muted">Example: $6,000 Course</h6>
                                    <div id="preview-total" class="h4 text-primary-modern">$6,000.00</div>
                                    <small class="text-muted">Original Amount</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <h6 class="text-muted">Interest Amount</h6>
                                    <div id="preview-interest" class="h4 text-warning-modern">$0.00</div>
                                    <small class="text-muted">Interest Fee</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <h6 class="text-muted">Total with Interest</h6>
                                    <div id="preview-total-interest" class="h4 text-success-modern">$6,000.00</div>
                                    <small class="text-muted">Final Amount</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <h6 class="text-muted">Per Installment</h6>
                                    <div id="preview-installment" class="h4 text-info-modern">$0.00</div>
                                    <small class="text-muted">Monthly Payment</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex justify-content-between">
                    <div>
                        @if($installmentPlan->installments()->exists() || $installmentPlan->studentEnrollments()->exists())
                            <button type="button" class="btn btn-outline-secondary-modern" disabled title="Cannot delete - Plan has active installments or enrollments">
                                <i class="fas fa-trash me-2"></i>Delete Plan
                            </button>
                        @else
                            <form action="{{ route('admin.installment-plans.destroy', $installmentPlan) }}" method="POST" onsubmit="return confirmDelete('{{ $installmentPlan->name }}')" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger-modern">
                                    <i class="fas fa-trash me-2"></i>Delete Plan
                                </button>
                            </form>
                        @endif
                    </div>
                    <div class="d-flex gap-3">
                        <a href="{{ route('admin.installment-plans.index') }}" class="btn btn-outline-secondary btn-modern">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary-modern">
                            <i class="fas fa-save me-2"></i>Update Plan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const totalInstallmentsInput = document.getElementById('total_installments');
    const interestRateInput = document.getElementById('interest_rate');
    const processingFeeInput = document.getElementById('processing_fee');
    
    const previewTotal = document.getElementById('preview-total');
    const previewInterest = document.getElementById('preview-interest');
    const previewTotalInterest = document.getElementById('preview-total-interest');
    const previewInstallment = document.getElementById('preview-installment');
    
    const exampleAmount = 6000;
    
    function updatePreview() {
        const installments = parseInt(totalInstallmentsInput.value) || 1;
        const interestRate = parseFloat(interestRateInput.value) || 0;
        const processingFee = parseFloat(processingFeeInput.value) || 0;
        
        const interestAmount = (exampleAmount * interestRate) / 100;
        const totalWithInterest = exampleAmount + interestAmount + processingFee;
        const installmentAmount = totalWithInterest / installments;
        
        previewTotal.textContent = '$' + exampleAmount.toFixed(2);
        previewInterest.textContent = '$' + interestAmount.toFixed(2);
        previewTotalInterest.textContent = '$' + totalWithInterest.toFixed(2);
        previewInstallment.textContent = '$' + installmentAmount.toFixed(2);
    }
    
    totalInstallmentsInput.addEventListener('input', updatePreview);
    interestRateInput.addEventListener('input', updatePreview);
    processingFeeInput.addEventListener('input', updatePreview);
    
    // Initial calculation
    updatePreview();
});

function confirmDelete(planName) {
    return confirm(`Are you sure you want to delete the installment plan "${planName}"?\n\nThis action cannot be undone.`);
}
</script>
@endsection

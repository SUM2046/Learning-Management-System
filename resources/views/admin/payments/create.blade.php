@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header-modern mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title-modern">
                    <i class="fas fa-plus me-3"></i>Record New Payment
                </h1>
                <p class="page-subtitle-modern">Record a payment for a student</p>
            </div>
            <div>
                <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary btn-modern">
                    <i class="fas fa-arrow-left me-2"></i>Back to Payments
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

    <form action="{{ route('admin.payments.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <!-- Payment Information -->
            <div class="col-lg-8">
                <div class="card-modern">
                    <div class="card-header-modern">
                        <h5 class="mb-0">
                            <i class="fas fa-credit-card me-2"></i>Payment Information
                        </h5>
                    </div>
                    <div class="card-body-modern">
                        <div class="row">
                            <!-- Student Selection -->
                            <div class="col-md-6 mb-3">
                                <label for="student_id" class="form-label">Student *</label>
                                <select class="form-control @error('student_id') is-invalid @enderror" id="student_id" name="student_id" required>
                                    <option value="">Select Student</option>
                                    @foreach($students as $student)
                                        <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                            {{ $student->user->name }} ({{ $student->student_id }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('student_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Payment Type -->
                            <div class="col-md-6 mb-3">
                                <label for="payment_type" class="form-label">Payment Type *</label>
                                <select class="form-control @error('payment_type') is-invalid @enderror" id="payment_type" name="payment_type" required>
                                    <option value="">Select Payment Type</option>
                                    <option value="degree_fee" {{ old('payment_type') == 'degree_fee' ? 'selected' : '' }}>Degree Fee</option>
                                    <option value="course_fee" {{ old('payment_type') == 'course_fee' ? 'selected' : '' }}>Course Fee</option>
                                    <option value="late_fee" {{ old('payment_type') == 'late_fee' ? 'selected' : '' }}>Late Fee</option>
                                    <option value="other" {{ old('payment_type') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('payment_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Payment Method -->
                            <div class="col-md-6 mb-3">
                                <label for="payment_method" class="form-label">Payment Method *</label>
                                <select class="form-control @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method" required>
                                    <option value="">Select Payment Method</option>
                                    <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                    <option value="credit_card" {{ old('payment_method') == 'credit_card' ? 'selected' : '' }}>Credit Card</option>
                                    <option value="debit_card" {{ old('payment_method') == 'debit_card' ? 'selected' : '' }}>Debit Card</option>
                                    <option value="online" {{ old('payment_method') == 'online' ? 'selected' : '' }}>Online Payment</option>
                                    <option value="check" {{ old('payment_method') == 'check' ? 'selected' : '' }}>Check</option>
                                    <option value="other" {{ old('payment_method') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Payment Date -->
                            <div class="col-md-6 mb-3">
                                <label for="payment_date" class="form-label">Payment Date *</label>
                                <input type="date" class="form-control @error('payment_date') is-invalid @enderror" id="payment_date" name="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required>
                                @error('payment_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Amount -->
                            <div class="col-md-6 mb-3">
                                <label for="amount" class="form-label">Amount ($) *</label>
                                <input type="number" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount') }}" min="0.01" step="0.01" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Discount Amount -->
                            <div class="col-md-6 mb-3">
                                <label for="discount_amount" class="form-label">Discount Amount ($)</label>
                                <input type="number" class="form-control @error('discount_amount') is-invalid @enderror" id="discount_amount" name="discount_amount" value="{{ old('discount_amount', 0) }}" min="0" step="0.01">
                                @error('discount_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Late Fee -->
                            <div class="col-md-6 mb-3">
                                <label for="late_fee" class="form-label">Late Fee ($)</label>
                                <input type="number" class="form-control @error('late_fee') is-invalid @enderror" id="late_fee" name="late_fee" value="{{ old('late_fee', 0) }}" min="0" step="0.01">
                                @error('late_fee')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Due Date -->
                            <div class="col-md-6 mb-3">
                                <label for="due_date" class="form-label">Due Date</label>
                                <input type="date" class="form-control @error('due_date') is-invalid @enderror" id="due_date" name="due_date" value="{{ old('due_date') }}">
                                @error('due_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Reference Number -->
                            <div class="col-md-6 mb-3">
                                <label for="reference_number" class="form-label">Reference Number</label>
                                <input type="text" class="form-control @error('reference_number') is-invalid @enderror" id="reference_number" name="reference_number" value="{{ old('reference_number') }}" placeholder="Transaction reference">
                                @error('reference_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Transaction ID -->
                            <div class="col-md-6 mb-3">
                                <label for="transaction_id" class="form-label">Transaction ID</label>
                                <input type="text" class="form-control @error('transaction_id') is-invalid @enderror" id="transaction_id" name="transaction_id" value="{{ old('transaction_id') }}" placeholder="Transaction ID">
                                @error('transaction_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="col-12 mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" placeholder="Payment description...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Notes -->
                            <div class="col-12 mb-3">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2" placeholder="Additional notes...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="col-lg-4">
                <!-- Enrollment/Course Selection -->
                <div class="card-modern">
                    <div class="card-header-modern">
                        <h5 class="mb-0">
                            <i class="fas fa-link me-2"></i>Related Enrollment/Course
                        </h5>
                    </div>
                    <div class="card-body-modern">
                        <!-- Enrollment Selection -->
                        <div class="mb-3">
                            <label for="enrollment_id" class="form-label">Enrollment</label>
                            <select class="form-control @error('enrollment_id') is-invalid @enderror" id="enrollment_id" name="enrollment_id">
                                <option value="">Select Enrollment (Optional)</option>
                                @foreach($enrollments as $enrollment)
                                    <option value="{{ $enrollment->id }}" {{ old('enrollment_id') == $enrollment->id ? 'selected' : '' }}>
                                        {{ $enrollment->student->user->name }} - {{ $enrollment->degree->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('enrollment_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Course Selection -->
                        <div class="mb-3">
                            <label for="student_course_id" class="form-label">Course</label>
                            <select class="form-control @error('student_course_id') is-invalid @enderror" id="student_course_id" name="student_course_id">
                                <option value="">Select Course (Optional)</option>
                                @foreach($studentCourses as $studentCourse)
                                    <option value="{{ $studentCourse->id }}" {{ old('student_course_id') == $studentCourse->id ? 'selected' : '' }}>
                                        {{ $studentCourse->student->user->name }} - {{ $studentCourse->course->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('student_course_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Receipt Upload -->
                <div class="card-modern">
                    <div class="card-header-modern">
                        <h5 class="mb-0">
                            <i class="fas fa-file me-2"></i>Receipt Upload
                        </h5>
                    </div>
                    <div class="card-body-modern">
                        <div class="mb-3">
                            <label for="receipt" class="form-label">Receipt File</label>
                            <input type="file" class="form-control @error('receipt') is-invalid @enderror" id="receipt" name="receipt" accept=".pdf,.jpg,.jpeg,.png">
                            <small class="form-text text-muted">Upload receipt (PDF, JPG, PNG - max 2MB)</small>
                            @error('receipt')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="card-modern">
                    <div class="card-body-modern">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary-modern">
                                <i class="fas fa-save me-2"></i>Record Payment
                            </button>
                            <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary btn-modern">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Calculate total amount
    function calculateTotal() {
        const amount = parseFloat(document.getElementById('amount').value) || 0;
        const discount = parseFloat(document.getElementById('discount_amount').value) || 0;
        const lateFee = parseFloat(document.getElementById('late_fee').value) || 0;
        
        const total = amount + lateFee - discount;
        
        // You can display the total somewhere if needed
        console.log('Total Amount:', total);
    }

    // Add event listeners
    document.getElementById('amount').addEventListener('input', calculateTotal);
    document.getElementById('discount_amount').addEventListener('input', calculateTotal);
    document.getElementById('late_fee').addEventListener('input', calculateTotal);

    // Filter enrollments and courses based on selected student
    const studentSelect = document.getElementById('student_id');
    const enrollmentSelect = document.getElementById('enrollment_id');
    const courseSelect = document.getElementById('student_course_id');

    studentSelect.addEventListener('change', function() {
        const studentId = this.value;
        
        // Filter enrollments
        Array.from(enrollmentSelect.options).forEach(option => {
            if (option.value === '') return;
            const optionStudentId = option.textContent.split(' - ')[0];
            option.style.display = option.textContent.includes(studentId) ? 'block' : 'none';
        });

        // Filter courses
        Array.from(courseSelect.options).forEach(option => {
            if (option.value === '') return;
            const optionStudentId = option.textContent.split(' - ')[0];
            option.style.display = option.textContent.includes(studentId) ? 'block' : 'none';
        });
    });
});
</script>
@endsection

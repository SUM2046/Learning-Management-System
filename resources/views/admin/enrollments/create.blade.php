@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header-modern mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title-modern">
                    <i class="fas fa-plus me-3"></i>Create New Enrollment
                </h1>
                <p class="page-subtitle-modern">Enroll a student in a batch and degree program</p>
            </div>
            <div>
                <a href="{{ route('admin.enrollments.index') }}" class="btn btn-outline-secondary btn-modern">
                    <i class="fas fa-arrow-left me-2"></i>Back to Enrollments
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

    <form action="{{ route('admin.enrollments.store') }}" method="POST" id="enrollment-form">
        @csrf

        <div class="row">
            <!-- Basic Information -->
            <div class="col-lg-8">
                <div class="card-modern">
                    <div class="card-header-modern">
                        <h5 class="mb-0">
                            <i class="fas fa-user me-2"></i>Enrollment Information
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

                            <!-- Batch Selection -->
                            <div class="col-md-6 mb-3">
                                <label for="batch_id" class="form-label">Batch *</label>
                                <select class="form-control @error('batch_id') is-invalid @enderror" id="batch_id" name="batch_id" required>
                                    <option value="">Select Batch</option>
                                    @foreach($batches as $batch)
                                        <option value="{{ $batch->id }}" {{ old('batch_id') == $batch->id ? 'selected' : '' }}>
                                            {{ $batch->batch_id }} - {{ $batch->degree ? $batch->degree->name : 'Standalone Courses' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('batch_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Degree Selection -->
                            <div class="col-md-6 mb-3">
                                <label for="degree_id" class="form-label">Degree *</label>
                                <select class="form-control @error('degree_id') is-invalid @enderror" id="degree_id" name="degree_id" required>
                                    <option value="">Select Degree</option>
                                    @foreach($degrees as $degree)
                                        <option value="{{ $degree->id }}" {{ old('degree_id') == $degree->id ? 'selected' : '' }}>
                                            {{ $degree->name }} ({{ $degree->duration_years }} years) - ${{ number_format($degree->price, 2) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('degree_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Enrollment Date -->
                            <div class="col-md-6 mb-3">
                                <label for="enrollment_date" class="form-label">Enrollment Date *</label>
                                <input type="date" class="form-control @error('enrollment_date') is-invalid @enderror" id="enrollment_date" name="enrollment_date" value="{{ old('enrollment_date', date('Y-m-d')) }}" required>
                                @error('enrollment_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Start Date -->
                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date') }}">
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- End Date -->
                            <div class="col-md-6 mb-3">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" value="{{ old('end_date') }}">
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Total Fee -->
                            <div class="col-md-6 mb-3">
                                <label for="total_fee" class="form-label">Total Fee ($) *</label>
                                <input type="number" class="form-control @error('total_fee') is-invalid @enderror" id="total_fee" name="total_fee" value="{{ old('total_fee') }}" min="0" step="0.01" required>
                                <small class="form-text text-muted">Total fee for the enrollment</small>
                                @error('total_fee')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Payment Type -->
                            <div class="col-md-6 mb-3">
                                <label for="payment_type" class="form-label">Payment Type *</label>
                                <select class="form-control @error('payment_type') is-invalid @enderror" id="payment_type" name="payment_type" required>
                                    <option value="">Select Payment Type</option>
                                    <option value="full" {{ old('payment_type') === 'full' ? 'selected' : '' }}>Full Payment</option>
                                    <option value="installment" {{ old('payment_type') === 'installment' ? 'selected' : '' }}>Installment Plan</option>
                                </select>
                                @error('payment_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Installment Plan (shown when installment is selected) -->
                            <div class="col-md-6 mb-3" id="installment_plan_section" style="display: none;">
                                <label for="installment_plan_id" class="form-label">Installment Plan *</label>
                                <select class="form-control @error('installment_plan_id') is-invalid @enderror" id="installment_plan_id" name="installment_plan_id">
                                    <option value="">Select Installment Plan</option>
                                    @foreach($installmentPlans as $plan)
                                        <option value="{{ $plan->id }}" {{ old('installment_plan_id') == $plan->id ? 'selected' : '' }}>
                                            {{ $plan->name }} - {{ $plan->total_installments }} installments ({{ $plan->interest_rate }}% interest)
                                        </option>
                                    @endforeach
                                </select>
                                @error('installment_plan_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- First Payment Due Date (shown when installment is selected) -->
                            <div class="col-md-6 mb-3" id="first_payment_due_section" style="display: none;">
                                <label for="first_payment_due" class="form-label">First Payment Due Date *</label>
                                <input type="date" class="form-control @error('first_payment_due') is-invalid @enderror" id="first_payment_due" name="first_payment_due" value="{{ old('first_payment_due') }}">
                                @error('first_payment_due')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Late Fee Settings -->
                            <div class="col-md-6 mb-3" id="late_fee_section" style="display: none;">
                                <label for="late_fee_percentage" class="form-label">Late Fee Percentage (%)</label>
                                <input type="number" class="form-control @error('late_fee_percentage') is-invalid @enderror" id="late_fee_percentage" name="late_fee_percentage" value="{{ old('late_fee_percentage', 0) }}" min="0" max="100" step="0.01">
                                @error('late_fee_percentage')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3" id="late_fee_fixed_section" style="display: none;">
                                <label for="late_fee_fixed" class="form-label">Fixed Late Fee ($)</label>
                                <input type="number" class="form-control @error('late_fee_fixed') is-invalid @enderror" id="late_fee_fixed" name="late_fee_fixed" value="{{ old('late_fee_fixed', 0) }}" min="0" step="0.01">
                                @error('late_fee_fixed')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3" id="grace_period_section" style="display: none;">
                                <label for="grace_period_days" class="form-label">Grace Period (Days)</label>
                                <input type="number" class="form-control @error('grace_period_days') is-invalid @enderror" id="grace_period_days" name="grace_period_days" value="{{ old('grace_period_days', 0) }}" min="0">
                                <small class="form-text text-muted">Days before late fee is applied</small>
                                @error('grace_period_days')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Notes -->
                            <div class="col-12 mb-3">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3" placeholder="Additional notes about this enrollment...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course Selection -->
            <div class="col-lg-4">
                <div class="card-modern">
                    <div class="card-header-modern">
                        <h5 class="mb-0">
                            <i class="fas fa-book me-2"></i>Course Selection
                        </h5>
                    </div>
                    <div class="card-body-modern">
                        <!-- Batch Courses -->
                        <div id="batch-courses-section" style="display: none;">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-graduation-cap"></i> Batch Courses
                            </h6>
                            <div id="batch-courses-list" class="mb-3">
                                <!-- Batch courses will be loaded here -->
                            </div>
                        </div>

                        <!-- Additional Courses -->
                        <div class="mt-3">
                            <h6 class="text-success mb-3">
                                <i class="fas fa-plus"></i> Additional Courses
                            </h6>
                            <div class="mb-3">
                                @foreach($courses as $course)
                                    <div class="form-check mb-2">
                                        <input class="form-check-input additional-course-checkbox" type="checkbox" 
                                               name="additional_courses[]" 
                                               value="{{ $course->id }}" 
                                               id="additional_course_{{ $course->id }}" 
                                               {{ in_array($course->id, old('additional_courses', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="additional_course_{{ $course->id }}">
                                            <div class="fw-bold">{{ $course->title }}</div>
                                            <small class="text-muted">
                                                <i class="fas fa-user"></i> {{ $course->teacher->user->name ?? 'No Teacher' }} | 
                                                <i class="fas fa-dollar-sign"></i> ${{ number_format($course->price, 2) }}
                                            </small>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="card-modern">
                    <div class="card-body-modern">
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-info btn-modern" onclick="testCheckboxes()">
                                <i class="fas fa-test-tube me-2"></i>Test Checkboxes
                            </button>
                            <button type="submit" class="btn btn-primary-modern">
                                <i class="fas fa-save me-2"></i>Create Enrollment
                            </button>
                            <a href="{{ route('admin.enrollments.index') }}" class="btn btn-outline-secondary btn-modern">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
/* Ensure checkboxes are clickable */
.form-check-input {
    cursor: pointer !important;
    pointer-events: auto !important;
    z-index: 1 !important;
    position: relative !important;
}

.form-check-label {
    cursor: pointer !important;
    pointer-events: auto !important;
    position: relative !important;
}

.form-check {
    position: relative !important;
    z-index: 1 !important;
}

/* Debug: Highlight checkboxes */
.form-check-input:focus {
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25) !important;
}

/* Ensure form-check containers don't block clicks */
.form-check * {
    pointer-events: auto !important;
}

/* Make sure checkboxes are visible and clickable */
input[type="checkbox"] {
    opacity: 1 !important;
    visibility: visible !important;
    display: inline-block !important;
}
</style>

<script>
function loadBatchCourses() {
    const batchId = document.getElementById('batch_id').value;
    const batchCoursesSection = document.getElementById('batch-courses-section');
    const batchCoursesList = document.getElementById('batch-courses-list');
    
    if (!batchId) {
        batchCoursesSection.style.display = 'none';
        // Show all additional courses when no batch is selected
        showAllAdditionalCourses();
        return;
    }
    
    // Show loading
    batchCoursesList.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading courses...</div>';
    batchCoursesSection.style.display = 'block';
    
    // Fetch batch courses via AJAX
    fetch(`/admin/batches/${batchId}/courses`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Batch courses loaded:', data);
            if (data.courses && data.courses.length > 0) {
                let html = '';
                const batchCourseIds = [];
                
                data.courses.forEach(course => {
                    batchCourseIds.push(course.id);
                    html += `
                        <div class="form-check mb-2">
                            <input class="form-check-input batch-course-checkbox" type="checkbox" 
                                   name="batch_courses[]" 
                                   value="${course.id}" 
                                   id="batch_course_${course.id}" 
                                   checked>
                            <label class="form-check-label" for="batch_course_${course.id}">
                                <div class="fw-bold">${course.title}</div>
                                <small class="text-muted">
                                    <i class="fas fa-user"></i> ${course.teacher ? course.teacher.user.name : 'No Teacher'} | 
                                    <i class="fas fa-dollar-sign"></i> $${parseFloat(course.price).toFixed(2)}
                                </small>
                            </label>
                        </div>
                    `;
                });
                batchCoursesList.innerHTML = html;
                
                // Hide batch courses from additional courses section
                hideBatchCoursesFromAdditional(batchCourseIds);
                
                // Trigger change events for any fee calculations
                setTimeout(() => {
                    const batchCheckboxes = document.querySelectorAll('.batch-course-checkbox');
                    batchCheckboxes.forEach(checkbox => {
                        checkbox.dispatchEvent(new Event('change', { bubbles: true }));
                    });
                }, 100);
            } else {
                batchCoursesList.innerHTML = '<div class="text-center text-muted">No courses assigned to this batch.</div>';
                // Show all additional courses when batch has no courses
                showAllAdditionalCourses();
            }
        })
        .catch(error => {
            console.error('Error loading batch courses:', error);
            batchCoursesList.innerHTML = '<div class="text-center text-danger">Error loading courses: ' + error.message + '</div>';
            // Show all additional courses on error
            showAllAdditionalCourses();
        });
}

function hideBatchCoursesFromAdditional(batchCourseIds) {
    const additionalCourseCheckboxes = document.querySelectorAll('.additional-course-checkbox');
    additionalCourseCheckboxes.forEach(checkbox => {
        const courseId = parseInt(checkbox.value);
        const courseCard = checkbox.closest('.form-check');
        
        if (batchCourseIds.includes(courseId)) {
            courseCard.style.display = 'none';
        } else {
            courseCard.style.display = 'block';
        }
    });
}

function showAllAdditionalCourses() {
    const additionalCourseCheckboxes = document.querySelectorAll('.additional-course-checkbox');
    additionalCourseCheckboxes.forEach(checkbox => {
        const courseCard = checkbox.closest('.form-check');
        courseCard.style.display = 'block';
    });
}

function testCheckboxes() {
    const batchCourses = Array.from(document.querySelectorAll('.batch-course-checkbox:checked')).map(cb => cb.value);
    const additionalCourses = Array.from(document.querySelectorAll('.additional-course-checkbox:checked')).map(cb => cb.value);
    
    alert(`Selected Courses:\nBatch Courses: ${batchCourses.length}\nAdditional Courses: ${additionalCourses.length}\n\nBatch: ${batchCourses.join(', ')}\nAdditional: ${additionalCourses.join(', ')}`);
}

document.addEventListener('DOMContentLoaded', function() {
    // Auto-fill total fee when degree is selected
    const degreeSelect = document.getElementById('degree_id');
    const totalFeeInput = document.getElementById('total_fee');
    
    degreeSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            // Extract price from option text
            const priceMatch = selectedOption.text.match(/\$([\d,]+\.?\d*)/);
            if (priceMatch) {
                const price = priceMatch[1].replace(',', '');
                totalFeeInput.value = price;
            }
        }
    });
    
    // Set start date to enrollment date by default
    const enrollmentDateInput = document.getElementById('enrollment_date');
    const startDateInput = document.getElementById('start_date');
    
    enrollmentDateInput.addEventListener('change', function() {
        if (!startDateInput.value) {
            startDateInput.value = this.value;
        }
    });
    
    // Load batch courses when batch is selected
    const batchSelect = document.getElementById('batch_id');
    batchSelect.addEventListener('change', loadBatchCourses);
    
    // Load batch courses on page load if batch is already selected
    loadBatchCourses();
    
    // Debug: Log all available courses
    console.log('All available courses:', document.querySelectorAll('.additional-course-checkbox').length);
    
    // Add event listeners for checkbox changes
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('additional-course-checkbox') || e.target.classList.contains('batch-course-checkbox')) {
            console.log('Checkbox changed:', e.target.value, e.target.checked);
        }
    });
    
    // Add click event listeners for debugging
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('form-check-input')) {
            console.log('Checkbox clicked:', e.target.value, e.target.checked);
        }
    });
    
    // Force checkbox functionality
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('form-check-label')) {
            const checkbox = e.target.previousElementSibling;
            if (checkbox && checkbox.type === 'checkbox') {
                checkbox.checked = !checkbox.checked;
                console.log('Label clicked, checkbox toggled:', checkbox.value, checkbox.checked);
                checkbox.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }
    });
    
    // Add form submission debugging
    document.getElementById('enrollment-form').addEventListener('submit', function(e) {
        console.log('Form submission started');
        alert('Form is submitting...');
        
        const batchCourses = Array.from(document.querySelectorAll('.batch-course-checkbox:checked')).map(cb => cb.value);
        const additionalCourses = Array.from(document.querySelectorAll('.additional-course-checkbox:checked')).map(cb => cb.value);
        const paymentType = document.getElementById('payment_type').value;
        
        console.log('Form submitting with:');
        console.log('Payment type:', paymentType);
        console.log('Installment plan ID:', document.getElementById('installment_plan_id').value);
        console.log('First payment due:', document.getElementById('first_payment_due').value);
        console.log('Batch courses:', batchCourses);
        console.log('Additional courses:', additionalCourses);
        
        // Remove installment fields if full payment is selected
        if (paymentType === 'full') {
            console.log('Removing installment fields for full payment');
            document.getElementById('installment_plan_id').disabled = true;
            document.getElementById('first_payment_due').disabled = true;
            document.getElementById('late_fee_percentage').disabled = true;
            document.getElementById('late_fee_fixed').disabled = true;
            document.getElementById('grace_period_days').disabled = true;
        }
        
        if (batchCourses.length === 0 && additionalCourses.length === 0) {
            console.log('No courses selected');
        }
    });

    // Handle payment type change
    const paymentTypeSelect = document.getElementById('payment_type');
    const installmentPlanSection = document.getElementById('installment_plan_section');
    const firstPaymentDueSection = document.getElementById('first_payment_due_section');
    const lateFeeSection = document.getElementById('late_fee_section');
    const lateFeeFixedSection = document.getElementById('late_fee_fixed_section');
    const gracePeriodSection = document.getElementById('grace_period_section');

    paymentTypeSelect.addEventListener('change', function() {
        console.log('Payment type changed to:', this.value);
        alert('Payment type changed to: ' + this.value);
        
        if (this.value === 'installment') {
            console.log('Showing installment fields');
            installmentPlanSection.style.display = 'block';
            firstPaymentDueSection.style.display = 'block';
            lateFeeSection.style.display = 'block';
            lateFeeFixedSection.style.display = 'block';
            gracePeriodSection.style.display = 'block';
            
            // Enable installment fields
            document.getElementById('installment_plan_id').disabled = false;
            document.getElementById('first_payment_due').disabled = false;
            document.getElementById('late_fee_percentage').disabled = false;
            document.getElementById('late_fee_fixed').disabled = false;
            document.getElementById('grace_period_days').disabled = false;
            
            // Set first payment due date to enrollment date if not set
            const firstPaymentDueInput = document.getElementById('first_payment_due');
            if (!firstPaymentDueInput.value && enrollmentDateInput.value) {
                firstPaymentDueInput.value = enrollmentDateInput.value;
            }
        } else {
            console.log('Hiding installment fields and clearing values');
            installmentPlanSection.style.display = 'none';
            firstPaymentDueSection.style.display = 'none';
            lateFeeSection.style.display = 'none';
            lateFeeFixedSection.style.display = 'none';
            gracePeriodSection.style.display = 'none';
            
            // Clear and disable installment fields when full payment is selected
            document.getElementById('installment_plan_id').value = '';
            document.getElementById('installment_plan_id').disabled = true;
            document.getElementById('first_payment_due').value = '';
            document.getElementById('first_payment_due').disabled = true;
            document.getElementById('late_fee_percentage').value = '';
            document.getElementById('late_fee_percentage').disabled = true;
            document.getElementById('late_fee_fixed').value = '';
            document.getElementById('late_fee_fixed').disabled = true;
            document.getElementById('grace_period_days').value = '';
            document.getElementById('grace_period_days').disabled = true;
        }
    });

    // Initialize form state
    console.log('Initializing form state, payment type:', paymentTypeSelect.value);
    if (paymentTypeSelect.value === 'installment') {
        console.log('Initializing for installment');
        installmentPlanSection.style.display = 'block';
        firstPaymentDueSection.style.display = 'block';
        lateFeeSection.style.display = 'block';
        lateFeeFixedSection.style.display = 'block';
        gracePeriodSection.style.display = 'block';
        
        // Enable installment fields
        document.getElementById('installment_plan_id').disabled = false;
        document.getElementById('first_payment_due').disabled = false;
        document.getElementById('late_fee_percentage').disabled = false;
        document.getElementById('late_fee_fixed').disabled = false;
        document.getElementById('grace_period_days').disabled = false;
    } else {
        console.log('Initializing for full payment');
        installmentPlanSection.style.display = 'none';
        firstPaymentDueSection.style.display = 'none';
        lateFeeSection.style.display = 'none';
        lateFeeFixedSection.style.display = 'none';
        gracePeriodSection.style.display = 'none';
        
        // Clear and disable installment fields
        document.getElementById('installment_plan_id').value = '';
        document.getElementById('installment_plan_id').disabled = true;
        document.getElementById('first_payment_due').value = '';
        document.getElementById('first_payment_due').disabled = true;
        document.getElementById('late_fee_percentage').value = '';
        document.getElementById('late_fee_percentage').disabled = true;
        document.getElementById('late_fee_fixed').value = '';
        document.getElementById('late_fee_fixed').disabled = true;
        document.getElementById('grace_period_days').value = '';
        document.getElementById('grace_period_days').disabled = true;
    }
});
</script>
@endsection

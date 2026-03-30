@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header-modern mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title-modern">
                    <i class="fas fa-edit me-3"></i>Edit Enrollment
                </h1>
                <p class="page-subtitle-modern">Update enrollment information and course selection</p>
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

    <form action="{{ route('admin.enrollments.update', $enrollment) }}" method="POST" id="enrollment-form">
        @csrf
        @method('PUT')
        
        <div class="row">
            <!-- Basic Information -->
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
                                <label for="student_id" class="form-label">Student <span class="text-danger">*</span></label>
                                <select class="form-select @error('student_id') is-invalid @enderror" id="student_id" name="student_id" required>
                                    <option value="">Select Student</option>
                                    @foreach($students as $student)
                                        <option value="{{ $student->id }}" {{ old('student_id', $enrollment->student_id) == $student->id ? 'selected' : '' }}>
                                            {{ $student->user->name }} ({{ $student->student_id }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('student_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="batch_id" class="form-label">Batch <span class="text-danger">*</span></label>
                                <select class="form-select @error('batch_id') is-invalid @enderror" id="batch_id" name="batch_id" required onchange="loadBatchCourses()">
                                    <option value="">Select Batch</option>
                                    @foreach($batches as $batch)
                                        <option value="{{ $batch->id }}" {{ old('batch_id', $enrollment->batch_id) == $batch->id ? 'selected' : '' }}>
                                            {{ $batch->batch_id }} - {{ $batch->degree->name ?? 'No Degree' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('batch_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="degree_id" class="form-label">Degree <span class="text-danger">*</span></label>
                                <select class="form-select @error('degree_id') is-invalid @enderror" id="degree_id" name="degree_id" required>
                                    <option value="">Select Degree</option>
                                    @foreach($degrees as $degree)
                                        <option value="{{ $degree->id }}" {{ old('degree_id', $enrollment->degree_id) == $degree->id ? 'selected' : '' }}>
                                            {{ $degree->name }} ({{ $degree->duration_years }} Year(s))
                                        </option>
                                    @endforeach
                                </select>
                                @error('degree_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                    <option value="pending" {{ old('status', $enrollment->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="active" {{ old('status', $enrollment->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="completed" {{ old('status', $enrollment->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="suspended" {{ old('status', $enrollment->status) == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                    <option value="cancelled" {{ old('status', $enrollment->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="enrollment_date" class="form-label">Enrollment Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('enrollment_date') is-invalid @enderror" 
                                       id="enrollment_date" name="enrollment_date" 
                                       value="{{ old('enrollment_date', $enrollment->enrollment_date->format('Y-m-d')) }}" required>
                                @error('enrollment_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="total_fee" class="form-label">Total Fee <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('total_fee') is-invalid @enderror" 
                                       id="total_fee" name="total_fee" 
                                       value="{{ old('total_fee', $enrollment->total_fee) }}" required>
                                @error('total_fee')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="paid_amount" class="form-label">Paid Amount</label>
                                <input type="number" step="0.01" class="form-control @error('paid_amount') is-invalid @enderror" 
                                       id="paid_amount" name="paid_amount" 
                                       value="{{ old('paid_amount', $enrollment->paid_amount) }}">
                                @error('paid_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" 
                                          id="notes" name="notes" rows="3">{{ old('notes', $enrollment->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Course Selection -->
                <div class="card-modern mt-4">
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
                            <div id="batch-courses-list" class="row">
                                <!-- Batch courses will be loaded here -->
                            </div>
                        </div>

                        <!-- Additional Courses -->
                        <div class="mt-4">
                            <h6 class="text-success mb-3">
                                <i class="fas fa-plus"></i> Additional Courses
                            </h6>
                            <div class="row">
                                @foreach($courses as $course)
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <div class="form-check">
                                                    <input class="form-check-input additional-course-checkbox" type="checkbox" 
                                                           name="additional_courses[]" 
                                                           value="{{ $course->id }}" 
                                                           id="additional_course_{{ $course->id }}"
                                                           {{ in_array($course->id, old('additional_courses', $enrollment->studentCourses->pluck('course_id')->toArray())) ? 'checked' : '' }}>
                                                    <label class="form-check-label fw-bold" for="additional_course_{{ $course->id }}">
                                                        {{ $course->title }}
                                                    </label>
                                                </div>
                                                <div class="mt-2">
                                                    <small class="text-muted">
                                                        <i class="fas fa-user"></i> {{ $course->teacher->user->name ?? 'No Teacher' }}
                                                    </small><br>
                                                    <small class="text-primary">
                                                        <i class="fas fa-dollar-sign"></i> ${{ number_format($course->price, 2) }}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card-modern">
                    <div class="card-header-modern">
                        <h5 class="mb-0">
                            <i class="fas fa-calculator me-2"></i>Fee Calculation
                        </h5>
                    </div>
                    <div class="card-body-modern">
                        <div class="mb-3">
                            <label class="form-label">Total Fee</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="text" class="form-control" id="calculated_total" readonly>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Paid Amount</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="text" class="form-control" id="calculated_paid" readonly>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Remaining Amount</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="text" class="form-control" id="calculated_remaining" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-modern mt-4">
                    <div class="card-header-modern">
                        <h5 class="mb-0">
                            <i class="fas fa-cogs me-2"></i>Actions
                        </h5>
                    </div>
                    <div class="card-body-modern">
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-info btn-modern" onclick="testCheckboxes()">
                                <i class="fas fa-test-tube me-2"></i>Test Checkboxes
                            </button>
                            <button type="submit" class="btn btn-primary-modern">
                                <i class="fas fa-save me-2"></i>Update Enrollment
                            </button>
                            <a href="{{ route('admin.enrollments.show', $enrollment) }}" class="btn btn-outline-secondary btn-modern">
                                <i class="fas fa-eye me-2"></i>View Details
                            </a>
                            <a href="{{ route('admin.enrollments.index') }}" class="btn btn-outline-secondary btn-modern">
                                <i class="fas fa-arrow-left me-2"></i>Cancel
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
    batchCoursesList.innerHTML = '<div class="col-12"><div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading courses...</div></div>';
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
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <div class="form-check">
                                        <input class="form-check-input batch-course-checkbox" type="checkbox" 
                                               name="batch_courses[]" 
                                               value="${course.id}" 
                                               id="batch_course_${course.id}" 
                                               checked>
                                        <label class="form-check-label fw-bold" for="batch_course_${course.id}">
                                            ${course.title}
                                        </label>
                                    </div>
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            <i class="fas fa-user"></i> ${course.teacher ? course.teacher.user.name : 'No Teacher'}
                                        </small><br>
                                        <small class="text-primary">
                                            <i class="fas fa-dollar-sign"></i> $${parseFloat(course.price).toFixed(2)}
                                        </small>
                                    </div>
                                </div>
                            </div>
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
                batchCoursesList.innerHTML = '<div class="col-12"><div class="text-center text-muted">No courses assigned to this batch.</div></div>';
                // Show all additional courses when batch has no courses
                showAllAdditionalCourses();
            }
        })
        .catch(error => {
            console.error('Error loading batch courses:', error);
            batchCoursesList.innerHTML = '<div class="col-12"><div class="text-center text-danger">Error loading courses: ' + error.message + '</div></div>';
            // Show all additional courses on error
            showAllAdditionalCourses();
        });
}

function hideBatchCoursesFromAdditional(batchCourseIds) {
    const additionalCourseCheckboxes = document.querySelectorAll('.additional-course-checkbox');
    additionalCourseCheckboxes.forEach(checkbox => {
        const courseId = parseInt(checkbox.value);
        const courseCard = checkbox.closest('.col-md-6');
        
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
        const courseCard = checkbox.closest('.col-md-6');
        courseCard.style.display = 'block';
    });
}

function testCheckboxes() {
    const batchCourses = Array.from(document.querySelectorAll('.batch-course-checkbox:checked')).map(cb => cb.value);
    const additionalCourses = Array.from(document.querySelectorAll('.additional-course-checkbox:checked')).map(cb => cb.value);
    
    alert(`Selected Courses:\nBatch Courses: ${batchCourses.length}\nAdditional Courses: ${additionalCourses.length}\n\nBatch: ${batchCourses.join(', ')}\nAdditional: ${additionalCourses.join(', ')}`);
}

// Calculate fees when courses are selected
function calculateFees() {
    let totalFee = parseFloat(document.getElementById('total_fee').value) || 0;
    let paidAmount = parseFloat(document.getElementById('paid_amount').value) || 0;
    
    // Add additional course fees
    const additionalCourses = document.querySelectorAll('.additional-course-checkbox:checked');
    additionalCourses.forEach(checkbox => {
        const courseCard = checkbox.closest('.card');
        const priceText = courseCard.querySelector('.text-primary').textContent;
        const price = parseFloat(priceText.replace('$', '').replace(',', ''));
        if (!isNaN(price)) {
            totalFee += price;
        }
    });
    
    const remaining = totalFee - paidAmount;
    
    document.getElementById('calculated_total').value = totalFee.toFixed(2);
    document.getElementById('calculated_paid').value = paidAmount.toFixed(2);
    document.getElementById('calculated_remaining').value = remaining.toFixed(2);
}

// Add event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Load batch courses on page load if batch is selected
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
        const batchCourses = Array.from(document.querySelectorAll('.batch-course-checkbox:checked')).map(cb => cb.value);
        const additionalCourses = Array.from(document.querySelectorAll('.additional-course-checkbox:checked')).map(cb => cb.value);
        
        console.log('Form submitting with:');
        console.log('Batch courses:', batchCourses);
        console.log('Additional courses:', additionalCourses);
        
        if (batchCourses.length === 0 && additionalCourses.length === 0) {
            console.log('No courses selected');
        }
    });
    
    // Add event listeners for fee calculation
    document.getElementById('total_fee').addEventListener('input', calculateFees);
    document.getElementById('paid_amount').addEventListener('input', calculateFees);
    
    // Add event listeners for course selection
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('additional-course-checkbox') || 
            e.target.classList.contains('batch-course-checkbox')) {
            calculateFees();
        }
    });
    
    // Initial calculation
    calculateFees();
});
</script>
@endsection

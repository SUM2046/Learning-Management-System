@extends('layouts.admin')

@section('title', 'Assign Courses to Batch - ' . $batch->batch_id)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Assign Courses to Batch</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.batches.index') }}">Batches</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.batches.courses.index', $batch) }}">{{ $batch->batch_id }}</a></li>
                        <li class="breadcrumb-item active">Assign Courses</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-plus"></i> Assign Courses to {{ $batch->batch_id }}
                        @if($batch->degree)
                            - {{ $batch->degree->name }}
                        @else
                            - Standalone Courses Only
                        @endif
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.batches.courses.store', $batch) }}" method="POST" id="assign-form">
                        @csrf
                        
                        <!-- Degree Courses Section -->
                        @if($batch->hasDegree() && $degreeCourses->count() > 0)
                            <div class="mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-graduation-cap"></i> Degree Courses ({{ $batch->degree->name }})
                                </h6>
                                <div class="row">
                                    @foreach($degreeCourses as $course)
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="card h-100">
                                                <div class="card-body">
                                                    <div class="form-check">
                                                        <input class="form-check-input course-checkbox" type="checkbox" 
                                                               name="courses[{{ $course->id }}][course_id]" 
                                                               value="{{ $course->id }}" 
                                                               id="course_{{ $course->id }}"
                                                               onchange="toggleCourseDetails({{ $course->id }})">
                                                        <label class="form-check-label fw-bold" for="course_{{ $course->id }}">
                                                            {{ $course->title }}
                                                        </label>
                                                    </div>
                                                    <div class="mt-2">
                                                        <small class="text-muted">
                                                            <i class="fas fa-user"></i> {{ $course->teacher->user->name ?? 'No Teacher' }}
                                                        </small>
                                                    </div>
                                                    
                                                    <div class="mt-2 course-details" id="details_{{ $course->id }}" style="display: none;">
                                                        <input type="hidden" name="courses[{{ $course->id }}][course_type]" value="degree">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" 
                                                                   name="courses[{{ $course->id }}][is_active]" 
                                                                   value="1" checked>
                                                            <label class="form-check-label">Active</label>
                                                        </div>
                                                        <div class="mt-2">
                                                            <label class="form-label small">Notes (Optional)</label>
                                                            <textarea class="form-control form-control-sm" 
                                                                      name="courses[{{ $course->id }}][notes]" 
                                                                      rows="2" 
                                                                      placeholder="Add notes about this course assignment..."></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Standalone Courses Section -->
                        @if($standaloneCourses->count() > 0)
                            <div class="mb-4">
                                <h6 class="text-success mb-3">
                                    <i class="fas fa-book"></i> Standalone Courses
                                </h6>
                                <div class="row">
                                    @foreach($standaloneCourses as $course)
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="card h-100">
                                                <div class="card-body">
                                                    <div class="form-check">
                                                        <input class="form-check-input course-checkbox" type="checkbox" 
                                                               name="courses[{{ $course->id }}][course_id]" 
                                                               value="{{ $course->id }}" 
                                                               id="course_{{ $course->id }}"
                                                               onchange="toggleCourseDetails({{ $course->id }})">
                                                        <label class="form-check-label fw-bold" for="course_{{ $course->id }}">
                                                            {{ $course->title }}
                                                        </label>
                                                    </div>
                                                    <div class="mt-2">
                                                        <small class="text-muted">
                                                            <i class="fas fa-user"></i> {{ $course->teacher->user->name ?? 'No Teacher' }}
                                                        </small>
                                                    </div>
                                                    
                                                    <div class="mt-2 course-details" id="details_{{ $course->id }}" style="display: none;">
                                                        <input type="hidden" name="courses[{{ $course->id }}][course_type]" value="standalone">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" 
                                                                   name="courses[{{ $course->id }}][is_active]" 
                                                                   value="1" checked>
                                                            <label class="form-check-label">Active</label>
                                                        </div>
                                                        <div class="mt-2">
                                                            <label class="form-label small">Notes (Optional)</label>
                                                            <textarea class="form-control form-control-sm" 
                                                                      name="courses[{{ $course->id }}][notes]" 
                                                                      rows="2" 
                                                                      placeholder="Add notes about this course assignment..."></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Other Degree Courses Section -->
                        @if($otherDegreeCourses->count() > 0)
                            <div class="mb-4">
                                <h6 class="text-warning mb-3">
                                    <i class="fas fa-exclamation-triangle"></i> Other Degree Courses
                                    <small class="text-muted">(Courses from other degrees - assign as standalone)</small>
                                </h6>
                                <div class="row">
                                    @foreach($otherDegreeCourses as $course)
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="card h-100">
                                                <div class="card-body">
                                                    <div class="form-check">
                                                        <input class="form-check-input course-checkbox" type="checkbox" 
                                                               name="courses[{{ $course->id }}][course_id]" 
                                                               value="{{ $course->id }}" 
                                                               id="course_{{ $course->id }}"
                                                               onchange="toggleCourseDetails({{ $course->id }})">
                                                        <label class="form-check-label fw-bold" for="course_{{ $course->id }}">
                                                            {{ $course->title }}
                                                        </label>
                                                    </div>
                                                    <div class="mt-2">
                                                        <small class="text-muted">
                                                            <i class="fas fa-user"></i> {{ $course->teacher->user->name ?? 'No Teacher' }}
                                                        </small><br>
                                                        <small class="text-warning">
                                                            <i class="fas fa-graduation-cap"></i> {{ $course->getAssignedDegrees()->first()->name ?? 'Unknown Degree' }}
                                                        </small>
                                                    </div>
                                                    
                                                    <div class="mt-2 course-details" id="details_{{ $course->id }}" style="display: none;">
                                                        <input type="hidden" name="courses[{{ $course->id }}][course_type]" value="standalone">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" 
                                                                   name="courses[{{ $course->id }}][is_active]" 
                                                                   value="1" checked>
                                                            <label class="form-check-label">Active</label>
                                                        </div>
                                                        <div class="mt-2">
                                                            <label class="form-label small">Notes (Optional)</label>
                                                            <textarea class="form-control form-control-sm" 
                                                                      name="courses[{{ $course->id }}][notes]" 
                                                                      rows="2" 
                                                                      placeholder="Add notes about this course assignment..."></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($degreeCourses->count() === 0 && $standaloneCourses->count() === 0 && $otherDegreeCourses->count() === 0)
                            <div class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-info-circle fa-3x mb-3"></i>
                                    <h5>No courses available</h5>
                                    <p>All courses are already assigned to this batch or no courses exist.</p>
                                </div>
                            </div>
                        @endif

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('admin.batches.courses.index', $batch) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                            @if($degreeCourses->count() > 0 || $standaloneCourses->count() > 0 || $otherDegreeCourses->count() > 0)
                                <button type="submit" class="btn btn-primary" id="submit-btn" disabled>
                                    <i class="fas fa-save"></i> Assign Selected Courses
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleCourseDetails(courseId) {
    const checkbox = document.getElementById('course_' + courseId);
    const details = document.getElementById('details_' + courseId);
    
    if (checkbox.checked) {
        details.style.display = 'block';
    } else {
        details.style.display = 'none';
    }
    
    updateSubmitButton();
}

function updateSubmitButton() {
    const checkedBoxes = document.querySelectorAll('.course-checkbox:checked');
    const submitBtn = document.getElementById('submit-btn');
    
    if (checkedBoxes.length > 0) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-save"></i> Assign ' + checkedBoxes.length + ' Course(s)';
    } else {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-save"></i> Assign Selected Courses';
    }
}

// Form submission validation
document.getElementById('assign-form').addEventListener('submit', function(e) {
    const checkedBoxes = document.querySelectorAll('.course-checkbox:checked');
    
    if (checkedBoxes.length === 0) {
        e.preventDefault();
        alert('Please select at least one course to assign.');
        return false;
    }
    
    // Remove hidden inputs for unchecked courses
    const allCheckboxes = document.querySelectorAll('.course-checkbox');
    allCheckboxes.forEach(checkbox => {
        if (!checkbox.checked) {
            const courseId = checkbox.value;
            // Remove all inputs for unchecked courses
            const inputsToRemove = document.querySelectorAll(`input[name*="courses[${courseId}]"], textarea[name*="courses[${courseId}]"]`);
            inputsToRemove.forEach(input => {
                if (input !== checkbox) { // Don't remove the checkbox itself
                    input.remove();
                }
            });
        }
    });
    
    // Show loading state
    const submitBtn = document.getElementById('submit-btn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Assigning...';
    
    // Form will submit normally - validation is handled by Laravel
});
</script>
@endsection

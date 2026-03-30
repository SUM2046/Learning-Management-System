@extends('layouts.admin')

@section('title', 'Schedule Lesson - ' . $timetable->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Schedule Lesson</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.timetables.index') }}">Timetables</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.timetables.show', $timetable) }}">{{ $timetable->name }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.timetables.lessons.index', $timetable) }}">Lessons</a></li>
                        <li class="breadcrumb-item active">Schedule</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Schedule New Lesson</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.timetables.lessons.store', $timetable) }}" method="POST" id="schedule-lesson-form">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="timetable_slot_id" class="form-label">Time Slot <span class="text-danger">*</span></label>
                                    <select class="form-select @error('timetable_slot_id') is-invalid @enderror" 
                                            id="timetable_slot_id" name="timetable_slot_id" required>
                                        <option value="">Select Time Slot</option>
                                        @foreach($slots as $slot)
                                            <option value="{{ $slot->id }}" {{ old('timetable_slot_id') == $slot->id ? 'selected' : '' }}>
                                                {{ $slot->day_of_week }} - {{ $slot->start_time }} to {{ $slot->end_time }} 
                                                ({{ $slot->slot_name ?? 'Unnamed Slot' }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('timetable_slot_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="course_id" class="form-label">Course <span class="text-danger">*</span></label>
                                    <select class="form-select @error('course_id') is-invalid @enderror" 
                                            id="course_id" name="course_id" required>
                                        <option value="">Select Course</option>
                                        @foreach($courses as $course)
                                            <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                                {{ $course->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('course_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="lesson_id" class="form-label">Lesson <span class="text-danger">*</span></label>
                                    <select class="form-select @error('lesson_id') is-invalid @enderror" 
                                            id="lesson_id" name="lesson_id" required>
                                        <option value="">Select Lesson</option>
                                        <!-- Lessons will be loaded via AJAX based on course selection -->
                                    </select>
                                    @error('lesson_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="teacher_id" class="form-label">Teacher <span class="text-danger">*</span></label>
                                    <select class="form-select @error('teacher_id') is-invalid @enderror" 
                                            id="teacher_id" name="teacher_id" required>
                                        <option value="">Select Teacher</option>
                                        @foreach($teachers as $teacher)
                                            <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                                {{ $teacher->user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('teacher_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="room" class="form-label">Room</label>
                                    <input type="text" class="form-control @error('room') is-invalid @enderror" 
                                           id="room" name="room" value="{{ old('room') }}" 
                                           placeholder="e.g., Room 101, Lab A">
                                    @error('room')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="lesson_type" class="form-label">Lesson Type <span class="text-danger">*</span></label>
                                    <select class="form-select @error('lesson_type') is-invalid @enderror" 
                                            id="lesson_type" name="lesson_type" required>
                                        <option value="">Select Type</option>
                                        <option value="lecture" {{ old('lesson_type') == 'lecture' ? 'selected' : '' }}>Lecture</option>
                                        <option value="tutorial" {{ old('lesson_type') == 'tutorial' ? 'selected' : '' }}>Tutorial</option>
                                        <option value="practical" {{ old('lesson_type') == 'practical' ? 'selected' : '' }}>Practical</option>
                                        <option value="lab" {{ old('lesson_type') == 'lab' ? 'selected' : '' }}>Lab</option>
                                        <option value="seminar" {{ old('lesson_type') == 'seminar' ? 'selected' : '' }}>Seminar</option>
                                    </select>
                                    @error('lesson_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="delivery_mode" class="form-label">Delivery Mode <span class="text-danger">*</span></label>
                                    <select class="form-select @error('delivery_mode') is-invalid @enderror" 
                                            id="delivery_mode" name="delivery_mode" required>
                                        <option value="">Select Delivery Mode</option>
                                        <option value="physical" {{ old('delivery_mode') == 'physical' ? 'selected' : '' }}>
                                            <i class="fas fa-building"></i> Physical (In-Person)
                                        </option>
                                        <option value="online" {{ old('delivery_mode') == 'online' ? 'selected' : '' }}>
                                            <i class="fas fa-video"></i> Online (Virtual)
                                        </option>
                                        <option value="hybrid" {{ old('delivery_mode') == 'hybrid' ? 'selected' : '' }}>
                                            <i class="fas fa-users"></i> Hybrid (Mixed)
                                        </option>
                                    </select>
                                    @error('delivery_mode')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        <strong>Physical:</strong> Classroom-based learning<br>
                                        <strong>Online:</strong> Virtual/remote learning<br>
                                        <strong>Hybrid:</strong> Combination of both modes
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="max_students" class="form-label">Max Students</label>
                                    <input type="number" class="form-control @error('max_students') is-invalid @enderror" 
                                           id="max_students" name="max_students" value="{{ old('max_students') }}" 
                                           min="1" placeholder="Maximum number of students">
                                    @error('max_students')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3" placeholder="Additional notes about this lesson">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.timetables.lessons.index', $timetable) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                            <div>
                                <button type="button" class="btn btn-info me-2" onclick="testJavaScript()">
                                    <i class="fas fa-bug"></i> Test JavaScript
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Schedule Lesson
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing schedule lesson form...');
    
    // Check if form exists
    const form = document.getElementById('schedule-lesson-form');
    if (!form) {
        console.error('Form with ID "schedule-lesson-form" not found!');
        return;
    }
    console.log('Form found:', form);
    
    // Check if required elements exist
    const lessonSelect = document.getElementById('lesson_id');
    const courseSelect = document.getElementById('course_id');
    const teacherSelect = document.getElementById('teacher_id');
    const lessonTypeSelect = document.getElementById('lesson_type');
    const deliveryModeSelect = document.getElementById('delivery_mode');
    
    console.log('Elements found:', {
        lessonSelect: !!lessonSelect,
        courseSelect: !!courseSelect,
        teacherSelect: !!teacherSelect,
        lessonTypeSelect: !!lessonTypeSelect,
        deliveryModeSelect: !!deliveryModeSelect
    });
    
    // Load lessons when course is selected
    if (courseSelect) {
        courseSelect.addEventListener('change', function() {
            const courseId = this.value;
            console.log('Course changed to:', courseId);
            
            if (lessonSelect) {
                // Clear existing options
                lessonSelect.innerHTML = '<option value="">Loading lessons...</option>';
                lessonSelect.disabled = true;
                
                if (courseId) {
                    // Fetch lessons for the selected course
                    const timetableId = {{ $timetable->id }};
                    console.log('Loading lessons for course:', courseId, 'timetable:', timetableId);
                    
                    fetch(`/admin/lessons/course-lessons/${courseId}?timetable_id=${timetableId}`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => {
                        console.log('Response status:', response.status);
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('Lessons data received:', data);
                        // Clear loading option
                        lessonSelect.innerHTML = '<option value="">Select Lesson</option>';
                        
                        if (data.length === 0) {
                            const option = document.createElement('option');
                            option.value = '';
                            option.textContent = 'No lessons available for this course';
                            option.disabled = true;
                            lessonSelect.appendChild(option);
                            console.log('No lessons found for course:', courseId);
                        } else {
                            data.forEach(lesson => {
                                const option = document.createElement('option');
                                option.value = lesson.id;
                                option.textContent = lesson.title;
                                lessonSelect.appendChild(option);
                            });
                            console.log('Loaded', data.length, 'lessons for course:', courseId);
                        }
                        lessonSelect.disabled = false;
                    })
                    .catch(error => {
                        console.error('Error loading lessons:', error);
                        // Show user-friendly error message
                        lessonSelect.innerHTML = '<option value="">Error loading lessons</option>';
                        lessonSelect.disabled = true;
                        
                        // Show alert to user
                        alert('Failed to load lessons. Please check the console for details or contact support if the problem persists.');
                    });
                } else {
                    // No course selected
                    lessonSelect.innerHTML = '<option value="">Select Lesson</option>';
                    lessonSelect.disabled = true;
                }
            }
        });
    }
    
    // Form validation
    form.addEventListener('submit', function(e) {
        console.log('Form submit event triggered');
        
        const lessonId = lessonSelect ? lessonSelect.value : '';
        const courseId = courseSelect ? courseSelect.value : '';
        const teacherId = teacherSelect ? teacherSelect.value : '';
        const lessonType = lessonTypeSelect ? lessonTypeSelect.value : '';
        const deliveryMode = deliveryModeSelect ? deliveryModeSelect.value : '';
        
        console.log('Form submission - Course ID:', courseId, 'Lesson ID:', lessonId, 'Teacher ID:', teacherId, 'Lesson Type:', lessonType, 'Delivery Mode:', deliveryMode);
        
        if (!lessonId) {
            e.preventDefault();
            alert('Please select a lesson before scheduling.');
            console.log('Form submission prevented - no lesson selected');
            return false;
        }
        
        if (!courseId) {
            e.preventDefault();
            alert('Please select a course before scheduling.');
            console.log('Form submission prevented - no course selected');
            return false;
        }
        
        if (!teacherId) {
            e.preventDefault();
            alert('Please select a teacher before scheduling.');
            console.log('Form submission prevented - no teacher selected');
            return false;
        }
        
        if (!lessonType) {
            e.preventDefault();
            alert('Please select a lesson type before scheduling.');
            console.log('Form submission prevented - no lesson type selected');
            return false;
        }
        
        if (!deliveryMode) {
            e.preventDefault();
            alert('Please select a delivery mode before scheduling.');
            console.log('Form submission prevented - no delivery mode selected');
            return false;
        }
        
        console.log('Form submission allowed - all fields validated');
        alert('Form is being submitted...');
    });
    
    // Add click listener to submit button for debugging
    const submitButton = form.querySelector('button[type="submit"]');
    if (submitButton) {
        submitButton.addEventListener('click', function(e) {
            console.log('Submit button clicked');
            console.log('Button type:', this.type);
            console.log('Form action:', form.action);
            console.log('Form method:', form.method);
            
            // Force form submission if all fields are valid
            const lessonId = lessonSelect ? lessonSelect.value : '';
            const courseId = courseSelect ? courseSelect.value : '';
            const teacherId = teacherSelect ? teacherSelect.value : '';
            const lessonType = lessonTypeSelect ? lessonTypeSelect.value : '';
            const deliveryMode = deliveryModeSelect ? deliveryModeSelect.value : '';
            const slotId = slotSelect ? slotSelect.value : '';
            
            console.log('Field values:', {
                lessonId, courseId, teacherId, lessonType, deliveryMode, slotId
            });
            
            if (lessonId && courseId && teacherId && lessonType && deliveryMode && slotId) {
                console.log('All fields valid, allowing form submission...');
                // Don't prevent default - let the form submit naturally
            } else {
                console.log('Some fields missing, preventing submission');
                e.preventDefault();
                alert('Please fill all required fields before submitting.');
            }
        });
    }
    
    console.log('Schedule lesson form initialized successfully');
});
</script>
@endsection

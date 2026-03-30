@extends('layouts.admin')

@section('title', 'Edit Lesson')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">
                        <i class="fas fa-edit"></i> Edit Lesson
                    </h3>
                    <div>
                        <a href="{{ route('admin.timetables.lessons.index', $timetable) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Lessons
                        </a>
                        <a href="{{ route('admin.timetables.lessons.show', [$timetable, $lesson]) }}" class="btn btn-info">
                            <i class="fas fa-eye"></i> View Lesson
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.timetables.lessons.update', [$timetable, $lesson]) }}" method="POST" id="edit-lesson-form">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="timetable_slot_id" class="form-label">Time Slot <span class="text-danger">*</span></label>
                                    <select name="timetable_slot_id" id="timetable_slot_id" class="form-select @error('timetable_slot_id') is-invalid @enderror" required>
                                        <option value="">Select Time Slot</option>
                                        @foreach($slots as $slot)
                                            <option value="{{ $slot->id }}" 
                                                {{ old('timetable_slot_id', $lesson->timetable_slot_id) == $slot->id ? 'selected' : '' }}>
                                                {{ $slot->day_of_week }} - {{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }} to {{ \Carbon\Carbon::parse($slot->end_time)->format('H:i') }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('timetable_slot_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="course_id" class="form-label">Course <span class="text-danger">*</span></label>
                                    <select name="course_id" id="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                                        <option value="">Select Course</option>
                                        @foreach($courses as $course)
                                            <option value="{{ $course->id }}" 
                                                {{ old('course_id', $lesson->course_id) == $course->id ? 'selected' : '' }}>
                                                {{ $course->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('course_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="lesson_id" class="form-label">Lesson <span class="text-danger">*</span></label>
                                    <select name="lesson_id" id="lesson_id" class="form-select @error('lesson_id') is-invalid @enderror" required>
                                        <option value="">Select Lesson</option>
                                        @if($lesson->lesson)
                                            <option value="{{ $lesson->lesson->id }}" selected>{{ $lesson->lesson->title }}</option>
                                        @endif
                                    </select>
                                    @error('lesson_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="teacher_id" class="form-label">Teacher <span class="text-danger">*</span></label>
                                    <select name="teacher_id" id="teacher_id" class="form-select @error('teacher_id') is-invalid @enderror" required>
                                        <option value="">Select Teacher</option>
                                        @foreach($teachers as $teacher)
                                            <option value="{{ $teacher->id }}" 
                                                {{ old('teacher_id', $lesson->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                                {{ $teacher->user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('teacher_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="lesson_type" class="form-label">Lesson Type <span class="text-danger">*</span></label>
                                    <select name="lesson_type" id="lesson_type" class="form-select @error('lesson_type') is-invalid @enderror" required>
                                        <option value="">Select Lesson Type</option>
                                        <option value="lecture" {{ old('lesson_type', $lesson->lesson_type) == 'lecture' ? 'selected' : '' }}>
                                            <i class="fas fa-chalkboard-teacher"></i> Lecture
                                        </option>
                                        <option value="lab" {{ old('lesson_type', $lesson->lesson_type) == 'lab' ? 'selected' : '' }}>
                                            <i class="fas fa-flask"></i> Lab
                                        </option>
                                        <option value="tutorial" {{ old('lesson_type', $lesson->lesson_type) == 'tutorial' ? 'selected' : '' }}>
                                            <i class="fas fa-users"></i> Tutorial
                                        </option>
                                        <option value="seminar" {{ old('lesson_type', $lesson->lesson_type) == 'seminar' ? 'selected' : '' }}>
                                            <i class="fas fa-comments"></i> Seminar
                                        </option>
                                        <option value="exam" {{ old('lesson_type', $lesson->lesson_type) == 'exam' ? 'selected' : '' }}>
                                            <i class="fas fa-file-alt"></i> Exam
                                        </option>
                                        <option value="practical" {{ old('lesson_type', $lesson->lesson_type) == 'practical' ? 'selected' : '' }}>
                                            <i class="fas fa-tools"></i> Practical
                                        </option>
                                    </select>
                                    @error('lesson_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="delivery_mode" class="form-label">Delivery Mode <span class="text-danger">*</span></label>
                                    <select name="delivery_mode" id="delivery_mode" class="form-select @error('delivery_mode') is-invalid @enderror" required>
                                        <option value="">Select Delivery Mode</option>
                                        <option value="physical" {{ old('delivery_mode', $lesson->delivery_mode) == 'physical' ? 'selected' : '' }}>
                                            <i class="fas fa-building"></i> Physical
                                        </option>
                                        <option value="online" {{ old('delivery_mode', $lesson->delivery_mode) == 'online' ? 'selected' : '' }}>
                                            <i class="fas fa-video"></i> Online
                                        </option>
                                        <option value="hybrid" {{ old('delivery_mode', $lesson->delivery_mode) == 'hybrid' ? 'selected' : '' }}>
                                            <i class="fas fa-exchange-alt"></i> Hybrid
                                        </option>
                                    </select>
                                    <small class="form-text text-muted">
                                        <i class="fas fa-info-circle"></i> Choose how the lesson will be delivered
                                    </small>
                                    @error('delivery_mode')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="room" class="form-label">Room</label>
                                    <input type="text" name="room" id="room" class="form-control @error('room') is-invalid @enderror" 
                                           value="{{ old('room', $lesson->room) }}" placeholder="e.g., Room 101, Lab A">
                                    @error('room')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="max_students" class="form-label">Max Students</label>
                                    <input type="number" name="max_students" id="max_students" class="form-control @error('max_students') is-invalid @enderror" 
                                           value="{{ old('max_students', $lesson->max_students) }}" min="1" placeholder="e.g., 30">
                                    @error('max_students')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="form-group mb-3">
                                    <label for="notes" class="form-label">Notes</label>
                                    <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" 
                                              rows="3" placeholder="Additional notes about this lesson">{{ old('notes', $lesson->notes) }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('admin.timetables.lessons.index', $timetable) }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Update Lesson
                                    </button>
                                </div>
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
    const courseSelect = document.getElementById('course_id');
    const lessonSelect = document.getElementById('lesson_id');
    const timetableId = {{ $timetable->id }};

    // Load lessons when course changes
    courseSelect.addEventListener('change', function() {
        const courseId = this.value;
        
        if (!courseId) {
            lessonSelect.innerHTML = '<option value="">Select Lesson</option>';
            return;
        }

        // Show loading state
        lessonSelect.innerHTML = '<option value="">Loading lessons...</option>';
        lessonSelect.disabled = true;

        // Fetch lessons for the selected course
        fetch(`/admin/lessons/course-lessons/${courseId}?timetable_id=${timetableId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            lessonSelect.innerHTML = '<option value="">Select Lesson</option>';
            
            if (data.lessons && data.lessons.length > 0) {
                data.lessons.forEach(lesson => {
                    const option = document.createElement('option');
                    option.value = lesson.id;
                    option.textContent = lesson.title;
                    lessonSelect.appendChild(option);
                });
            } else {
                const option = document.createElement('option');
                option.value = '';
                option.textContent = 'No lessons available for this course';
                lessonSelect.appendChild(option);
            }
        })
        .catch(error => {
            console.error('Error loading lessons:', error);
            lessonSelect.innerHTML = '<option value="">Error loading lessons</option>';
        })
        .finally(() => {
            lessonSelect.disabled = false;
        });
    });
});
</script>
@endsection

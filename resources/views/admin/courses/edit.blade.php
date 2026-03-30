@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header">
                    <h4>Edit Course</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.courses.update', $course) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title">Course Title</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $course->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="teacher_id">Teacher</label>
                                    <select class="form-control @error('teacher_id') is-invalid @enderror" id="teacher_id" name="teacher_id" required>
                                        <option value="">Select Teacher</option>
                                        @foreach($teachers as $teacher)
                                            <option value="{{ $teacher->id }}" {{ old('teacher_id', $course->teacher_id) == $teacher->id ? 'selected' : '' }}>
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
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" required>{{ old('description', $course->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="course_type">Course Type</label>
                                    <select class="form-control @error('course_type') is-invalid @enderror" id="course_type" name="course_type" required>
                                        <option value="standalone" {{ old('course_type', $course->course_type) == 'standalone' ? 'selected' : '' }}>Standalone Course</option>
                                        <option value="degree" {{ old('course_type', $course->course_type) == 'degree' ? 'selected' : '' }}>Degree Course</option>
                                    </select>
                                    <small class="form-text text-muted">
                                        <strong>Standalone:</strong> Individual course with its own price<br>
                                        <strong>Degree:</strong> Course that's part of a degree program (no individual price)
                                    </small>
                                    @error('course_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="credits">Course Credits</label>
                                    <input type="number" class="form-control @error('credits') is-invalid @enderror" id="credits" name="credits" value="{{ old('credits', $course->credits) }}" min="1" max="100">
                                    <small class="form-text text-muted">Number of course credits (1-100)</small>
                                    @error('credits')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="gpa_credits">GPA Credits</label>
                                    <input type="number" class="form-control @error('gpa_credits') is-invalid @enderror" id="gpa_credits" name="gpa_credits" value="{{ old('gpa_credits', $course->gpa_credits) }}" step="0.01" min="0" max="4">
                                    <small class="form-text text-muted">GPA value (0.00-4.00)</small>
                                    @error('gpa_credits')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group" id="individual_price_group">
                                    <label for="individual_price">Individual Price ($)</label>
                                    <input type="number" class="form-control @error('individual_price') is-invalid @enderror" id="individual_price" name="individual_price" value="{{ old('individual_price', $course->individual_price) }}" step="0.01" min="0">
                                    <small class="form-text text-muted">Only required for standalone courses</small>
                                    @error('individual_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="draft" {{ old('status', $course->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="published" {{ old('status', $course->status) == 'published' ? 'selected' : '' }}>Published</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="thumbnail">Thumbnail</label>
                                    <input type="file" class="form-control @error('thumbnail') is-invalid @enderror" id="thumbnail" name="thumbnail" accept="image/*">
                                    @if($course->thumbnail)
                                        <small class="form-text text-muted">Current: {{ $course->thumbnail }}</small>
                                    @endif
                                    @error('thumbnail')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Course</button>
                        <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const courseTypeSelect = document.getElementById('course_type');
    const individualPriceGroup = document.getElementById('individual_price_group');
    const individualPriceInput = document.getElementById('individual_price');

    function togglePriceField() {
        if (courseTypeSelect.value === 'standalone') {
            individualPriceGroup.style.display = 'block';
            individualPriceInput.required = true;
        } else {
            individualPriceGroup.style.display = 'none';
            individualPriceInput.required = false;
            individualPriceInput.value = '';
        }
    }

    // Initial state
    togglePriceField();

    // Listen for changes
    courseTypeSelect.addEventListener('change', togglePriceField);
});
</script>
@endsection

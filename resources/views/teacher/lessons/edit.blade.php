@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-edit me-2"></i>Edit Lesson</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('teacher.lessons.update', $lesson) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="module_id">Module</label>
                                    <select class="form-control @error('module_id') is-invalid @enderror" id="module_id" name="module_id" required>
                                        <option value="">Select Module</option>
                                        @foreach($modules as $module)
                                            <option value="{{ $module->id }}" {{ old('module_id', $lesson->module_id) == $module->id ? 'selected' : '' }}>
                                                {{ $module->title }} - {{ $module->course->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Only modules from your assigned courses are shown</small>
                                    @error('module_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="type">Lesson Type</label>
                                    <select class="form-control @error('type') is-invalid @enderror" id="type" name="type" required>
                                        <option value="text" {{ old('type', $lesson->type) == 'text' ? 'selected' : '' }}>Text Lesson</option>
                                        <option value="video" {{ old('type', $lesson->type) == 'video' ? 'selected' : '' }}>Video Lesson</option>
                                        <option value="lecture" {{ old('type', $lesson->type) == 'lecture' ? 'selected' : '' }}>Lecture</option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="title">Lesson Title</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $lesson->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="content">Content</label>
                            <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="6">{{ old('content', $lesson->content) }}</textarea>
                            <small class="form-text text-muted">Enter the lesson content, instructions, or description</small>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group" id="video_url_group" style="display: none;">
                                    <label for="video_url">Video URL</label>
                                    <input type="url" class="form-control @error('video_url') is-invalid @enderror" id="video_url" name="video_url" value="{{ old('video_url', $lesson->video_url) }}">
                                    <small class="form-text text-muted">YouTube, Vimeo, or direct video URL</small>
                                    @error('video_url')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="order">Order</label>
                                    <input type="number" class="form-control @error('order') is-invalid @enderror" id="order" name="order" value="{{ old('order', $lesson->order) }}" min="0" required>
                                    <small class="form-text text-muted">Order within the module</small>
                                    @error('order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="duration_minutes">Duration (Minutes)</label>
                                    <input type="number" class="form-control @error('duration_minutes') is-invalid @enderror" id="duration_minutes" name="duration_minutes" value="{{ old('duration_minutes', $lesson->duration_minutes) }}" min="0">
                                    <small class="form-text text-muted">Estimated duration in minutes</small>
                                    @error('duration_minutes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="lecture_time">Lecture Time</label>
                                    <input type="time" class="form-control @error('lecture_time') is-invalid @enderror" id="lecture_time" name="lecture_time" value="{{ old('lecture_time', $lesson->lecture_time) }}">
                                    <small class="form-text text-muted">Scheduled lecture time (HH:MM)</small>
                                    @error('lecture_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group" id="file_path_group">
                            <label for="pdf_file">Upload PDF File</label>
                            <input type="file" class="form-control @error('pdf_file') is-invalid @enderror" id="pdf_file" name="pdf_file" accept=".pdf">
                            @if($lesson->file_path)
                                <small class="form-text text-muted">Current file: {{ basename($lesson->file_path) }}</small>
                            @endif
                            <small class="form-text text-muted">Upload PDF file for lesson content (max 10MB)</small>
                            @error('pdf_file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Lesson
                        </button>
                        <a href="{{ route('teacher.lessons.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('type');
    const videoUrlGroup = document.getElementById('video_url_group');
    const filePathGroup = document.getElementById('file_path_group');

    function toggleFields() {
        if (typeSelect.value === 'video') {
            videoUrlGroup.style.display = 'block';
        } else {
            videoUrlGroup.style.display = 'none';
        }
        // PDF upload is always available for all lesson types
    }

    // Initial state
    toggleFields();

    // Listen for changes
    typeSelect.addEventListener('change', toggleFields);
});
</script>
@endsection

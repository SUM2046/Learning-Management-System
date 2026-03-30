@extends('layouts.teacher')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4><i class="fas fa-eye me-2"></i>Lesson Details</h4>
                        <div>
                            <a href="{{ route('teacher.lessons.edit', $lesson) }}" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-edit me-1"></i>Edit
                            </a>
                            <a href="{{ route('teacher.lessons.index') }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>Back to Lessons
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h2 class="mb-3">{{ $lesson->title }}</h2>
                            
                            <div class="mb-4">
                                <h5>Content</h5>
                                <div class="border rounded p-3 bg-light">
                                    @if($lesson->content)
                                        {!! nl2br(e($lesson->content)) !!}
                                    @else
                                        <em class="text-muted">No content available</em>
                                    @endif
                                </div>
                            </div>

                            @if($lesson->type === 'video' && $lesson->video_url)
                                <div class="mb-4">
                                    <h5>Video</h5>
                                    <div class="border rounded p-3 bg-light">
                                        <a href="{{ $lesson->video_url }}" target="_blank" class="btn btn-danger">
                                            <i class="fas fa-play me-1"></i>Watch Video
                                        </a>
                                        <small class="text-muted d-block mt-2">{{ $lesson->video_url }}</small>
                                    </div>
                                </div>
                            @endif

                            @if($lesson->file_path)
                                <div class="mb-4">
                                    <h5>PDF Document</h5>
                                    <div class="border rounded p-3 bg-light">
                                        <a href="{{ Storage::url($lesson->file_path) }}" target="_blank" class="btn btn-success">
                                            <i class="fas fa-file-pdf me-1"></i>View PDF
                                        </a>
                                        <a href="{{ Storage::url($lesson->file_path) }}" download class="btn btn-outline-success ms-2">
                                            <i class="fas fa-download me-1"></i>Download PDF
                                        </a>
                                        <small class="text-muted d-block mt-2">{{ basename($lesson->file_path) }}</small>
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Lesson Information</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <td><strong>ID:</strong></td>
                                            <td><span class="badge bg-secondary">{{ $lesson->id }}</span></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Type:</strong></td>
                                            <td>
                                                <span class="badge bg-{{ $lesson->type === 'video' ? 'danger' : ($lesson->type === 'quiz' ? 'warning' : ($lesson->type === 'assignment' ? 'success' : 'secondary')) }}">
                                                    <i class="fas fa-{{ $lesson->type === 'video' ? 'play' : ($lesson->type === 'quiz' ? 'question-circle' : ($lesson->type === 'assignment' ? 'tasks' : 'file-text')) }} me-1"></i>
                                                    {{ ucfirst($lesson->type) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Module:</strong></td>
                                            <td>{{ $lesson->module->title ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Course:</strong></td>
                                            <td>{{ $lesson->module->course->title ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Order:</strong></td>
                                            <td><span class="badge bg-dark">{{ $lesson->order }}</span></td>
                                        </tr>
                                        @if($lesson->duration_minutes)
                                        <tr>
                                            <td><strong>Duration:</strong></td>
                                            <td><i class="fas fa-clock me-1"></i>{{ $lesson->duration_minutes }} minutes</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td><strong>Created:</strong></td>
                                            <td>{{ $lesson->created_at->format('M d, Y') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Updated:</strong></td>
                                            <td>{{ $lesson->updated_at->format('M d, Y') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


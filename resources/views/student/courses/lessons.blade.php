@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-primary"><i class="fas fa-chalkboard me-2"></i>My Lessons</h1>
    </div>

    @if($lessons->count() > 0)
        <div class="row">
            @foreach($lessons as $lesson)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="content-card h-100">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-file-alt text-primary me-2"></i>
                                {{ Str::limit($lesson->title, 30) }}
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <strong><i class="fas fa-book text-info me-2"></i>Course:</strong>
                                <p class="mb-0">{{ $lesson->module->course->title ?? 'N/A' }}</p>
                            </div>
                            
                            <div class="mb-2">
                                <strong><i class="fas fa-layer-group text-warning me-2"></i>Module:</strong>
                                <p class="mb-0">{{ $lesson->module->title ?? 'N/A' }}</p>
                            </div>
                            
                            <div class="mb-3">
                                <span class="badge bg-primary">{{ ucfirst($lesson->type ?? 'Text') }}</span>
                                @if($lesson->duration_minutes)
                                    <span class="badge bg-info">
                                        <i class="fas fa-clock me-1"></i>{{ $lesson->duration_minutes }} min
                                    </span>
                                @endif
                            </div>

                            @if($lesson->content)
                                <div class="mb-3">
                                    <p class="text-muted small mb-0">{{ Str::limit(strip_tags($lesson->content), 80) }}</p>
                                </div>
                            @endif

                            <div class="d-grid gap-2">
                                @if($lesson->video_url)
                                    <a href="{{ $lesson->video_url }}" target="_blank" class="btn btn-danger btn-sm">
                                        <i class="fas fa-play me-1"></i>Watch Video
                                    </a>
                                @endif
                                
                                @if($lesson->file_path)
                                    <a href="{{ Storage::url($lesson->file_path) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-download me-1"></i>Download File
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div class="card-footer text-muted small">
                            <i class="fas fa-calendar me-1"></i>
                            {{ $lesson->created_at->format('M d, Y') }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $lessons->links() }}
        </div>
    @else
        <div class="content-card">
            <div class="card-body text-center py-5">
                <i class="fas fa-chalkboard fa-4x text-muted mb-4"></i>
                <h4 class="text-muted">No lessons available</h4>
                <p class="text-muted">You don't have any lessons in your enrolled courses yet.</p>
            </div>
        </div>
    @endif
</div>
@endsection

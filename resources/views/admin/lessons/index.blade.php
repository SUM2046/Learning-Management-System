@extends('layouts.admin')

@section('content')
            <!-- Page Header -->
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h1><i class="fas fa-play-circle"></i>Lessons Management</h1>
                    <a href="{{ route('admin.lessons.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add Lesson
                    </a>
                </div>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Search and Filter Section -->
            <div class="card-modern mb-4">
                <div class="card-body-modern">
                    <form method="GET" action="{{ route('admin.lessons.index') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Search lessons...">
                        </div>
                        <div class="col-md-2">
                            <label for="type_filter" class="form-label">Type</label>
                            <select class="form-control" id="type_filter" name="type_filter">
                                <option value="">All Types</option>
                                <option value="text" {{ request('type_filter') == 'text' ? 'selected' : '' }}>Text</option>
                                <option value="video" {{ request('type_filter') == 'video' ? 'selected' : '' }}>Video</option>
                                <option value="quiz" {{ request('type_filter') == 'quiz' ? 'selected' : '' }}>Quiz</option>
                                <option value="assignment" {{ request('type_filter') == 'assignment' ? 'selected' : '' }}>Assignment</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="course_filter" class="form-label">Course</label>
                            <select class="form-control" id="course_filter" name="course_filter">
                                <option value="">All Courses</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ request('course_filter') == $course->id ? 'selected' : '' }}>
                                        {{ $course->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="module_filter" class="form-label">Module</label>
                            <select class="form-control" id="module_filter" name="module_filter">
                                <option value="">All Modules</option>
                                @foreach($modules as $module)
                                    <option value="{{ $module->id }}" {{ request('module_filter') == $module->id ? 'selected' : '' }}>
                                        {{ $module->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="per_page" class="form-label">Per Page</label>
                            <select class="form-control" id="per_page" name="per_page">
                                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Lessons Table -->
            <div class="card-modern">
                <div class="card-body-modern">
                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-hashtag me-2"></i>ID</th>
                                    <th><i class="fas fa-play-circle me-2"></i>Title</th>
                                    <th><i class="fas fa-book me-2"></i>Module</th>
                                    <th><i class="fas fa-graduation-cap me-2"></i>Course</th>
                                    <th><i class="fas fa-tag me-2"></i>Type</th>
                                    <th><i class="fas fa-sort-numeric-up me-2"></i>Order</th>
                                    <th><i class="fas fa-clock me-2"></i>Duration</th>
                                    <th><i class="fas fa-cogs me-2"></i>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lessons as $lesson)
                                    <tr>
                                        <td><span class="badge bg-secondary">{{ $lesson->id }}</span></td>
                                        <td>
                                            <div class="fw-bold">{{ $lesson->title }}</div>
                                            @if($lesson->content)
                                                <small class="text-muted">{{ Str::limit($lesson->content, 50) }}</small>
                                            @endif
                                            @if($lesson->file_path)
                                                <div class="mt-1">
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-file-pdf me-1"></i>PDF Available
                                                    </span>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info px-3 py-2">
                                                <i class="fas fa-book me-1"></i>
                                                {{ $lesson->module->title ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary px-3 py-2">
                                                <i class="fas fa-graduation-cap me-1"></i>
                                                {{ $lesson->module->course->title ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $lesson->type === 'video' ? 'danger' : ($lesson->type === 'quiz' ? 'warning' : ($lesson->type === 'assignment' ? 'success' : 'secondary')) }} px-3 py-2">
                                                <i class="fas fa-{{ $lesson->type === 'video' ? 'play' : ($lesson->type === 'quiz' ? 'question-circle' : ($lesson->type === 'assignment' ? 'tasks' : 'file-text')) }} me-1"></i>
                                                {{ ucfirst($lesson->type) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-dark px-3 py-2">
                                                <i class="fas fa-sort-numeric-up me-1"></i>
                                                {{ $lesson->order }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($lesson->duration_minutes)
                                                <span class="text-muted">
                                                    <i class="fas fa-clock me-1"></i>
                                                    {{ $lesson->duration_minutes }} min
                                                </span>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.lessons.show', $lesson) }}" class="btn btn-sm btn-outline-primary btn-modern" title="View Lesson">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.lessons.edit', $lesson) }}" class="btn btn-sm btn-outline-secondary btn-modern" title="Edit Lesson">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.lessons.destroy', $lesson) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-modern" 
                                                            onclick="return confirm('Are you sure you want to delete this lesson?')"
                                                            title="Delete Lesson">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="empty-state">
                                                <i class="fas fa-play-circle fa-3x mb-3"></i>
                                                <h5>No lessons found</h5>
                                                <p>Start by adding your first lesson to the system.</p>
                                                <a href="{{ route('admin.lessons.create') }}" class="btn btn-modern btn-primary-modern">
                                                    <i class="fas fa-plus me-2"></i>Add First Lesson
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($lessons->hasPages())
                        <div class="pagination-container">
                            <div class="pagination-info">
                                Showing {{ $lessons->firstItem() }} to {{ $lessons->lastItem() }} of {{ $lessons->total() }} results
                            </div>
                            <div class="pagination-nav">
                                {{ $lessons->links('pagination.bootstrap-4-custom') }}
                            </div>
                        </div>
                    @else
                        <div class="text-center mt-4">
                            <div class="pagination-info">
                                Showing {{ $lessons->count() }} results
                            </div>
                        </div>
                    @endif
                </div>
            </div>
@endsection

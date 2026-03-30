@extends('layouts.admin')

@section('content')
            <!-- Page Header -->
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2 text-primary"><i class="fas fa-book me-2"></i>Courses Management</h1>
                <a href="{{ route('admin.courses.create') }}" class="btn btn-modern btn-primary-modern">
                    <i class="fas fa-plus me-2"></i>Add Course
                </a>
            </div>

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Search and Filter Section -->
            <div class="card-modern mb-4">
                <div class="card-body-modern">
                    <form method="GET" action="{{ route('admin.courses.index') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Search courses...">
                        </div>
                        <div class="col-md-2">
                            <label for="course_type_filter" class="form-label">Type</label>
                            <select class="form-control" id="course_type_filter" name="course_type_filter">
                                <option value="">All Types</option>
                                <option value="standalone" {{ request('course_type_filter') == 'standalone' ? 'selected' : '' }}>Standalone</option>
                                <option value="degree" {{ request('course_type_filter') == 'degree' ? 'selected' : '' }}>Degree</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="status_filter" class="form-label">Status</label>
                            <select class="form-control" id="status_filter" name="status_filter">
                                <option value="">All Status</option>
                                <option value="published" {{ request('status_filter') == 'published' ? 'selected' : '' }}>Published</option>
                                <option value="draft" {{ request('status_filter') == 'draft' ? 'selected' : '' }}>Draft</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="teacher_filter" class="form-label">Teacher</label>
                            <select class="form-control" id="teacher_filter" name="teacher_filter">
                                <option value="">All Teachers</option>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}" {{ request('teacher_filter') == $teacher->id ? 'selected' : '' }}>
                                        {{ $teacher->user->name }}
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

            <!-- Courses Table -->
            <div class="card-modern">
                <div class="card-body-modern">
                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-hashtag me-2"></i>ID</th>
                                    <th><i class="fas fa-book me-2"></i>Title</th>
                                    <th><i class="fas fa-chalkboard-teacher me-2"></i>Teacher</th>
                                    <th><i class="fas fa-tag me-2"></i>Type</th>
                                    <th><i class="fas fa-link me-2"></i>Assigned Degrees & Semesters</th>
                                    <th><i class="fas fa-dollar-sign me-2"></i>Price</th>
                                    <th><i class="fas fa-star me-2"></i>Credits</th>
                                    <th><i class="fas fa-circle me-2"></i>Status</th>
                                    <th><i class="fas fa-cogs me-2"></i>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($courses as $course)
                                    <tr>
                                        <td><span class="badge bg-secondary">{{ $course->id }}</span></td>
                                        <td>
                                            <div class="fw-bold">{{ $course->title }}</div>
                                            <small class="text-muted">{{ Str::limit($course->description, 50) }}</small>
                                        </td>
                                        <td>
                                            @if($course->teacher && $course->teacher->user)
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-success rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                                        <i class="fas fa-chalkboard-teacher text-white"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold">{{ $course->teacher->user->name }}</div>
                                                        <small class="text-muted">{{ $course->teacher->teacher_id }}</small>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted">Not assigned</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $course->course_type === 'standalone' ? 'warning' : 'info' }} px-3 py-2">
                                                <i class="fas fa-{{ $course->course_type === 'standalone' ? 'book' : 'graduation-cap' }} me-1"></i>
                                                {{ ucfirst($course->course_type) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($course->courseDegreeSemesters->count() > 0)
                                                @foreach($course->courseDegreeSemesters as $assignment)
                                                    <span class="badge bg-primary me-1 mb-1">
                                                        {{ $assignment->degree->name }} - {{ $assignment->semester->name }}
                                                    </span>
                                                @endforeach
                                            @else
                                                <span class="text-muted">Not assigned</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($course->course_type === 'standalone' && $course->individual_price)
                                                <span class="fw-bold text-success">${{ number_format($course->individual_price, 2) }}</span>
                                            @elseif($course->course_type === 'degree')
                                                <span class="text-muted">Included in degree</span>
                                            @else
                                                <span class="text-muted">No price set</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($course->credits)
                                                <span class="badge bg-info px-3 py-2">
                                                    <i class="fas fa-star me-1"></i>
                                                    {{ $course->credits }} {{ $course->credits == 1 ? 'Credit' : 'Credits' }}
                                                </span>
                                            @else
                                                <span class="text-muted">No credits</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $course->status === 'published' ? 'success' : 'secondary' }} px-3 py-2">
                                                <i class="fas fa-{{ $course->status === 'published' ? 'check-circle' : 'pause-circle' }} me-1"></i>
                                                {{ ucfirst($course->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-sm btn-outline-secondary btn-modern" title="Edit Course">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.courses.destroy', $course) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-modern" 
                                                            onclick="return confirm('Are you sure you want to delete this course?')"
                                                            title="Delete Course">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-book fa-3x mb-3"></i>
                                                <h5>No courses found</h5>
                                                <p>Start by adding your first course to the system.</p>
                                                <a href="{{ route('admin.courses.create') }}" class="btn btn-modern btn-primary-modern">
                                                    <i class="fas fa-plus me-2"></i>Add First Course
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($courses->hasPages())
                        <div class="pagination-container">
                            <div class="pagination-info">
                                Showing {{ $courses->firstItem() }} to {{ $courses->lastItem() }} of {{ $courses->total() }} results
                            </div>
                            <div class="pagination-nav">
                                {{ $courses->links('pagination.bootstrap-4-custom') }}
                            </div>
                        </div>
                    @else
                        <div class="text-center mt-4">
                            <div class="pagination-info">
                                Showing {{ $courses->count() }} results
                            </div>
                        </div>
                    @endif
                </div>
            </div>
@endsection
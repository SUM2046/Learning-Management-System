@extends('layouts.admin')

@section('title', 'Batch Courses - ' . $batch->batch_id)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Batch Courses Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.batches.index') }}">Batches</a></li>
                        <li class="breadcrumb-item active">{{ $batch->batch_id }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <!-- Batch Info Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-users"></i> {{ $batch->batch_id }} 
                        @if($batch->degree)
                            - {{ $batch->degree->name }}
                        @else
                            - Standalone Courses Only
                        @endif
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                <h6 class="text-muted">Degree Courses</h6>
                                <h4 class="text-primary">{{ $courseTypeSummary['degree_courses'] }}</h4>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h6 class="text-muted">Standalone Courses</h6>
                                <h4 class="text-success">{{ $courseTypeSummary['standalone_courses'] }}</h4>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h6 class="text-muted">Total Courses</h6>
                                <h4 class="text-info">{{ $courseTypeSummary['total_courses'] }}</h4>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h6 class="text-muted">Course Type</h6>
                                @if($courseTypeSummary['has_mixed_types'])
                                    <span class="badge bg-warning">
                                        <i class="fas fa-layer-group"></i> Mixed
                                    </span>
                                @elseif($courseTypeSummary['degree_courses'] > 0)
                                    <span class="badge bg-primary">
                                        <i class="fas fa-graduation-cap"></i> Degree Only
                                    </span>
                                @elseif($courseTypeSummary['standalone_courses'] > 0)
                                    <span class="badge bg-success">
                                        <i class="fas fa-book"></i> Standalone Only
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        <i class="fas fa-exclamation"></i> No Courses
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Course Management Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.batches.courses.create', $batch) }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Assign Courses
                        </a>
                        @if($batch->hasDegree())
                            <form action="{{ route('admin.batches.courses.assign-all-degree', $batch) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-info" onclick="return confirm('Assign all degree courses to this batch?')">
                                    <i class="fas fa-graduation-cap"></i> Assign All Degree Courses
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Courses Table -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Assigned Courses</h5>
                </div>
                <div class="card-body">
                    @if($courses->isEmpty())
                        <div class="text-center py-5">
                            <div class="text-muted">
                                <i class="fas fa-book fa-3x mb-3"></i>
                                <h5>No courses assigned</h5>
                                <p>Assign courses to this batch to start scheduling lessons.</p>
                                <a href="{{ route('admin.batches.courses.create', $batch) }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Assign First Course
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Course</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Assigned Date</th>
                                        <th>Notes</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($courses as $course)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="me-3">
                                                        @if($course->thumbnail)
                                                            <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" class="rounded" width="40" height="40">
                                                        @else
                                                            <div class="bg-primary text-white rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                                <i class="fas fa-book"></i>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">{{ $course->title }}</h6>
                                                        <small class="text-muted">{{ $course->teacher->user->name ?? 'No Teacher' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if($course->pivot->course_type === 'degree')
                                                    <span class="badge bg-primary">
                                                        <i class="fas fa-graduation-cap"></i> Degree
                                                    </span>
                                                @else
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-book"></i> Standalone
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($course->pivot->is_active)
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check"></i> Active
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        <i class="fas fa-pause"></i> Inactive
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <small>{{ $course->pivot->created_at->format('M d, Y') }}</small>
                                            </td>
                                            <td>
                                                @if($course->pivot->notes)
                                                    <small class="text-muted">{{ Str::limit($course->pivot->notes, 50) }}</small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $course->id }}">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <form action="{{ route('admin.batches.courses.toggle-active', [$batch, $course]) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-{{ $course->pivot->is_active ? 'warning' : 'success' }}" title="{{ $course->pivot->is_active ? 'Deactivate' : 'Activate' }}">
                                                            <i class="fas fa-{{ $course->pivot->is_active ? 'pause' : 'play' }}"></i>
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('admin.batches.courses.destroy', [$batch, $course]) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove this course from batch?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>

                                                <!-- Edit Modal -->
                                                <div class="modal fade" id="editModal{{ $course->id }}" tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <form action="{{ route('admin.batches.courses.update', [$batch, $course]) }}" method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Edit Course Assignment</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Course Type</label>
                                                                        <select class="form-select" name="course_type" required>
                                                                            <option value="degree" {{ $course->pivot->course_type === 'degree' ? 'selected' : '' }}>Degree Course</option>
                                                                            <option value="standalone" {{ $course->pivot->course_type === 'standalone' ? 'selected' : '' }}>Standalone Course</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <div class="form-check">
                                                                            <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $course->pivot->is_active ? 'checked' : '' }}>
                                                                            <label class="form-check-label">Active</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Notes</label>
                                                                        <textarea class="form-control" name="notes" rows="3">{{ $course->pivot->notes }}</textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                    <button type="submit" class="btn btn-primary">Update</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

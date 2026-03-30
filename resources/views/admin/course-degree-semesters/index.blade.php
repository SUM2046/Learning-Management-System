@extends('layouts.admin')

@section('content')
            <!-- Page Header -->
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h1><i class="fas fa-link"></i>Course Assignments</h1>
                    <a href="{{ route('admin.course-degree-semesters.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Assign Course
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

            <!-- Course Assignments Table -->
            <div class="card-modern">
                <div class="card-body-modern">
                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-hashtag me-2"></i>ID</th>
                                    <th><i class="fas fa-book me-2"></i>Course</th>
                                    <th><i class="fas fa-graduation-cap me-2"></i>Degree</th>
                                    <th><i class="fas fa-clock me-2"></i>Semester</th>
                                    <th><i class="fas fa-calendar me-2"></i>Created At</th>
                                    <th><i class="fas fa-cogs me-2"></i>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($assignments as $assignment)
                                    <tr>
                                        <td><span class="badge bg-secondary">{{ $assignment->id }}</span></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                                    <i class="fas fa-book text-white"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold">{{ $assignment->course->title }}</div>
                                                    <small class="text-muted">{{ $assignment->course->teacher->user->name ?? 'No teacher assigned' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-info rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                                    <i class="fas fa-graduation-cap text-white"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold">{{ $assignment->degree->name }}</div>
                                                    <small class="text-muted">{{ $assignment->degree->duration_years }} {{ Str::plural('Year', $assignment->degree->duration_years) }}</small>
                                                    <div class="mt-1">
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-dollar-sign me-1"></i>
                                                            ${{ number_format($assignment->degree->price, 2) }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning px-3 py-2">
                                                <i class="fas fa-clock me-1"></i>
                                                {{ $assignment->semester->name }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-muted">{{ $assignment->created_at->format('M d, Y') }}</span>
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.course-degree-semesters.destroy', $assignment->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                        onclick="return confirm('Are you sure you want to remove this assignment?')"
                                                        title="Remove Assignment">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <div class="empty-state">
                                                <i class="fas fa-link"></i>
                                                <h5>No course assignments found</h5>
                                                <p>Start by assigning courses to degrees and semesters.</p>
                                                <a href="{{ route('admin.course-degree-semesters.create') }}" class="btn btn-primary">
                                                    <i class="fas fa-plus me-2"></i>Make First Assignment
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
@endsection
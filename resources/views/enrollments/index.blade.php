@extends('layouts.app')

@section('title', 'Enrollments')

@section('content')
<h2 class="fw-bold mb-4"><i class="bi bi-journal-check me-2"></i>
    @if(auth()->user()->isStudent()) My Enrollments
    @else Enrollments
    @endif
</h2>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    @if(!auth()->user()->isStudent())<th>Student</th>@endif
                    <th>Course</th>
                    @if(!auth()->user()->isStudent())<th>Instructor</th>@endif
                    <th>Enrolled</th>
                    <th>Progress</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($enrollments as $enrollment)
                <tr>
                    @if(!auth()->user()->isStudent())
                    <td>{{ $enrollment->user->name }}</td>
                    @endif
                    <td>
                        <a href="{{ route('courses.show', $enrollment->course) }}" class="text-decoration-none fw-semibold">
                            {{ $enrollment->course->title }}
                        </a>
                    </td>
                    @if(!auth()->user()->isStudent())
                    <td>{{ $enrollment->course->instructor->name }}</td>
                    @endif
                    <td class="text-muted small">{{ $enrollment->created_at->format('M d, Y') }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height:8px; min-width:80px; max-width:120px;">
                                <div class="progress-bar bg-success" style="width:{{ $enrollment->progress }}%"></div>
                            </div>
                            <small class="text-muted">{{ $enrollment->progress }}%</small>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-{{ $enrollment->status === 'completed' ? 'success' : ($enrollment->status === 'active' ? 'primary' : 'secondary') }}">
                            {{ ucfirst($enrollment->status) }}
                        </span>
                    </td>
                    <td>
                        @if(auth()->user()->isStudent())
                        <form method="POST" action="{{ route('enrollments.update-progress', $enrollment) }}" class="d-inline-flex gap-1">
                            @csrf @method('PATCH')
                            <input type="number" name="progress" value="{{ $enrollment->progress }}" min="0" max="100" class="form-control form-control-sm" style="width:70px;">
                            <button type="submit" class="btn btn-sm btn-success" title="Update"><i class="bi bi-check2"></i></button>
                        </form>
                        @endif
                        @if(auth()->user()->isAdmin() || (auth()->user()->isStudent() && $enrollment->user_id === auth()->id()))
                        <form method="POST" action="{{ route('enrollments.destroy', $enrollment) }}" class="d-inline" onsubmit="return confirm('Remove this enrollment?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-journal-x" style="font-size:2rem;"></i>
                        <p class="mt-2">No enrollments found.</p>
                        @if(auth()->user()->isStudent())
                        <a href="{{ route('courses.index') }}" class="btn btn-primary btn-sm">Browse Courses</a>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($enrollments->hasPages())
    <div class="card-footer">{{ $enrollments->links() }}</div>
    @endif
</div>
@endsection

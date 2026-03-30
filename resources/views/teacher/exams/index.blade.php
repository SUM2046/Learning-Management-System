@extends('layouts.teacher')

@section('title', 'Exam Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Exam Management</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Exams</li>
                        </ol>
                    </nav>
                </div>
                <a href="{{ route('teacher.exams.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Create Exam
                </a>
            </div>

            <!-- My Exams Section -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">My Exams</h6>
                </div>
                <div class="card-body">
                    <!-- Filter and Search -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <select class="form-select" id="statusFilter">
                                <option value="">All Status</option>
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="typeFilter">
                                <option value="">All Types</option>
                                <option value="physical">Physical</option>
                                <option value="online">Online</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" placeholder="Search exams..." id="searchInput">
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary" onclick="filterExams()">
                                <i class="fas fa-search me-1"></i>Filter
                            </button>
                        </div>
                    </div>

                    <!-- Exams Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered" id="examsTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>Title</th>
                                    <th>Course</th>
                                    <th>Type</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>Max Points</th>
                                    <th>Submissions</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($exams as $exam)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $exam->title }}</strong>
                                                @if($exam->description)
                                                    <br><small class="text-muted">{{ Str::limit($exam->description, 50) }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>{{ $exam->course->title }}</td>
                                        <td>
                                            @if($exam->type === 'physical')
                                                <span class="badge bg-info">
                                                    <i class="fas fa-map-marker-alt me-1"></i>Physical
                                                </span>
                                            @else
                                                <span class="badge bg-success">
                                                    <i class="fas fa-laptop me-1"></i>Online
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $exam->start_time->format('M d, Y H:i') }}
                                            @if($exam->start_time->isFuture())
                                                <br><small class="text-info">Upcoming</small>
                                            @elseif($exam->start_time->isPast())
                                                <br><small class="text-success">Started</small>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $exam->end_time->format('M d, Y H:i') }}
                                            @if($exam->end_time->isPast())
                                                <br><small class="text-danger">Ended</small>
                                            @elseif($exam->end_time->diffInHours() <= 24)
                                                <br><small class="text-warning">Ending Soon</small>
                                            @endif
                                        </td>
                                        <td>{{ $exam->max_points ?? 'N/A' }}</td>
                                        <td>
                                            @php
                                                $totalSubmissions = $exam->submissions->count();
                                                $gradedSubmissions = $exam->submissions->where('status', 'graded')->count();
                                                $absentCount = $exam->submissions->where('status', 'absent')->count();
                                            @endphp
                                            <span class="badge bg-info">{{ $totalSubmissions }} total</span>
                                            @if($gradedSubmissions > 0)
                                                <br><small class="text-success">{{ $gradedSubmissions }} graded</small>
                                            @endif
                                            @if($absentCount > 0)
                                                <br><small class="text-danger">{{ $absentCount }} absent</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($exam->status === 'draft')
                                                <span class="badge bg-secondary">DRAFT</span>
                                            @elseif($exam->status === 'published')
                                                <span class="badge bg-success">PUBLISHED</span>
                                            @else
                                                <span class="badge bg-primary">COMPLETED</span>
                                            @endif
                                            <br>
                                            @php
                                                $timeStatus = $exam->getTimeStatus();
                                            @endphp
                                            @if($timeStatus === 'scheduled')
                                                <small class="text-info">Scheduled</small>
                                            @elseif($timeStatus === 'active')
                                                <small class="text-success">Active</small>
                                            @elseif($timeStatus === 'ended')
                                                <small class="text-danger">Ended</small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('teacher.exams.show', $exam) }}" class="btn btn-sm btn-outline-primary" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @if(!$exam->hasStarted())
                                                    <a href="{{ route('teacher.exams.edit', $exam) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endif
                                                <a href="{{ route('teacher.exams.submissions', $exam) }}" class="btn btn-sm btn-outline-info" title="Submissions">
                                                    <i class="fas fa-file-alt"></i>
                                                </a>
                                                @if(!$exam->hasStarted())
                                                    <form method="POST" action="{{ route('teacher.exams.destroy', $exam) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this exam?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-clipboard-check fa-3x mb-3"></i>
                                                <p>No exams found. Create your first exam to get started.</p>
                                                <a href="{{ route('teacher.exams.create') }}" class="btn btn-success">
                                                    <i class="fas fa-plus me-2"></i>Create Exam
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @include('components.pagination-with-options', ['collection' => $exams, 'perPage' => $perPage])
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function filterExams() {
    const status = document.getElementById('statusFilter').value;
    const type = document.getElementById('typeFilter').value;
    const search = document.getElementById('searchInput').value;
    
    const url = new URL(window.location);
    
    if (status) url.searchParams.set('status', status);
    else url.searchParams.delete('status');
    
    if (type) url.searchParams.set('type', type);
    else url.searchParams.delete('type');
    
    if (search) url.searchParams.set('search', search);
    else url.searchParams.delete('search');
    
    url.searchParams.delete('page'); // Reset to first page
    
    window.location.href = url.toString();
}

// Auto-filter on Enter key
document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        filterExams();
    }
});
</script>
@endsection


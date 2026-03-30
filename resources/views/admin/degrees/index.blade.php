@extends('layouts.admin')

@section('content')
            <!-- Page Header -->
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2 text-primary"><i class="fas fa-graduation-cap me-2"></i>Degrees Management</h1>
                <a href="{{ route('admin.degrees.create') }}" class="btn btn-modern btn-primary-modern">
                    <i class="fas fa-plus me-2"></i>Add Degree
                </a>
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
                    <form method="GET" action="{{ route('admin.degrees.index') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Search degrees...">
                        </div>
                        <div class="col-md-2">
                            <label for="duration_filter" class="form-label">Duration</label>
                            <select class="form-control" id="duration_filter" name="duration_filter">
                                <option value="">All Durations</option>
                                @for($i = 1; $i <= 8; $i++)
                                    <option value="{{ $i }}" {{ request('duration_filter') == $i ? 'selected' : '' }}>{{ $i }} {{ Str::plural('Year', $i) }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="price_min" class="form-label">Min Price</label>
                            <input type="number" class="form-control" id="price_min" name="price_min" value="{{ request('price_min') }}" placeholder="Min Price" step="0.01">
                        </div>
                        <div class="col-md-2">
                            <label for="price_max" class="form-label">Max Price</label>
                            <input type="number" class="form-control" id="price_max" name="price_max" value="{{ request('price_max') }}" placeholder="Max Price" step="0.01">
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

            <!-- Degrees Table -->
            <div class="card-modern">
                <div class="card-body-modern">
                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-hashtag me-2"></i>ID</th>
                                    <th><i class="fas fa-graduation-cap me-2"></i>Name</th>
                                    <th><i class="fas fa-clock me-2"></i>Duration (Years)</th>
                                    <th><i class="fas fa-dollar-sign me-2"></i>Price</th>
                                    <th><i class="fas fa-calendar me-2"></i>Created At</th>
                                    <th><i class="fas fa-cogs me-2"></i>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($degrees as $degree)
                                    <tr>
                                        <td><span class="badge bg-secondary">{{ $degree->id }}</span></td>
                                        <td>
                                            <div class="fw-bold">{{ $degree->name }}</div>
                                            @if($degree->description)
                                                <small class="text-muted">{{ Str::limit($degree->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info px-3 py-2">
                                                <i class="fas fa-clock me-1"></i>
                                                {{ $degree->duration_years }} {{ Str::plural('Year', $degree->duration_years) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success px-3 py-2">
                                                <i class="fas fa-dollar-sign me-1"></i>
                                                ${{ number_format($degree->price, 2) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-muted">{{ $degree->created_at->format('M d, Y') }}</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.degrees.edit', $degree) }}" class="btn btn-sm btn-outline-secondary btn-modern" title="Edit Degree">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.degrees.destroy', $degree) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-modern" 
                                                            onclick="return confirm('Are you sure you want to delete this degree?')"
                                                            title="Delete Degree">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-graduation-cap fa-3x mb-3"></i>
                                                <h5>No degrees found</h5>
                                                <p>Start by adding your first degree to the system.</p>
                                                <a href="{{ route('admin.degrees.create') }}" class="btn btn-modern btn-primary-modern">
                                                    <i class="fas fa-plus me-2"></i>Add First Degree
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div class="text-muted">
                            Showing {{ $degrees->firstItem() }} to {{ $degrees->lastItem() }} of {{ $degrees->total() }} results
                        </div>
                        <div>
                            {{ $degrees->links() }}
                        </div>
                    </div>
                </div>
            </div>
@endsection
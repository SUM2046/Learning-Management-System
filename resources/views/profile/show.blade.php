@extends(auth()->user()->role === 'student' ? 'layouts.student' : (auth()->user()->role === 'teacher' ? 'layouts.teacher' : 'layouts.admin'))

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header-modern mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title-modern">
                    <i class="fas fa-user-circle me-3"></i>My Profile
                </h1>
                <p class="page-subtitle-modern">View and manage your personal information</p>
            </div>
            <div>
                <a href="{{ route('profile.edit') }}" class="btn btn-primary-modern">
                    <i class="fas fa-edit me-2"></i>Edit Profile
                </a>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success-modern alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Profile Card -->
        <div class="col-lg-4 mb-4">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="mb-0">
                        <i class="fas fa-user me-2"></i>Profile Picture
                    </h5>
                </div>
                <div class="card-body-modern text-center">
                    <div class="profile-avatar mb-3">
                        <img src="{{ $user->avatar_url }}" alt="Profile Picture" class="rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                    </div>
                    <h4 class="mb-1">{{ $user->name }}</h4>
                    <p class="text-muted mb-3">
                        <span class="badge bg-primary px-3 py-2">
                            <i class="fas fa-user-tag me-1"></i>
                            {{ ucfirst($user->role) }}
                        </span>
                    </p>
                    <div class="profile-completion mb-3">
                        @if($user->hasCompleteProfile())
                            <div class="text-success">
                                <i class="fas fa-check-circle me-1"></i>
                                Profile Complete
                            </div>
                        @else
                            <div class="text-warning">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                Profile Incomplete
                            </div>
                        @endif
                    </div>
                    <div class="d-grid gap-2">
                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary btn-modern">
                            <i class="fas fa-edit me-2"></i>Edit Profile
                        </a>
                        <a href="{{ route('profile.settings') }}" class="btn btn-outline-secondary btn-modern">
                            <i class="fas fa-cog me-2"></i>Settings
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Information -->
        <div class="col-lg-8">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Personal Information
                    </h5>
                </div>
                <div class="card-body-modern">
                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-md-6 mb-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-user me-2"></i>Basic Information
                            </h6>
                            <div class="info-item mb-3">
                                <label class="info-label">Full Name</label>
                                <div class="info-value">{{ $user->name ?? 'Not provided' }}</div>
                            </div>
                            <div class="info-item mb-3">
                                <label class="info-label">Email Address</label>
                                <div class="info-value">{{ $user->email }}</div>
                            </div>
                            <div class="info-item mb-3">
                                <label class="info-label">Phone Number</label>
                                <div class="info-value">{{ $user->phone ?? 'Not provided' }}</div>
                            </div>
                            <div class="info-item mb-3">
                                <label class="info-label">Date of Birth</label>
                                <div class="info-value">
                                    @if($user->date_of_birth)
                                        {{ $user->date_of_birth->format('M d, Y') }} 
                                        <small class="text-muted">({{ $user->age }} years old)</small>
                                    @else
                                        Not provided
                                    @endif
                                </div>
                            </div>
                            <div class="info-item mb-3">
                                <label class="info-label">Gender</label>
                                <div class="info-value">{{ ucfirst($user->gender) ?? 'Not provided' }}</div>
                            </div>
                        </div>

                        <!-- Address Information -->
                        <div class="col-md-6 mb-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-map-marker-alt me-2"></i>Address Information
                            </h6>
                            <div class="info-item mb-3">
                                <label class="info-label">Address</label>
                                <div class="info-value">{{ $user->address ?? 'Not provided' }}</div>
                            </div>
                            <div class="info-item mb-3">
                                <label class="info-label">City</label>
                                <div class="info-value">{{ $user->city ?? 'Not provided' }}</div>
                            </div>
                            <div class="info-item mb-3">
                                <label class="info-label">State</label>
                                <div class="info-value">{{ $user->state ?? 'Not provided' }}</div>
                            </div>
                            <div class="info-item mb-3">
                                <label class="info-label">Country</label>
                                <div class="info-value">{{ $user->country ?? 'Not provided' }}</div>
                            </div>
                            <div class="info-item mb-3">
                                <label class="info-label">Postal Code</label>
                                <div class="info-value">{{ $user->postal_code ?? 'Not provided' }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Bio -->
                    @if($user->bio)
                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-quote-left me-2"></i>Bio
                                </h6>
                                <div class="bio-content">
                                    {{ $user->bio }}
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Social Links -->
                    @if($user->website || $user->linkedin || $user->twitter)
                        <div class="row mt-4">
                            <div class="col-12">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-share-alt me-2"></i>Social Links
                                </h6>
                                <div class="social-links">
                                    @if($user->website)
                                        <a href="{{ $user->website }}" target="_blank" class="btn btn-outline-primary btn-sm me-2 mb-2">
                                            <i class="fas fa-globe me-1"></i>Website
                                        </a>
                                    @endif
                                    @if($user->linkedin)
                                        <a href="{{ $user->linkedin }}" target="_blank" class="btn btn-outline-info btn-sm me-2 mb-2">
                                            <i class="fab fa-linkedin me-1"></i>LinkedIn
                                        </a>
                                    @endif
                                    @if($user->twitter)
                                        <a href="{{ $user->twitter }}" target="_blank" class="btn btn-outline-info btn-sm me-2 mb-2">
                                            <i class="fab fa-twitter me-1"></i>Twitter
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .info-item {
        border-bottom: 1px solid #e5e7eb;
        padding-bottom: 10px;
    }

    .info-label {
        font-weight: 600;
        color: #6b7280;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
        display: block;
    }

    .info-value {
        color: #374151;
        font-size: 0.95rem;
        font-weight: 500;
    }

    .bio-content {
        background: #f9fafb;
        padding: 15px;
        border-radius: 8px;
        border-left: 4px solid #4f46e5;
        font-style: italic;
        color: #6b7280;
    }

    .profile-avatar img {
        border: 4px solid #e5e7eb;
        transition: all 0.3s ease;
    }

    .profile-avatar img:hover {
        border-color: #4f46e5;
        transform: scale(1.05);
    }

    .social-links a {
        transition: all 0.3s ease;
    }

    .social-links a:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
</style>
@endsection

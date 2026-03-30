@extends(auth()->user()->role === 'student' ? 'layouts.student' : (auth()->user()->role === 'teacher' ? 'layouts.teacher' : 'layouts.admin'))

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header-modern mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title-modern">
                    <i class="fas fa-cog me-3"></i>Settings
                </h1>
                <p class="page-subtitle-modern">Manage your account settings and preferences</p>
            </div>
            <div>
                <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary btn-modern">
                    <i class="fas fa-arrow-left me-2"></i>Back to Profile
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
        <!-- Settings Navigation -->
        <div class="col-lg-3 mb-4">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Settings Menu
                    </h5>
                </div>
                <div class="card-body-modern p-0">
                    <div class="settings-nav">
                        <a href="#notifications" class="settings-nav-item active" data-target="notifications">
                            <i class="fas fa-bell me-2"></i>Notifications
                        </a>
                        <a href="#preferences" class="settings-nav-item" data-target="preferences">
                            <i class="fas fa-sliders-h me-2"></i>Preferences
                        </a>
                        <a href="#security" class="settings-nav-item" data-target="security">
                            <i class="fas fa-shield-alt me-2"></i>Security
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Settings Content -->
        <div class="col-lg-9">
            <!-- Notifications Settings -->
            <div class="settings-section" id="notifications-section">
                <div class="card-modern">
                    <div class="card-header-modern">
                        <h5 class="mb-0">
                            <i class="fas fa-bell me-2"></i>Notification Settings
                        </h5>
                    </div>
                    <div class="card-body-modern">
                        <form action="{{ route('profile.settings.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <h6 class="text-primary mb-3">Email Notifications</h6>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="email_notifications" name="email_notifications" value="1" {{ $user->email_notifications ? 'checked' : '' }}>
                                        <label class="form-check-label" for="email_notifications">
                                            <strong>Email Notifications</strong>
                                            <small class="d-block text-muted">Receive notifications via email</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <h6 class="text-primary mb-3">SMS Notifications</h6>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="sms_notifications" name="sms_notifications" value="1" {{ $user->sms_notifications ? 'checked' : '' }}>
                                        <label class="form-check-label" for="sms_notifications">
                                            <strong>SMS Notifications</strong>
                                            <small class="d-block text-muted">Receive notifications via SMS</small>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="timezone" class="form-label">Timezone</label>
                                    <select class="form-control @error('timezone') is-invalid @enderror" id="timezone" name="timezone">
                                        <option value="UTC" {{ $user->timezone == 'UTC' ? 'selected' : '' }}>UTC</option>
                                        <option value="America/New_York" {{ $user->timezone == 'America/New_York' ? 'selected' : '' }}>Eastern Time (ET)</option>
                                        <option value="America/Chicago" {{ $user->timezone == 'America/Chicago' ? 'selected' : '' }}>Central Time (CT)</option>
                                        <option value="America/Denver" {{ $user->timezone == 'America/Denver' ? 'selected' : '' }}>Mountain Time (MT)</option>
                                        <option value="America/Los_Angeles" {{ $user->timezone == 'America/Los_Angeles' ? 'selected' : '' }}>Pacific Time (PT)</option>
                                        <option value="Europe/London" {{ $user->timezone == 'Europe/London' ? 'selected' : '' }}>London (GMT)</option>
                                        <option value="Europe/Paris" {{ $user->timezone == 'Europe/Paris' ? 'selected' : '' }}>Paris (CET)</option>
                                        <option value="Asia/Tokyo" {{ $user->timezone == 'Asia/Tokyo' ? 'selected' : '' }}>Tokyo (JST)</option>
                                        <option value="Asia/Shanghai" {{ $user->timezone == 'Asia/Shanghai' ? 'selected' : '' }}>Shanghai (CST)</option>
                                        <option value="Australia/Sydney" {{ $user->timezone == 'Australia/Sydney' ? 'selected' : '' }}>Sydney (AEST)</option>
                                    </select>
                                    @error('timezone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="language" class="form-label">Language</label>
                                    <select class="form-control @error('language') is-invalid @enderror" id="language" name="language">
                                        <option value="en" {{ $user->language == 'en' ? 'selected' : '' }}>English</option>
                                        <option value="es" {{ $user->language == 'es' ? 'selected' : '' }}>Spanish</option>
                                        <option value="fr" {{ $user->language == 'fr' ? 'selected' : '' }}>French</option>
                                        <option value="de" {{ $user->language == 'de' ? 'selected' : '' }}>German</option>
                                        <option value="it" {{ $user->language == 'it' ? 'selected' : '' }}>Italian</option>
                                        <option value="pt" {{ $user->language == 'pt' ? 'selected' : '' }}>Portuguese</option>
                                        <option value="ru" {{ $user->language == 'ru' ? 'selected' : '' }}>Russian</option>
                                        <option value="ja" {{ $user->language == 'ja' ? 'selected' : '' }}>Japanese</option>
                                        <option value="ko" {{ $user->language == 'ko' ? 'selected' : '' }}>Korean</option>
                                        <option value="zh" {{ $user->language == 'zh' ? 'selected' : '' }}>Chinese</option>
                                    </select>
                                    @error('language')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary-modern">
                                    <i class="fas fa-save me-2"></i>Save Settings
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Preferences Settings -->
            <div class="settings-section d-none" id="preferences-section">
                <div class="card-modern">
                    <div class="card-header-modern">
                        <h5 class="mb-0">
                            <i class="fas fa-sliders-h me-2"></i>Preferences
                        </h5>
                    </div>
                    <div class="card-body-modern">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <h6 class="text-primary mb-3">Display Preferences</h6>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="dark_mode">
                                    <label class="form-check-label" for="dark_mode">
                                        <strong>Dark Mode</strong>
                                        <small class="d-block text-muted">Use dark theme for the interface</small>
                                    </label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="compact_view">
                                    <label class="form-check-label" for="compact_view">
                                        <strong>Compact View</strong>
                                        <small class="d-block text-muted">Use compact layout for lists and tables</small>
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <h6 class="text-primary mb-3">Content Preferences</h6>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="auto_save">
                                    <label class="form-check-label" for="auto_save">
                                        <strong>Auto Save</strong>
                                        <small class="d-block text-muted">Automatically save form data</small>
                                    </label>
                                </div>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="show_tips">
                                    <label class="form-check-label" for="show_tips">
                                        <strong>Show Tips</strong>
                                        <small class="d-block text-muted">Display helpful tips and hints</small>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-primary-modern" disabled>
                                <i class="fas fa-save me-2"></i>Save Preferences
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security Settings -->
            <div class="settings-section d-none" id="security-section">
                <div class="card-modern">
                    <div class="card-header-modern">
                        <h5 class="mb-0">
                            <i class="fas fa-shield-alt me-2"></i>Security Settings
                        </h5>
                    </div>
                    <div class="card-body-modern">
                        <!-- Change Password -->
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">Change Password</h6>
                            <form action="{{ route('profile.password.update') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="current_password" class="form-label">Current Password</label>
                                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" required>
                                        @error('current_password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="password" class="form-label">New Password</label>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="password_confirmation" class="form-label">Confirm New Password</label>
                                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary-modern">
                                        <i class="fas fa-key me-2"></i>Update Password
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Account Information -->
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">Account Information</h6>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Account Created</label>
                                    <div class="form-control-plaintext">{{ $user->created_at->format('M d, Y') }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Last Updated</label>
                                    <div class="form-control-plaintext">{{ $user->updated_at->format('M d, Y') }}</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Verified</label>
                                    <div class="form-control-plaintext">
                                        @if($user->email_verified_at)
                                            <span class="badge bg-success">
                                                <i class="fas fa-check me-1"></i>Verified
                                            </span>
                                        @else
                                            <span class="badge bg-warning">
                                                <i class="fas fa-exclamation-triangle me-1"></i>Not Verified
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Account Status</label>
                                    <div class="form-control-plaintext">
                                        <span class="badge bg-{{ $user->status === 'active' ? 'success' : 'danger' }}">
                                            <i class="fas fa-{{ $user->status === 'active' ? 'check' : 'times' }} me-1"></i>
                                            {{ ucfirst($user->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .settings-nav {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .settings-nav-item {
        display: block;
        padding: 15px 20px;
        color: #6b7280;
        text-decoration: none;
        border-bottom: 1px solid #e5e7eb;
        transition: all 0.3s ease;
    }

    .settings-nav-item:hover {
        background: #f9fafb;
        color: #4f46e5;
    }

    .settings-nav-item.active {
        background: #4f46e5;
        color: white;
        border-left: 4px solid #4338ca;
    }

    .settings-nav-item:last-child {
        border-bottom: none;
    }

    .settings-section {
        animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .form-check-input:checked {
        background-color: #4f46e5;
        border-color: #4f46e5;
    }

    .form-control-plaintext {
        padding: 0.375rem 0;
        margin-bottom: 0;
        line-height: 1.5;
        color: #6b7280;
        background-color: transparent;
        border: solid transparent;
        border-width: 1px 0;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const navItems = document.querySelectorAll('.settings-nav-item');
    const sections = document.querySelectorAll('.settings-section');

    navItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all nav items
            navItems.forEach(nav => nav.classList.remove('active'));
            
            // Add active class to clicked item
            this.classList.add('active');
            
            // Hide all sections
            sections.forEach(section => section.classList.add('d-none'));
            
            // Show target section
            const target = this.getAttribute('data-target');
            const targetSection = document.getElementById(target + '-section');
            if (targetSection) {
                targetSection.classList.remove('d-none');
            }
        });
    });
});
</script>
@endsection

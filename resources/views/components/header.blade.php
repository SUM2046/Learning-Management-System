@props(['title' => 'LMS'])

<!-- Modern Header Component -->
<nav class="navbar navbar-expand-lg navbar-modern">
    <div class="container-fluid">
        <!-- Brand -->
        <a class="navbar-brand-modern" href="{{ url('/') }}">
            <div class="brand-container">
                <i class="fas fa-graduation-cap brand-icon"></i>
                <div class="brand-text">
                    <span class="brand-title">{{ $title }}</span>
                    <span class="brand-subtitle">Learning Management</span>
                </div>
            </div>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler-modern" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon-modern"></span>
        </button>

        <!-- Navigation Content -->
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Left Side Navigation -->
            <ul class="navbar-nav me-auto">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link-modern" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                    @elseif(auth()->user()->role === 'teacher')
                        <li class="nav-item">
                            <a class="nav-link-modern" href="{{ route('teacher.dashboard') }}">
                                <i class="fas fa-chalkboard-teacher"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                    @elseif(auth()->user()->role === 'student')
                        <li class="nav-item">
                            <a class="nav-link-modern" href="{{ route('student.dashboard') }}">
                                <i class="fas fa-user-graduate"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>

            <!-- Right Side Navigation -->
            <ul class="navbar-nav ms-auto">
                @guest
                    <!-- Guest Links -->
                    @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link-modern" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt"></i>
                                <span>Login</span>
                            </a>
                        </li>
                    @endif

                    @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link-modern" href="{{ route('register') }}">
                                <i class="fas fa-user-plus"></i>
                                <span>Register</span>
                            </a>
                        </li>
                    @endif
                @else
                    <!-- Authenticated User Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link-modern dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="user-avatar">
                                <img src="{{ Auth::user()->avatar_url }}" alt="Profile Picture" class="rounded-circle" style="width: 35px; height: 35px; object-fit: cover;">
                            </div>
                            <div class="user-info">
                                <span class="user-name">{{ Auth::user()->name }}</span>
                                <span class="user-role">{{ ucfirst(Auth::user()->role) }}</span>
                            </div>
                        </a>
                        
                        <ul class="dropdown-menu-modern">
                            <li>
                                <a class="dropdown-item-modern" href="{{ route('profile.show') }}">
                                    <i class="fas fa-user me-2"></i>
                                    Profile
                                </a>
                            </li>
                            @if(auth()->user()->role === 'admin')
                                <li>
                                    <a class="dropdown-item-modern" href="{{ route('admin.dashboard') }}">
                                        <i class="fas fa-tachometer-alt me-2"></i>
                                        Admin Panel
                                    </a>
                                </li>
                            @elseif(auth()->user()->role === 'teacher')
                                <li>
                                    <a class="dropdown-item-modern" href="{{ route('teacher.dashboard') }}">
                                        <i class="fas fa-chalkboard-teacher me-2"></i>
                                        Teacher Panel
                                    </a>
                                </li>
                            @elseif(auth()->user()->role === 'student')
                                <li>
                                    <a class="dropdown-item-modern" href="{{ route('student.dashboard') }}">
                                        <i class="fas fa-user-graduate me-2"></i>
                                        Student Panel
                                    </a>
                                </li>
                            @endif
                            <li>
                                <a class="dropdown-item-modern" href="{{ route('profile.settings') }}">
                                    <i class="fas fa-cog me-2"></i>
                                    Settings
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item-modern logout-link" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt me-2"></i>
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<!-- Logout Form -->
@auth
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
@endauth

<style>
    /* Modern Header Styles */
    .navbar-modern {
        background: linear-gradient(135deg, #4f46e5 0%, #06b6d4 100%);
        box-shadow: 0 1px 5px rgba(0,0,0,0.1);
        padding: 4px 0;
        position: sticky;
        top: 0;
        z-index: 1000;
        backdrop-filter: blur(10px);
    }

    .navbar-brand-modern {
        text-decoration: none;
        color: white;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .navbar-brand-modern:hover {
        color: white;
        transform: scale(1.01);
    }

    .brand-container {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .brand-icon {
        font-size: 1.2rem;
        background: rgba(255,255,255,0.2);
        padding: 4px;
        border-radius: 6px;
        backdrop-filter: blur(10px);
    }

    .brand-text {
        display: flex;
        flex-direction: column;
        line-height: 1;
    }

    .brand-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: white;
    }

    .brand-subtitle {
        font-size: 0.6rem;
        color: rgba(255,255,255,0.8);
        font-weight: 400;
    }

    .navbar-toggler-modern {
        border: none;
        background: rgba(255,255,255,0.1);
        border-radius: 4px;
        padding: 4px 8px;
        transition: all 0.3s ease;
    }

    .navbar-toggler-modern:hover {
        background: rgba(255,255,255,0.2);
    }

    .navbar-toggler-icon-modern {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }

    .nav-link-modern {
        color: rgba(255,255,255,0.9);
        font-weight: 500;
        padding: 4px 8px;
        border-radius: 4px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 4px;
        text-decoration: none;
        position: relative;
        overflow: hidden;
        font-size: 0.8rem;
    }

    .nav-link-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: rgba(255,255,255,0.1);
        transition: left 0.3s ease;
        z-index: -1;
    }

    .nav-link-modern:hover::before,
    .nav-link-modern.active::before {
        left: 0;
    }

    .nav-link-modern:hover,
    .nav-link-modern.active {
        color: white;
        transform: translateY(-1px);
    }

    .nav-link-modern i {
        font-size: 0.7rem;
        width: 12px;
        text-align: center;
    }

    /* User Dropdown */
    .user-avatar {
        width: 26px;
        height: 26px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 6px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.3);
    }

    .user-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .user-avatar i {
        font-size: 0.8rem;
        color: white;
    }

    .user-info {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }

    .user-name {
        font-weight: 600;
        font-size: 0.75rem;
        color: white;
        line-height: 1;
    }

    .user-role {
        font-size: 0.6rem;
        color: rgba(255,255,255,0.8);
        line-height: 1;
    }

    /* Dropdown Menu */
    .dropdown-menu-modern {
        background: white;
        border: none;
        border-radius: 8px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        padding: 4px 0;
        margin-top: 4px;
        min-width: 160px;
        backdrop-filter: blur(10px);
        z-index: 1065;
        position: absolute;
    }

    /* Ensure dropdown appears above all content */
    .navbar-modern .dropdown {
        position: relative;
    }

    .navbar-modern .dropdown-menu-modern.show {
        z-index: 1065;
        position: absolute;
    }

    .dropdown-item-modern {
        padding: 8px 12px;
        color: #374151;
        font-weight: 500;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        text-decoration: none;
        font-size: 0.8rem;
    }

    .dropdown-item-modern:hover {
        background: rgba(79, 70, 229, 0.08);
        color: #4f46e5;
    }

    .dropdown-item-modern.logout-link:hover {
        background: rgba(239, 68, 68, 0.08);
        color: #ef4444;
    }

    .dropdown-divider {
        margin: 4px 0;
        border-top: 1px solid #e5e7eb;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .brand-text {
            display: none;
        }
        
        .user-info {
            display: none;
        }
        
        .nav-link-modern span {
            display: none;
        }
        
        .nav-link-modern {
            padding: 4px 6px;
        }
    }

    @media (max-width: 576px) {
        .navbar-modern {
            padding: 3px 0;
        }
        
        .brand-icon {
            font-size: 1rem;
            padding: 3px;
        }
        
        .user-avatar {
            width: 24px;
            height: 24px;
            margin-right: 4px;
        }
    }
</style>

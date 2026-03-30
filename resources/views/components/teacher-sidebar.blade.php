@props(['currentRoute' => ''])

<!-- Modern Sidebar -->
<nav id="sidebar" class="sidebar-modern">
    <div class="position-sticky pt-4 px-3 d-flex flex-column h-100">
        <!-- Sidebar Brand -->
        <div class="text-center mb-4">
            <div class="sidebar-brand">
                <i class="fas fa-chalkboard-teacher fa-2x text-white mb-2"></i>
            </div>
        </div>

        <!-- Navigation Menu -->
        <ul class="nav flex-column flex-grow-1">
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}" href="{{ route('teacher.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('teacher.timetables.*') ? 'active' : '' }}" href="{{ route('teacher.timetables.index') }}">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Timetable</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('teacher.modules.*') ? 'active' : '' }}" href="{{ route('teacher.modules.index') }}">
                    <i class="fas fa-folder"></i>
                    <span>Modules</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('teacher.lessons.*') ? 'active' : '' }}" href="{{ route('teacher.lessons.index') }}">
                    <i class="fas fa-play-circle"></i>
                    <span>Lessons</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('teacher.assignments.*') ? 'active' : '' }}" href="{{ route('teacher.assignments.index') }}">
                    <i class="fas fa-tasks"></i>
                    <span>Assignments</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('teacher.exams.*') ? 'active' : '' }}" href="{{ route('teacher.exams.index') }}">
                    <i class="fas fa-clipboard-check"></i>
                    <span>Exams</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('teacher.grades.*') ? 'active' : '' }}" href="{{ route('teacher.grades.index') }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Grades & Results</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('teacher.attendance.*') ? 'active' : '' }}" href="{{ route('teacher.attendance.index') }}">
                    <i class="fas fa-user-check"></i>
                    <span>Attendance</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('teacher.courses.*') ? 'active' : '' }}" href="{{ route('teacher.courses.index') }}">
                    <i class="fas fa-book"></i>
                    <span>My Courses</span>
                </a>
            </li>
            
            <!-- Divider -->
            <li class="nav-item my-3">
                <hr class="text-white-50">
            </li>
            
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('teacher.reports.*') ? 'active' : '' }}" href="{{ route('teacher.reports.index') }}">
                    <i class="fas fa-chart-bar"></i>
                    <span>Reports</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('teacher.settings.*') ? 'active' : '' }}" href="{{ route('teacher.settings.index') }}">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </li>
        </ul>

        <!-- Sidebar Footer -->
        <div class="mt-auto pt-4">
            <div class="text-center">
                <div class="user-info mb-3">
                    <div class="bg-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 40px; height: 40px;">
                        <i class="fas fa-user text-success"></i>
                    </div>
                    <div class="text-white">
                        <div class="fw-bold small">{{ Auth::user()->name }}</div>
                        <small class="text-white-50">{{ ucfirst(Auth::user()->role) }}</small>
                    </div>
                </div>
                <small class="text-white-50">Teacher Panel v1.0</small>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Sidebar Toggle Button -->
<button class="btn btn-primary d-md-none position-fixed" id="sidebarToggle" style="top: 15px; left: 15px; z-index: 1050;">
    <i class="fas fa-bars"></i>
</button>

<!-- Mobile Sidebar Overlay -->
<div class="sidebar-overlay d-md-none" id="sidebarOverlay"></div>

<style>
/* Force sidebar isolation */
.sidebar-modern {
    background: var(--sidebar-bg) !important;
    height: 100vh !important;
    width: 250px !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    z-index: 1000 !important;
    box-shadow: 4px 0 20px rgba(0,0,0,0.1) !important;
    border-right: 1px solid rgba(255,255,255,0.1) !important;
    transition: all 0.3s ease;
    scrollbar-width: thin;
    scrollbar-color: #10b981 rgba(255,255,255,0.1);
    scroll-behavior: smooth;
    margin: 0 !important;
    padding: 0 !important;
}

/* Custom scrollbar for sidebar */
.sidebar-modern::-webkit-scrollbar {
    width: 8px;
}

.sidebar-modern::-webkit-scrollbar-track {
    background: rgba(255,255,255,0.05);
    border-radius: 4px;
    margin: 10px 0;
}

.sidebar-modern::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    border-radius: 4px;
    transition: all 0.3s ease;
    border: 1px solid rgba(255,255,255,0.1);
}

.sidebar-modern::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #059669 0%, #047857 100%);
    transform: scale(1.1);
}

.sidebar-modern::-webkit-scrollbar-thumb:active {
    background: linear-gradient(135deg, #047857 0%, #065f46 100%);
}

.sidebar-modern .nav-link {
    color: rgba(255,255,255,0.8);
    font-weight: 500;
    padding: 12px 20px;
    margin: 5px 15px;
    border-radius: var(--border-radius);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
}

        .sidebar-modern .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            transition: left 0.3s ease;
            z-index: -1;
        }

.sidebar-modern .nav-link:hover::before,
.sidebar-modern .nav-link.active::before {
    left: 0;
}

        .sidebar-modern .nav-link:hover,
        .sidebar-modern .nav-link.active {
            color: white;
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

.sidebar-modern .nav-link i {
    width: 20px;
    margin-right: 10px;
    font-size: 1.1rem;
}

.sidebar-modern .nav-link span {
    font-size: 0.95rem;
}

.sidebar-brand {
    padding: 20px 0;
    margin-bottom: 20px;
    background: rgba(255,255,255,0.05);
    border-radius: 8px;
}

.user-info {
    padding: 15px;
    background: rgba(255,255,255,0.05);
    border-radius: var(--border-radius);
    border: 1px solid rgba(255,255,255,0.1);
}

/* Mobile responsive sidebar */
@media (max-width: 768px) {
    .sidebar-modern {
        position: fixed;
        top: 0;
        left: -280px;
        width: 280px;
        height: 100vh;
        z-index: 1050;
        transition: left 0.3s ease;
        box-shadow: 4px 0 20px rgba(0,0,0,0.1);
    }

    .sidebar-modern.show {
        left: 0;
    }

    .sidebar-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 1040;
        display: none;
    }

    .sidebar-overlay.show {
        display: block;
    }

    .main-content {
        margin-left: 0 !important;
    }
}

/* Sidebar animations */
@keyframes slideInLeft {
    from {
        transform: translateX(-100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.sidebar-modern {
    animation: slideInLeft 0.3s ease-out;
}

/* Hover effects for better UX */
.sidebar-modern .nav-link:hover {
    background: rgba(255,255,255,0.1);
}

        .sidebar-modern .nav-link.active {
            background: rgba(16, 185, 129, 0.2);
            border-left: 3px solid #10b981;
        }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (sidebarToggle && sidebar && sidebarOverlay) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
        });

        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        });
    }
});
</script>

@props(['currentRoute' => ''])

<!-- Modern Sidebar -->
<nav id="sidebar" class="sidebar-modern">
    <div class="position-sticky pt-4 px-3 d-flex flex-column h-100">
        <!-- Sidebar Brand -->
        <div class="text-center mb-4">
            <div class="sidebar-brand">
                <i class="fas fa-user-graduate fa-2x text-white mb-2"></i>
                <div class="text-white-50 small">Student Portal</div>
            </div>
        </div>

        <!-- Navigation Menu -->
        <ul class="nav flex-column flex-grow-1">
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}" href="{{ route('student.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('student.courses.*') ? 'active' : '' }}" href="{{ route('student.courses.index') }}">
                    <i class="fas fa-book"></i>
                    <span>My Courses</span>
                </a>
            </li>
            
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('student.assignments.*') ? 'active' : '' }}" href="{{ route('student.assignments.index') }}">
                    <i class="fas fa-file-alt"></i>
                    <span>Assignments</span>
                </a>
            </li>
            
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('student.grades.*') ? 'active' : '' }}" href="{{ route('student.grades.index') }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Grades & Results</span>
                </a>
            </li>
            
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('student.timetable.*') ? 'active' : '' }}" href="{{ route('student.timetable.index') }}">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Class Schedule</span>
                </a>
            </li>
            
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('student.attendance.*') ? 'active' : '' }}" href="{{ route('student.attendance.index') }}">
                    <i class="fas fa-user-check"></i>
                    <span>Attendance</span>
                </a>
            </li>
            
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('student.courses.lessons') ? 'active' : '' }}" href="{{ route('student.courses.lessons') }}">
                    <i class="fas fa-chalkboard"></i>
                    <span>Lessons</span>
                </a>
            </li>
            
            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('student.payments.*') ? 'active' : '' }}" href="{{ route('student.payments.index') }}">
                    <i class="fas fa-credit-card"></i>
                    <span>Payments</span>
                </a>
            </li>
        </ul>

        <!-- Bottom Section -->
        <div class="mt-auto pb-4">
            <!-- Quick Actions -->
            <div class="px-3 mb-3">
                <h6 class="text-white-50 small text-uppercase fw-bold mb-2">Quick Actions</h6>
                <div class="d-grid gap-2">
                    <a href="{{ route('student.timetable.today') }}" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-calendar-day me-1"></i>
                        Today's Classes
                    </a>
                    <a href="{{ route('student.assignments.index') }}" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-plus me-1"></i>
                        Submit Assignment
                    </a>
                </div>
            </div>

            <!-- Student Info -->
            <div class="px-3">
                <div class="card bg-dark border-0">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-3">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="text-white fw-bold small">{{ Auth::user()->name ?? 'Student' }}</div>
                                <div class="text-white-50 small">
                                    @if(Auth::user() && Auth::user()->student)
                                        Student ID: {{ Auth::user()->student->student_id ?? 'N/A' }}
                                    @else
                                        Student
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>


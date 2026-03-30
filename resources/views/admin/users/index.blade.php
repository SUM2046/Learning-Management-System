@extends('layouts.admin')

@section('content')
            <!-- Users Management Header -->
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2 text-primary"><i class="fas fa-users me-2"></i>User Management</h1>
                <button class="btn btn-modern btn-primary-modern" onclick="showAddUserModal()">
                    <i class="fas fa-plus me-2"></i>Add New User
                </button>
            </div>

            <!-- Search Bar, Filters, Per Page Selector, and Bulk Actions -->
            <div class="row mb-3">
                <!-- Search Bar -->
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" id="searchInput" placeholder="Search by name, email, ID, batch, department..." value="{{ $search }}" onkeyup="performSearch()">
                        <button class="btn btn-outline-secondary" type="button" onclick="clearSearch()" id="clearSearchBtn" style="display: {{ $search ? 'block' : 'none' }};">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>

                <!-- Filters and Actions -->
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-primary {{ $roleFilter === '' || $roleFilter === 'all' ? 'active' : '' }}" onclick="filterUsers('all')">All Users</button>
                                <button type="button" class="btn btn-outline-danger {{ $roleFilter === 'admin' ? 'active' : '' }}" onclick="filterUsers('admin')">Admins</button>
                                <button type="button" class="btn btn-outline-success {{ $roleFilter === 'teacher' ? 'active' : '' }}" onclick="filterUsers('teacher')">Teachers</button>
                                <button type="button" class="btn btn-outline-info {{ $roleFilter === 'student' ? 'active' : '' }}" onclick="filterUsers('student')">Students</button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center justify-content-end gap-2">
                                <!-- Bulk Actions -->
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-tasks me-1"></i>Bulk Actions
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#" onclick="showBulkImportModal()"><i class="fas fa-upload me-2"></i>Import Users</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="{{ route('admin.users.export', 'all') }}"><i class="fas fa-download me-2"></i>Export All Users</a></li>
                                        <li><a class="dropdown-item" href="{{ route('admin.users.export', 'students') }}"><i class="fas fa-download me-2"></i>Export Students</a></li>
                                        <li><a class="dropdown-item" href="{{ route('admin.users.export', 'teachers') }}"><i class="fas fa-download me-2"></i>Export Teachers</a></li>
                                    </ul>
                                </div>

                                <!-- Per Page Selector -->
                                <div class="d-flex align-items-center">
                                    <label class="form-label me-2 mb-0 fw-bold">Show:</label>
                                    <select class="form-select form-select-sm" style="width: auto;" onchange="changePerPage(this.value)">
                                        <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                                        <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                                        <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                                        <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                                    </select>
                                    <span class="ms-2 text-muted">per page</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search Results Info -->
            @if($search)
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="fas fa-search me-2"></i>
                <strong>Search Results:</strong> Found {{ $users->total() }} user{{ $users->total() !== 1 ? 's' : '' }} matching "{{ $search }}"
                <button type="button" class="btn-close" onclick="clearSearch()" aria-label="Close"></button>
            </div>
            @endif

            <!-- Users Table -->
            <div class="card-modern">
                <div class="card-body-modern">
                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-user me-2"></i>Name</th>
                                    <th><i class="fas fa-envelope me-2"></i>Email</th>
                                    <th><i class="fas fa-user-tag me-2"></i>Role</th>
                                    <th><i class="fas fa-circle me-2"></i>Status</th>
                                    <th><i class="fas fa-id-card me-2"></i>Profile Details</th>
                                    <th><i class="fas fa-cogs me-2"></i>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="users-table-body">
                                @foreach($users as $user)
                                <tr class="user-row" data-role="{{ $user->role }}">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-{{ $user->role === 'admin' ? 'primary' : ($user->role === 'teacher' ? 'success' : 'info') }} rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                                <i class="fas fa-{{ $user->role === 'admin' ? 'user-shield' : ($user->role === 'teacher' ? 'chalkboard-teacher' : 'user-graduate') }} text-white"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $user->name }}</div>
                                                <small class="text-muted">{{ '@'.$user->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'teacher' ? 'success' : 'info') }} px-3 py-2">
                                            <i class="fas fa-{{ $user->role === 'admin' ? 'user-shield' : ($user->role === 'teacher' ? 'chalkboard-teacher' : 'user-graduate') }} me-1"></i>
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $user->status === 'active' ? 'success' : ($user->status === 'suspended' ? 'warning' : 'secondary') }} px-3 py-2">
                                            <i class="fas fa-{{ $user->status === 'active' ? 'circle' : ($user->status === 'suspended' ? 'ban' : 'pause-circle') }} me-1"></i>
                                            {{ ucfirst($user->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($user->role === 'student' && $user->student)
                                            <div class="small">
                                                <strong class="text-primary">ID:</strong> {{ $user->student->student_id }}<br>
                                                <strong class="text-success">Batch:</strong> 
                                                @if($user->student->studentEnrollments->count() > 0)
                                                    @foreach($user->student->studentEnrollments as $enrollment)
                                                        @if($enrollment->batch)
                                                            {{ $enrollment->batch->batch_id . ' - ' . ($enrollment->batch->degree ? $enrollment->batch->degree->name : 'Standalone Courses') }}
                                                            @if(!$loop->last), @endif
                                                        @endif
                                                    @endforeach
                                                @elseif($user->student->batch)
                                                    {{ $user->student->batch }}
                                                @else
                                                    No Batch
                                                @endif<br>
                                                <strong class="text-info">Enrolled:</strong> {{ $user->student->enrollment_date ? \Carbon\Carbon::parse($user->student->enrollment_date)->format('M d, Y') : 'N/A' }}
                                            </div>
                                        @elseif($user->role === 'teacher' && $user->teacher)
                                            <div class="small">
                                                <strong class="text-primary">ID:</strong> {{ $user->teacher->teacher_id }}<br>
                                                <strong class="text-success">Dept:</strong> {{ $user->teacher->department ?: 'N/A' }}<br>
                                                <strong class="text-info">Specialization:</strong> {{ $user->teacher->specialization ?: 'N/A' }}
                                            </div>
                                        @else
                                            <em class="text-muted">Basic user account</em>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-primary btn-modern" onclick="viewUser({{ $user->id }})" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-secondary btn-modern" onclick="editUser({{ $user->id }})" title="Edit User">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-{{ $user->status === 'suspended' ? 'success' : 'warning' }} btn-modern" onclick="suspendUser({{ $user->id }})" title="{{ $user->status === 'suspended' ? 'Activate User' : 'Suspend User' }}">
                                                <i class="fas fa-{{ $user->status === 'suspended' ? 'check' : 'ban' }}"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger btn-modern" onclick="deleteUser({{ $user->id }})" title="Delete User">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $users->links() }}
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content card-modern">
            <div class="card-header-modern">
                <h5 class="modal-title mb-0"><i class="fas fa-plus me-2"></i>Add New User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body card-body-modern">
                <form id="addUserForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Full Name</label>
                            <input type="text" class="form-control form-control-lg" name="name" placeholder="Enter full name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Email Address</label>
                            <input type="email" class="form-control form-control-lg" name="email" placeholder="Enter email address" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">User Role</label>
                            <select class="form-control form-control-lg" name="role" required>
                                <option value="">Select Role</option>
                                <option value="student">🎓 Student</option>
                                <option value="teacher">👨‍🏫 Teacher</option>
                                <option value="admin">🛡️ Administrator</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Password</label>
                            <input type="password" class="form-control form-control-lg" name="password" placeholder="Enter password" required>
                        </div>
                    </div>

                    <!-- Role-specific fields -->
                    <div id="studentFields" class="role-fields" style="display: none;">
                        <hr class="my-4">
                        <h6 class="text-primary mb-3"><i class="fas fa-user-graduate me-2"></i>Student Information</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Student ID</label>
                                <input type="text" class="form-control" name="student_id" placeholder="Auto-generated">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Note</label>
                                <div class="alert alert-info mb-0">
                                    <small><i class="fas fa-info-circle me-1"></i>Batch assignment will be done through enrollments after student creation.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="teacherFields" class="role-fields" style="display: none;">
                        <hr class="my-4">
                        <h6 class="text-success mb-3"><i class="fas fa-chalkboard-teacher me-2"></i>Teacher Information</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Teacher ID</label>
                                <input type="text" class="form-control" name="teacher_id" placeholder="Auto-generated">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Department</label>
                                <input type="text" class="form-control" name="department" placeholder="e.g., Computer Science">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Specialization</label>
                                <input type="text" class="form-control" name="specialization" placeholder="e.g., Web Development">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-modern" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cancel
                </button>
                <button type="button" class="btn btn-modern btn-primary-modern" onclick="addUser()">
                    <i class="fas fa-save me-2"></i>Add User
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.card-modern {
    transition: transform 0.2s;
}

.card-modern:hover {
    transform: translateY(-2px);
}
</style>

<script>
// Toast notification functions
function showSuccessToast(message) {
    showToast(message, 'success');
}

function showErrorToast(message) {
    showToast(message, 'error');
}

function showToast(message, type) {
    const toastHtml = `
        <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;

    const toastContainer = document.getElementById('toast-container') || createToastContainer();
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);

    const toastElement = toastContainer.lastElementChild;
    const toast = new bootstrap.Toast(toastElement);
    toast.show();

    // Remove toast after it's hidden
    toastElement.addEventListener('hidden.bs.toast', function() {
        this.remove();
    });
}

function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'toast-container position-fixed top-0 end-0 p-3';
    container.style.zIndex = '9999';
    document.body.appendChild(container);
    return container;
}

let currentFilter = 'all';

function filterUsers(role) {
    currentFilter = role;

    // Update button states
    document.querySelectorAll('.btn-group .btn').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.classList.add('active');

    // Filter table rows
    const rows = document.querySelectorAll('.user-row');
    rows.forEach(row => {
        if (role === 'all' || row.dataset.role === role) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function showAddUserModal() {
    const modal = new bootstrap.Modal(document.getElementById('addUserModal'));
    modal.show();
}

function viewUser(userId) {
    // Fetch user details and show in modal
    fetch(`/admin/users/${userId}`)
        .then(response => response.json())
        .then(data => {
            // Create a simple view modal
            const modalHtml = `
                <div class="modal fade" id="viewUserModal" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content card-modern">
                            <div class="card-header-modern">
                                <h5 class="modal-title"><i class="fas fa-user me-2"></i>User Details</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-4 text-center">
                                        <div class="bg-${data.role === 'admin' ? 'primary' : (data.role === 'teacher' ? 'success' : 'info')} rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                                            <i class="fas fa-${data.role === 'admin' ? 'user-shield' : (data.role === 'teacher' ? 'chalkboard-teacher' : 'user-graduate')} text-white fa-2x"></i>
                                        </div>
                                        <h5>${data.name}</h5>
                                        <span class="badge bg-${data.role === 'admin' ? 'danger' : (data.role === 'teacher' ? 'success' : 'info')}">${ucfirst(data.role)}</span>
                                    </div>
                                    <div class="col-md-8">
                                        <h6>Basic Information</h6>
                                        <p><strong>Email:</strong> ${data.email}</p>
                                        <p><strong>Role:</strong> ${ucfirst(data.role)}</p>
                                        <p><strong>Joined:</strong> ${new Date(data.created_at).toLocaleDateString()}</p>

                                        ${data.student ? `
                                            <h6 class="mt-3">Student Details</h6>
                                            <p><strong>Student ID:</strong> ${data.student.student_id}</p>
                                            <p><strong>Batch:</strong> ${data.student.student_enrollments && data.student.student_enrollments.length > 0 ? 
                                                data.student.student_enrollments.map(enrollment => 
                                                    enrollment.batch ? enrollment.batch.batch_id + ' - ' + (enrollment.batch.degree ? enrollment.batch.degree.name : 'Standalone Courses') : 'No Batch'
                                                ).join(', ') : 
                                                (data.student.batch || 'No Batch')}</p>
                                            <p><strong>Enrollment Date:</strong> ${data.student.enrollment_date ? new Date(data.student.enrollment_date).toLocaleDateString() : 'N/A'}</p>
                                        ` : ''}

                                        ${data.teacher ? `
                                            <h6 class="mt-3">Teacher Details</h6>
                                            <p><strong>Teacher ID:</strong> ${data.teacher.teacher_id}</p>
                                            <p><strong>Department:</strong> ${data.teacher.department || 'N/A'}</p>
                                            <p><strong>Specialization:</strong> ${data.teacher.specialization || 'N/A'}</p>
                                            <p><strong>Hire Date:</strong> ${data.teacher.hire_date ? new Date(data.teacher.hire_date).toLocaleDateString() : 'N/A'}</p>
                                        ` : ''}
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-modern" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-modern btn-primary-modern" onclick="editUser(${data.id})">Edit User</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            document.body.insertAdjacentHTML('beforeend', modalHtml);
            const modal = new bootstrap.Modal(document.getElementById('viewUserModal'));
            modal.show();

            // Remove modal from DOM after hiding
            document.getElementById('viewUserModal').addEventListener('hidden.bs.modal', function() {
                this.remove();
            });
        })
        .catch(error => {
            alert('Error loading user details');
            console.error(error);
        });
}

function editUser(userId) {
    // Close view modal if open
    const viewModal = document.getElementById('viewUserModal');
    if (viewModal) {
        bootstrap.Modal.getInstance(viewModal).hide();
    }

    // Fetch user data and populate edit modal
    fetch(`/admin/users/${userId}/edit`)
        .then(response => response.json())
        .then(data => {
            // Populate the add user modal with edit data
            document.getElementById('addUserForm').querySelector('[name="name"]').value = data.name;
            document.getElementById('addUserForm').querySelector('[name="email"]').value = data.email;
            document.getElementById('addUserForm').querySelector('[name="role"]').value = data.role;

            // Handle role-specific fields
            const roleSelect = document.getElementById('addUserForm').querySelector('[name="role"]');
            roleSelect.dispatchEvent(new Event('change'));

            if (data.role === 'student' && data.student) {
                document.getElementById('addUserForm').querySelector('[name="student_id"]').value = data.student.student_id;
            } else if (data.role === 'teacher' && data.teacher) {
                document.getElementById('addUserForm').querySelector('[name="teacher_id"]').value = data.teacher.teacher_id;
                document.getElementById('addUserForm').querySelector('[name="department"]').value = data.teacher.department || '';
                document.getElementById('addUserForm').querySelector('[name="specialization"]').value = data.teacher.specialization || '';
            }

            // Change modal title and button
            document.querySelector('#addUserModal .modal-title').innerHTML = '<i class="fas fa-edit me-2"></i>Edit User';
            document.querySelector('#addUserModal .btn-primary-modern').innerHTML = '<i class="fas fa-save me-2"></i>Update User';
            document.querySelector('#addUserModal .btn-primary-modern').onclick = () => updateUser(userId);

            const modal = new bootstrap.Modal(document.getElementById('addUserModal'));
            modal.show();
        })
        .catch(error => {
            alert('Error loading user data');
            console.error(error);
        });
}

function updateUser(userId) {
    const form = document.getElementById('addUserForm');
    const formData = new FormData(form);

    fetch(`/admin/users/${userId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-HTTP-Method-Override': 'PUT'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSuccessToast(data.message);
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showErrorToast('Error updating user');
        }
    })
    .catch(error => {
        showErrorToast('Error updating user');
        console.error(error);
    });
}

function suspendUser(userId) {
    if (confirm('Are you sure you want to suspend this user?')) {
        fetch(`/admin/users/${userId}/suspend`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccessToast(data.message);
                setTimeout(() => {
                    location.reload();
                }, 1500);
            } else {
                showErrorToast('Error suspending user');
            }
        })
        .catch(error => {
            showErrorToast('Error suspending user');
            console.error(error);
        });
    }
}

function deleteUser(userId) {
    if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
        fetch(`/admin/users/${userId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccessToast(data.message);
                setTimeout(() => {
                    location.reload();
                }, 1500);
            } else {
                showErrorToast('Error deleting user');
            }
        })
        .catch(error => {
            showErrorToast('Error deleting user');
            console.error(error);
        });
    }
}

function addUser() {
    const form = document.getElementById('addUserForm');
    const formData = new FormData(form);

    fetch('/admin/users', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSuccessToast(data.message);
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showErrorToast('Error creating user');
        }
    })
    .catch(error => {
        showErrorToast('Error creating user');
        console.error(error);
    });
}

function resetAddUserModal() {
    const form = document.getElementById('addUserForm');
    form.reset();
    document.querySelector('#addUserModal .modal-title').innerHTML = '<i class="fas fa-plus me-2"></i>Add New User';
    document.querySelector('#addUserModal .btn-primary-modern').innerHTML = '<i class="fas fa-save me-2"></i>Add User';
    document.querySelector('#addUserModal .btn-primary-modern').onclick = addUser;

    // Hide role-specific fields
    document.querySelectorAll('.role-fields').forEach(field => {
        field.style.display = 'none';
    });
}

// Reset modal when closed
document.getElementById('addUserModal').addEventListener('hidden.bs.modal', resetAddUserModal);

// Show/hide role-specific fields
document.querySelector('select[name="role"]').addEventListener('change', function() {
    const role = this.value;
    document.querySelectorAll('.role-fields').forEach(field => {
        field.style.display = 'none';
    });
    if (role === 'student') {
        document.getElementById('studentFields').style.display = 'block';
    } else if (role === 'teacher') {
        document.getElementById('teacherFields').style.display = 'block';
    }
});

function changePerPage(perPage) {
    const url = new URL(window.location);
    url.searchParams.set('per_page', perPage);
    // Preserve search and role filter
    const searchInput = document.getElementById('searchInput').value;
    const currentRole = getCurrentRoleFilter();
    if (searchInput) url.searchParams.set('search', searchInput);
    if (currentRole && currentRole !== 'all') url.searchParams.set('role', currentRole);
    window.location.href = url.toString();
}

function performSearch() {
    const searchTerm = document.getElementById('searchInput').value.trim();
    const clearBtn = document.getElementById('clearSearchBtn');

    // Show/hide clear button
    clearBtn.style.display = searchTerm ? 'block' : 'none';

    // Debounce search to avoid too many requests
    clearTimeout(window.searchTimeout);
    window.searchTimeout = setTimeout(() => {
        const url = new URL(window.location);
        const currentRole = getCurrentRoleFilter();

        if (searchTerm) {
            url.searchParams.set('search', searchTerm);
        } else {
            url.searchParams.delete('search');
        }

        // Preserve role filter and per page
        if (currentRole && currentRole !== 'all') url.searchParams.set('role', currentRole);
        const perPage = url.searchParams.get('per_page') || '10';
        url.searchParams.set('per_page', perPage);

        window.location.href = url.toString();
    }, 500); // 500ms delay
}

function clearSearch() {
    document.getElementById('searchInput').value = '';
    document.getElementById('clearSearchBtn').style.display = 'none';

    const url = new URL(window.location);
    url.searchParams.delete('search');

    // Preserve other filters
    const currentRole = getCurrentRoleFilter();
    if (currentRole && currentRole !== 'all') url.searchParams.set('role', currentRole);
    const perPage = url.searchParams.get('per_page') || '10';
    url.searchParams.set('per_page', perPage);

    window.location.href = url.toString();
}

function getCurrentRoleFilter() {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('role') || 'all';
}

function showBulkImportModal() {
    const modalHtml = `
        <div class="modal fade" id="bulkImportModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content card-modern">
                    <div class="card-header-modern">
                        <h5 class="modal-title mb-0"><i class="fas fa-upload me-2"></i>Bulk Import Users</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body card-body-modern">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Import Instructions:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Upload an Excel file (.xlsx, .xls) or CSV file</li>
                                <li>First row should contain column headers</li>
                                <li>Required columns: name, email, role</li>
                                <li>Optional columns: password, status, student_id, teacher_id, batch, department, specialization</li>
                            </ul>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Choose File</label>
                            <input type="file" class="form-control" id="importFile" accept=".xlsx,.xls,.csv">
                        </div>

                        <div class="mb-3">
                            <a href="#" onclick="downloadSampleTemplate()" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-download me-2"></i>Download Sample Template
                            </a>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-modern" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Cancel
                        </button>
                        <button type="button" class="btn btn-modern btn-primary-modern" onclick="importUsers()">
                            <i class="fas fa-upload me-2"></i>Import Users
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', modalHtml);
    const modal = new bootstrap.Modal(document.getElementById('bulkImportModal'));
    modal.show();

    document.getElementById('bulkImportModal').addEventListener('hidden.bs.modal', function() {
        this.remove();
    });
}

function downloadSampleTemplate() {
    // Create sample data
    const sampleData = [
        ['name', 'email', 'password', 'role', 'status', 'student_id', 'batch', 'teacher_id', 'department', 'specialization'],
        ['John Doe', 'john@example.com', 'password123', 'student', 'active', 'STU0001', '2024-A', '', '', ''],
        ['Jane Smith', 'jane@example.com', 'password123', 'teacher', 'active', '', '', 'TCH0001', 'Computer Science', 'Web Development'],
        ['Admin User', 'admin@example.com', 'password123', 'admin', 'active', '', '', '', '', '']
    ];

    // Create workbook and worksheet
    const wb = XLSX.utils.book_new();
    const ws = XLSX.utils.aoa_to_sheet(sampleData);

    // Auto-size columns
    const colWidths = [
        {wch: 15}, // name
        {wch: 20}, // email
        {wch: 12}, // password
        {wch: 8},  // role
        {wch: 8},  // status
        {wch: 10}, // student_id
        {wch: 8},  // batch
        {wch: 10}, // teacher_id
        {wch: 15}, // department
        {wch: 15}  // specialization
    ];
    ws['!cols'] = colWidths;

    XLSX.utils.book_append_sheet(wb, ws, 'Users');
    XLSX.writeFile(wb, 'sample_users_template.xlsx');
}

function importUsers() {
    const fileInput = document.getElementById('importFile');
    const file = fileInput.files[0];

    if (!file) {
        showErrorToast('Please select a file to import');
        return;
    }

    const formData = new FormData();
    formData.append('file', file);

    // Show loading state
    const importBtn = document.querySelector('#bulkImportModal .btn-primary-modern');
    const originalText = importBtn.innerHTML;
    importBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Importing...';
    importBtn.disabled = true;

    fetch('/admin/users/import', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSuccessToast(data.message);
            bootstrap.Modal.getInstance(document.getElementById('bulkImportModal')).hide();
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showErrorToast(data.message || 'Import failed');
        }
    })
    .catch(error => {
        showErrorToast('Import failed. Please check your file format.');
        console.error(error);
    })
    .finally(() => {
        // Reset button state
        importBtn.innerHTML = originalText;
        importBtn.disabled = false;
    });
}
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
@endsection
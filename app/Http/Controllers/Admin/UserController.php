<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Imports\UsersImport;
use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;

        $search = $request->get('search', '');
        $roleFilter = $request->get('role', '');

        $query = User::with(['student.studentEnrollments.batch.degree', 'teacher']);

        // Apply search filter
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhereHas('student', function ($studentQuery) use ($search) {
                      $studentQuery->where('student_id', 'like', '%' . $search . '%')
                                   ->orWhere('batch', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('teacher', function ($teacherQuery) use ($search) {
                      $teacherQuery->where('teacher_id', 'like', '%' . $search . '%')
                                   ->orWhere('department', 'like', '%' . $search . '%')
                                   ->orWhere('specialization', 'like', '%' . $search . '%');
                  });
            });
        }

        // Apply role filter
        if (!empty($roleFilter) && $roleFilter !== 'all') {
            $query->where('role', $roleFilter);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return view('admin.users.index', compact('users', 'perPage', 'search', 'roleFilter'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,teacher,student',
            'student_id' => 'nullable|string|unique:students',
            'teacher_id' => 'nullable|string|unique:teachers',
            'department' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ]);

            if ($request->role === 'student') {
                Student::create([
                    'user_id' => $user->id,
                    'student_id' => $request->student_id ?: 'STU' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                    'enrollment_date' => now(),
                ]);
            } elseif ($request->role === 'teacher') {
                Teacher::create([
                    'user_id' => $user->id,
                    'teacher_id' => $request->teacher_id ?: 'TCH' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                    'department' => $request->department,
                    'specialization' => $request->specialization,
                    'hire_date' => now(),
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'User created successfully!'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::with(['student', 'teacher'])->findOrFail($id);
        return response()->json($user);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::with(['student.studentEnrollments.batch.degree', 'teacher'])->findOrFail($id);
        return response()->json($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:admin,teacher,student',
            'student_id' => ['nullable', 'string', Rule::unique('students')->ignore($user->student->id ?? null)],
            'teacher_id' => ['nullable', 'string', Rule::unique('teachers')->ignore($user->teacher->id ?? null)],
            'department' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request, $user) {
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'role' => $request->role,
            ]);

            if ($request->role === 'student') {
                if ($user->student) {
                    $user->student->update([
                        'student_id' => $request->student_id ?: $user->student->student_id,
                    ]);
                } else {
                    // Remove teacher record if exists
                    if ($user->teacher) {
                        $user->teacher->delete();
                    }
                    Student::create([
                        'user_id' => $user->id,
                        'student_id' => $request->student_id ?: 'STU' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                        'enrollment_date' => now(),
                    ]);
                }
            } elseif ($request->role === 'teacher') {
                if ($user->teacher) {
                    $user->teacher->update([
                        'teacher_id' => $request->teacher_id ?: $user->teacher->teacher_id,
                        'department' => $request->department,
                        'specialization' => $request->specialization,
                    ]);
                } else {
                    // Remove student record if exists
                    if ($user->student) {
                        $user->student->delete();
                    }
                    Teacher::create([
                        'user_id' => $user->id,
                        'teacher_id' => $request->teacher_id ?: 'TCH' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                        'department' => $request->department,
                        'specialization' => $request->specialization,
                        'hire_date' => now(),
                    ]);
                }
            } else {
                // Admin role - remove any student/teacher records
                if ($user->student) {
                    $user->student->delete();
                }
                if ($user->teacher) {
                    $user->teacher->delete();
                }
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully!'
        ]);
    }

    /**
     * Suspend the specified user.
     */
    public function suspend(string $id)
    {
        $user = User::findOrFail($id);

        $newStatus = $user->status === 'suspended' ? 'active' : 'suspended';
        $user->update(['status' => $newStatus]);

        $message = $newStatus === 'suspended' ? 'User suspended successfully!' : 'User activated successfully!';

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        DB::transaction(function () use ($user) {
            if ($user->student) {
                $user->student->delete();
            }
            if ($user->teacher) {
                $user->teacher->delete();
            }
            $user->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully!'
        ]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            Excel::import(new UsersImport, $request->file('file'));

            return response()->json([
                'success' => true,
                'message' => 'Users imported successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Import failed: ' . $e->getMessage()
            ], 422);
        }
    }

    public function export(Request $request)
    {
        $role = $request->get('role', 'all');

        if ($role === 'all') {
            return Excel::download(new UsersExport, 'all_users_' . date('Y-m-d') . '.xlsx');
        } elseif ($role === 'students') {
            $users = User::with('student')->where('role', 'student')->get();
            return Excel::download(new class($users) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings {
                private $users;
                public function __construct($users) { $this->users = $users; }
                public function collection() { return $this->users; }
                public function headings(): array { return ['Name', 'Email', 'Student ID', 'Batch', 'Status', 'Created At']; }
            }, 'students_' . date('Y-m-d') . '.xlsx');
        } elseif ($role === 'teachers') {
            $users = User::with('teacher')->where('role', 'teacher')->get();
            return Excel::download(new class($users) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings {
                private $users;
                public function __construct($users) { $this->users = $users; }
                public function collection() { return $this->users; }
                public function headings(): array { return ['Name', 'Email', 'Teacher ID', 'Department', 'Specialization', 'Status', 'Created At']; }
            }, 'teachers_' . date('Y-m-d') . '.xlsx');
        }

        return Excel::download(new UsersExport, 'users_' . date('Y-m-d') . '.xlsx');
    }
}

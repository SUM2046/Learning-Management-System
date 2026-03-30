<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentEnrollment;
use App\Models\StudentCourse;
use App\Models\Student;
use App\Models\Batch;
use App\Models\Degree;
use App\Models\Course;
use App\Models\InstallmentPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of enrollments
     */
    public function index(Request $request)
    {
        $query = StudentEnrollment::with(['student.user', 'batch.courses', 'degree', 'studentCourses.course']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('student.user', function($studentQuery) use ($search) {
                    $studentQuery->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('batch', function($batchQuery) use ($search) {
                    $batchQuery->where('batch_id', 'like', "%{$search}%");
                })
                ->orWhereHas('degree', function($degreeQuery) use ($search) {
                    $degreeQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

        // Filter by status
        if ($request->filled('status_filter')) {
            $query->where('status', $request->status_filter);
        }

        // Filter by batch
        if ($request->filled('batch_filter')) {
            $query->where('batch_id', $request->batch_filter);
        }

        // Filter by degree
        if ($request->filled('degree_filter')) {
            $query->where('degree_id', $request->degree_filter);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 10);
        $enrollments = $query->paginate($perPage)->withQueryString();

        $batches = Batch::with('degree')->get();
        $degrees = Degree::all();

        return view('admin.enrollments.index', compact('enrollments', 'batches', 'degrees'));
    }

    /**
     * Show the form for creating a new enrollment
     */
    public function create(Request $request)
    {
        $students = Student::with('user')->get();
        $batches = Batch::with('degree')->get();
        $degrees = Degree::all();
        
        // Get all courses for additional courses section
        // In the view, we'll filter out batch courses via JavaScript
        $courses = Course::with('teacher.user')->get();
        $installmentPlans = InstallmentPlan::active()->get();

        return view('admin.enrollments.create', compact('students', 'batches', 'degrees', 'courses', 'installmentPlans'));
    }

    /**
     * Store a newly created enrollment
     */
    public function store(Request $request)
    {
        // Debug: Log the incoming request data
        \Log::info('Enrollment store request:', [
            'batch_courses' => $request->input('batch_courses', []),
            'additional_courses' => $request->input('additional_courses', []),
            'payment_type' => $request->input('payment_type'),
            'student_id' => $request->input('student_id'),
            'batch_id' => $request->input('batch_id'),
            'degree_id' => $request->input('degree_id'),
            'total_fee' => $request->input('total_fee'),
            'all_data' => $request->all()
        ]);

        try {
            $request->validate([
                'student_id' => 'required|exists:students,id',
                'batch_id' => 'required|exists:batches,id',
                'degree_id' => 'required|exists:degrees,id',
                'enrollment_date' => 'required|date',
                'start_date' => 'nullable|date|after_or_equal:enrollment_date',
                'end_date' => 'nullable|date|after:start_date',
                'total_fee' => 'required|numeric|min:0',
                'payment_type' => 'required|in:full,installment',
                'installment_plan_id' => 'required_if:payment_type,installment|exists:installment_plans,id',
                'first_payment_due' => 'required_if:payment_type,installment|date|after_or_equal:enrollment_date',
                'late_fee_percentage' => 'nullable|numeric|min:0|max:100',
                'late_fee_fixed' => 'nullable|numeric|min:0',
                'grace_period_days' => 'nullable|integer|min:0',
                'batch_courses' => 'nullable|array',
                'batch_courses.*' => 'exists:courses,id',
                'additional_courses' => 'nullable|array',
                'additional_courses.*' => 'exists:courses,id',
                'notes' => 'nullable|string|max:1000',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Enrollment validation failed:', [
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);
            return redirect()->back()->withErrors($e->errors())->withInput();
        }

        DB::beginTransaction();
        try {
            // Create enrollment
            $enrollment = StudentEnrollment::create([
                'student_id' => $request->student_id,
                'batch_id' => $request->batch_id,
                'degree_id' => $request->degree_id,
                'status' => 'pending',
                'enrollment_date' => $request->enrollment_date,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'total_fee' => $request->total_fee,
                'paid_amount' => 0,
                'remaining_amount' => $request->total_fee,
                'payment_type' => $request->payment_type,
                'installment_plan_id' => $request->payment_type === 'installment' ? $request->installment_plan_id : null,
                'first_payment_due' => $request->payment_type === 'installment' ? $request->first_payment_due : null,
                'late_fee_percentage' => $request->late_fee_percentage ?? 0,
                'late_fee_fixed' => $request->late_fee_fixed ?? 0,
                'grace_period_days' => $request->grace_period_days ?? 0,
                'notes' => $request->notes,
            ]);

            // Create student course enrollments
            // Add batch courses
            if ($request->has('batch_courses')) {
                foreach ($request->batch_courses as $courseId) {
                    $course = Course::find($courseId);
                    if ($course) {
                        StudentCourse::create([
                            'student_id' => $request->student_id,
                            'course_id' => $courseId,
                            'enrollment_id' => $enrollment->id,
                            'status' => 'active',
                            'enrollment_date' => $request->enrollment_date,
                            'course_fee' => $course->price,
                            'paid_amount' => 0,
                            'remaining_amount' => $course->price,
                            'progress_percentage' => 0,
                        ]);
                    }
                }
            }

            // Add additional courses
            if ($request->has('additional_courses')) {
                foreach ($request->additional_courses as $courseId) {
                    $course = Course::find($courseId);
                    if ($course) {
                        StudentCourse::create([
                            'student_id' => $request->student_id,
                            'course_id' => $courseId,
                            'enrollment_id' => $enrollment->id,
                            'status' => 'active',
                            'enrollment_date' => $request->enrollment_date,
                            'course_fee' => $course->price,
                            'paid_amount' => 0,
                            'remaining_amount' => $course->price,
                            'progress_percentage' => 0,
                        ]);
                    }
                }
            }

            // Create installments if payment type is installment
            if ($request->payment_type === 'installment') {
                $enrollment->createInstallments();
            }

            DB::commit();
            return redirect()->route('admin.enrollments.index')->with('success', 'Enrollment created successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Enrollment creation failed:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            return redirect()->back()->with('error', 'Failed to create enrollment: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified enrollment
     */
    public function show(StudentEnrollment $enrollment)
    {
        $enrollment->load(['student.user', 'batch.courses', 'degree', 'studentCourses.course', 'payments']);

        return view('admin.enrollments.show', compact('enrollment'));
    }

    /**
     * Show the form for editing the enrollment
     */
    public function edit(StudentEnrollment $enrollment)
    {
        $students = Student::with('user')->get();
        $batches = Batch::with('degree')->get();
        $degrees = Degree::all();
        
        // Get all courses for additional courses section
        // In the view, we'll filter out batch courses via JavaScript
        $courses = Course::with('teacher.user')->get();
        
        $enrollment->load('studentCourses');

        return view('admin.enrollments.edit', compact('enrollment', 'students', 'batches', 'degrees', 'courses'));
    }

    /**
     * Update the specified enrollment
     */
    public function update(Request $request, StudentEnrollment $enrollment)
    {
        // Debug: Log the incoming request data
        \Log::info('Enrollment update request:', [
            'batch_courses' => $request->input('batch_courses', []),
            'additional_courses' => $request->input('additional_courses', []),
            'all_data' => $request->all()
        ]);

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'batch_id' => 'required|exists:batches,id',
            'degree_id' => 'required|exists:degrees,id',
            'status' => 'required|in:pending,active,completed,suspended,cancelled',
            'enrollment_date' => 'required|date',
            'start_date' => 'nullable|date|after_or_equal:enrollment_date',
            'end_date' => 'nullable|date|after:start_date',
            'total_fee' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
            'batch_courses' => 'nullable|array',
            'batch_courses.*' => 'exists:courses,id',
            'additional_courses' => 'nullable|array',
            'additional_courses.*' => 'exists:courses,id',
        ]);

        DB::transaction(function () use ($request, $enrollment) {
            // Update enrollment basic information
            $enrollment->update([
                'student_id' => $request->student_id,
                'batch_id' => $request->batch_id,
                'degree_id' => $request->degree_id,
                'status' => $request->status,
                'enrollment_date' => $request->enrollment_date,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'total_fee' => $request->total_fee,
                'paid_amount' => $request->paid_amount,
                'remaining_amount' => $request->total_fee - $request->paid_amount,
                'notes' => $request->notes,
            ]);

            // Get all course IDs that should be assigned to this enrollment
            $selectedCourseIds = array_merge(
                $request->input('batch_courses', []),
                $request->input('additional_courses', [])
            );

            // Remove student courses that are no longer selected for this enrollment
            StudentCourse::where('enrollment_id', $enrollment->id)
                        ->whereNotIn('course_id', $selectedCourseIds)
                        ->delete();

            // Add/Update batch courses
            if ($request->has('batch_courses')) {
                foreach ($request->batch_courses as $courseId) {
                    $course = Course::find($courseId);
                    if ($course) {
                        StudentCourse::updateOrCreate(
                            [
                                'student_id' => $request->student_id,
                                'course_id' => $courseId,
                            ],
                            [
                                'enrollment_id' => $enrollment->id,
                                'course_fee' => $course->price,
                                'status' => 'active',
                                'enrollment_date' => $request->enrollment_date,
                                'paid_amount' => 0,
                                'remaining_amount' => $course->price,
                                'progress_percentage' => 0,
                            ]
                        );
                    }
                }
            }

            // Add/Update additional courses
            if ($request->has('additional_courses')) {
                foreach ($request->additional_courses as $courseId) {
                    $course = Course::find($courseId);
                    if ($course) {
                        StudentCourse::updateOrCreate(
                            [
                                'student_id' => $request->student_id,
                                'course_id' => $courseId,
                            ],
                            [
                                'enrollment_id' => $enrollment->id,
                                'course_fee' => $course->price,
                                'status' => 'active',
                                'enrollment_date' => $request->enrollment_date,
                                'paid_amount' => 0,
                                'remaining_amount' => $course->price,
                                'progress_percentage' => 0,
                            ]
                        );
                    }
                }
            }
        });

        return redirect()->route('admin.enrollments.show', $enrollment)->with('success', 'Enrollment updated successfully.');
    }

    /**
     * Remove the specified enrollment
     */
    public function destroy(StudentEnrollment $enrollment)
    {
        try {
            // Check if enrollment has payments
            if ($enrollment->payments()->count() > 0) {
                return redirect()->route('admin.enrollments.index')
                                ->with('error', 'Cannot delete enrollment. It has associated payments.');
            }

            // Check if enrollment has installments
            if ($enrollment->installments()->count() > 0) {
                return redirect()->route('admin.enrollments.index')
                                ->with('error', 'Cannot delete enrollment. It has associated installments.');
            }

            // Check if enrollment is active or completed
            if (in_array($enrollment->status, ['active', 'completed'])) {
                return redirect()->route('admin.enrollments.index')
                                ->with('error', 'Cannot delete enrollment with status: ' . ucfirst($enrollment->status) . '. Only pending, suspended, or cancelled enrollments can be deleted.');
            }

            DB::beginTransaction();

            // Delete related student courses
            $enrollment->studentCourses()->delete();

            // Delete the enrollment
            $enrollmentName = $enrollment->student->user->name ?? 'Unknown Student';
            $enrollment->delete();

            DB::commit();

            return redirect()->route('admin.enrollments.index')
                            ->with('success', "Enrollment for {$enrollmentName} deleted successfully.");
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('admin.enrollments.index')
                            ->with('error', 'Failed to delete enrollment: ' . $e->getMessage());
        }
    }

    /**
     * Get students for a specific batch
     */
    public function getBatchStudents(Request $request)
    {
        $batchId = $request->batch_id;
        $students = Student::whereHas('studentEnrollments', function($query) use ($batchId) {
            $query->where('batch_id', $batchId);
        })->with('user')->get();

        return response()->json($students);
    }

    /**
     * Get courses for a specific degree
     */
    public function getDegreeCourses(Request $request)
    {
        $degreeId = $request->degree_id;
        $courses = Course::whereHas('courseDegreeSemesters', function($query) use ($degreeId) {
            $query->where('degree_id', $degreeId);
        })->get();

        return response()->json($courses);
    }
}
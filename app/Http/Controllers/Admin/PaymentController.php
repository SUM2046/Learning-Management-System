<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\StudentEnrollment;
use App\Models\StudentCourse;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments
     */
    public function index(Request $request)
    {
        $query = Payment::with(['student.user', 'enrollment.degree', 'studentCourse.course', 'processedBy']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('payment_id', 'like', "%{$search}%")
                  ->orWhere('reference_number', 'like', "%{$search}%")
                  ->orWhere('transaction_id', 'like', "%{$search}%")
                  ->orWhereHas('student.user', function($studentQuery) use ($search) {
                      $studentQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->filled('status_filter')) {
            $query->where('status', $request->status_filter);
        }

        // Filter by payment method
        if ($request->filled('method_filter')) {
            $query->where('payment_method', $request->method_filter);
        }

        // Filter by payment type
        if ($request->filled('type_filter')) {
            $query->where('payment_type', $request->type_filter);
        }

        // Filter by student
        if ($request->filled('student_filter')) {
            $query->where('student_id', $request->student_filter);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->where('payment_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('payment_date', '<=', $request->date_to);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'payment_date');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 10);
        $payments = $query->paginate($perPage)->withQueryString();

        $students = Student::with('user')->get();

        return view('admin.payments.index', compact('payments', 'students'));
    }

    /**
     * Show the form for creating a new payment
     */
    public function create()
    {
        $students = Student::with('user')->get();
        $enrollments = StudentEnrollment::with(['student.user', 'degree'])->get();
        $studentCourses = StudentCourse::with(['student.user', 'course'])->get();

        return view('admin.payments.create', compact('students', 'enrollments', 'studentCourses'));
    }

    /**
     * Store a newly created payment
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'enrollment_id' => 'nullable|exists:student_enrollments,id',
            'student_course_id' => 'nullable|exists:student_courses,id',
            'payment_type' => 'required|in:degree_fee,course_fee,late_fee,other',
            'payment_method' => 'required|in:cash,bank_transfer,credit_card,debit_card,online,check,other',
            'amount' => 'required|numeric|min:0.01',
            'discount_amount' => 'nullable|numeric|min:0',
            'late_fee' => 'nullable|numeric|min:0',
            'payment_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:payment_date',
            'reference_number' => 'nullable|string|max:255',
            'transaction_id' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
            'receipt' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $totalAmount = $request->amount + ($request->late_fee ?? 0) - ($request->discount_amount ?? 0);

        $payment = Payment::create([
            'student_id' => $request->student_id,
            'enrollment_id' => $request->enrollment_id,
            'student_course_id' => $request->student_course_id,
            'payment_type' => $request->payment_type,
            'payment_method' => $request->payment_method,
            'amount' => $request->amount,
            'discount_amount' => $request->discount_amount ?? 0,
            'late_fee' => $request->late_fee ?? 0,
            'total_amount' => $totalAmount,
            'status' => 'completed',
            'payment_date' => $request->payment_date,
            'due_date' => $request->due_date,
            'reference_number' => $request->reference_number,
            'transaction_id' => $request->transaction_id,
            'description' => $request->description,
            'notes' => $request->notes,
            'processed_by' => auth()->id(),
        ]);

        // Handle receipt upload
        if ($request->hasFile('receipt')) {
            $receiptPath = $request->file('receipt')->store('receipts', 'public');
            $payment->update(['receipt_path' => $receiptPath]);
        }

        // Update enrollment or course payment amounts
        if ($request->enrollment_id) {
            $enrollment = StudentEnrollment::find($request->enrollment_id);
            $enrollment->update([
                'paid_amount' => $enrollment->paid_amount + $request->amount,
                'remaining_amount' => $enrollment->remaining_amount - $request->amount,
            ]);
        }

        if ($request->student_course_id) {
            $studentCourse = StudentCourse::find($request->student_course_id);
            $studentCourse->update([
                'paid_amount' => $studentCourse->paid_amount + $request->amount,
                'remaining_amount' => $studentCourse->remaining_amount - $request->amount,
            ]);
        }

        return redirect()->route('admin.payments.index')->with('success', 'Payment recorded successfully.');
    }

    /**
     * Display the specified payment
     */
    public function show(Payment $payment)
    {
        $payment->load(['student.user', 'enrollment.degree', 'studentCourse.course', 'processedBy']);
        
        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Show the form for editing the payment
     */
    public function edit(Payment $payment)
    {
        $students = Student::with('user')->get();
        $enrollments = StudentEnrollment::with(['student.user', 'degree'])->get();
        $studentCourses = StudentCourse::with(['student.user', 'course'])->get();

        return view('admin.payments.edit', compact('payment', 'students', 'enrollments', 'studentCourses'));
    }

    /**
     * Update the specified payment
     */
    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'enrollment_id' => 'nullable|exists:student_enrollments,id',
            'student_course_id' => 'nullable|exists:student_courses,id',
            'payment_type' => 'required|in:degree_fee,course_fee,late_fee,other',
            'payment_method' => 'required|in:cash,bank_transfer,credit_card,debit_card,online,check,other',
            'amount' => 'required|numeric|min:0.01',
            'discount_amount' => 'nullable|numeric|min:0',
            'late_fee' => 'nullable|numeric|min:0',
            'status' => 'required|in:pending,completed,failed,refunded,cancelled',
            'payment_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:payment_date',
            'reference_number' => 'nullable|string|max:255',
            'transaction_id' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
            'receipt' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $totalAmount = $request->amount + ($request->late_fee ?? 0) - ($request->discount_amount ?? 0);

        $payment->update([
            'student_id' => $request->student_id,
            'enrollment_id' => $request->enrollment_id,
            'student_course_id' => $request->student_course_id,
            'payment_type' => $request->payment_type,
            'payment_method' => $request->payment_method,
            'amount' => $request->amount,
            'discount_amount' => $request->discount_amount ?? 0,
            'late_fee' => $request->late_fee ?? 0,
            'total_amount' => $totalAmount,
            'status' => $request->status,
            'payment_date' => $request->payment_date,
            'due_date' => $request->due_date,
            'reference_number' => $request->reference_number,
            'transaction_id' => $request->transaction_id,
            'description' => $request->description,
            'notes' => $request->notes,
        ]);

        // Handle receipt upload
        if ($request->hasFile('receipt')) {
            // Delete old receipt if exists
            if ($payment->receipt_path && Storage::disk('public')->exists($payment->receipt_path)) {
                Storage::disk('public')->delete($payment->receipt_path);
            }
            
            $receiptPath = $request->file('receipt')->store('receipts', 'public');
            $payment->update(['receipt_path' => $receiptPath]);
        }

        return redirect()->route('admin.payments.index')->with('success', 'Payment updated successfully.');
    }

    /**
     * Remove the specified payment
     */
    public function destroy(Payment $payment)
    {
        // Delete receipt file if exists
        if ($payment->receipt_path && Storage::disk('public')->exists($payment->receipt_path)) {
            Storage::disk('public')->delete($payment->receipt_path);
        }

        $payment->delete();

        return redirect()->route('admin.payments.index')->with('success', 'Payment deleted successfully.');
    }

    /**
     * Get payment statistics
     */
    public function statistics()
    {
        $totalPayments = Payment::where('status', 'completed')->sum('amount');
        $pendingPayments = Payment::where('status', 'pending')->sum('amount');
        $overduePayments = Payment::overdue()->sum('amount');
        $monthlyPayments = Payment::where('status', 'completed')
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        $paymentMethods = Payment::where('status', 'completed')
            ->selectRaw('payment_method, SUM(amount) as total')
            ->groupBy('payment_method')
            ->get();

        $paymentTypes = Payment::where('status', 'completed')
            ->selectRaw('payment_type, SUM(amount) as total')
            ->groupBy('payment_type')
            ->get();

        return view('admin.payments.statistics', compact(
            'totalPayments', 'pendingPayments', 'overduePayments', 'monthlyPayments',
            'paymentMethods', 'paymentTypes'
        ));
    }

    /**
     * Get payment overview with student payment status
     */
    public function overview(Request $request)
    {
        // Get all students with their payment status
        $students = Student::with(['user', 'studentEnrollments.degree', 'studentCourses.course', 'payments'])
            ->when($request->filled('search'), function($query) use ($request) {
                $query->whereHas('user', function($q) use ($request) {
                    $q->where('name', 'like', "%{$request->search}%")
                      ->orWhere('email', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('payment_status'), function($query) use ($request) {
                if ($request->payment_status === 'paid') {
                    $query->whereHas('payments', function($q) {
                        $q->where('status', 'completed');
                    });
                } elseif ($request->payment_status === 'unpaid') {
                    $query->whereDoesntHave('payments', function($q) {
                        $q->where('status', 'completed');
                    });
                } elseif ($request->payment_status === 'partial') {
                    $query->whereHas('payments', function($q) {
                        $q->where('status', 'completed');
                    })->whereHas('studentEnrollments', function($q) {
                        $q->whereColumn('paid_amount', '<', 'total_fee');
                    });
                }
            })
            ->paginate(15);

        // Calculate payment statistics
        $totalStudents = Student::count();
        $paidStudents = Student::whereHas('payments', function($q) {
            $q->where('status', 'completed');
        })->count();
        $unpaidStudents = Student::whereDoesntHave('payments', function($q) {
            $q->where('status', 'completed');
        })->count();
        $partialPaidStudents = Student::whereHas('payments', function($q) {
            $q->where('status', 'completed');
        })->whereHas('studentEnrollments', function($q) {
            $q->whereColumn('paid_amount', '<', 'total_fee');
        })->count();

        return view('admin.payments.overview', compact(
            'students', 'totalStudents', 'paidStudents', 'unpaidStudents', 'partialPaidStudents'
        ));
    }

    /**
     * Get student payment details
     */
    public function studentPayments(Student $student)
    {
        $student->load(['user', 'studentEnrollments.degree', 'studentEnrollments.installmentPlan', 'studentEnrollments.installments', 'studentCourses.course', 'payments']);
        
        // Calculate totals
        $totalDue = $student->studentEnrollments->sum('total_fee') + $student->studentCourses->sum('course_fee');
        $totalPaid = $student->payments->where('status', 'completed')->sum('amount');
        $remainingAmount = $totalDue - $totalPaid;
        
        // Get payment history
        $payments = $student->payments()->with(['enrollment.degree', 'studentCourse.course'])
            ->orderBy('payment_date', 'desc')
            ->paginate(10);

        return view('admin.payments.student-details', compact(
            'student', 'totalDue', 'totalPaid', 'remainingAmount', 'payments'
        ));
    }

    /**
     * Get overdue payments
     */
    public function overduePayments(Request $request)
    {
        $query = Payment::with(['student.user', 'enrollment.degree', 'studentCourse.course'])
            ->where('due_date', '<', now())
            ->where('status', '!=', 'completed');

        if ($request->filled('search')) {
            $query->whereHas('student.user', function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%");
            });
        }

        $overduePayments = $query->orderBy('due_date', 'asc')->paginate(15);
        
        $totalOverdueAmount = Payment::where('due_date', '<', now())
            ->where('status', '!=', 'completed')
            ->sum('amount');

        return view('admin.payments.overdue', compact('overduePayments', 'totalOverdueAmount'));
    }

    /**
     * Get payment summary
     */
    public function summary()
    {
        $totalPayments = Payment::where('status', 'completed')->sum('amount');
        $pendingPayments = Payment::where('status', 'pending')->sum('amount');
        $overduePayments = Payment::where('due_date', '<', now())
            ->where('status', '!=', 'completed')
            ->sum('amount');
        
        $monthlyPayments = Payment::where('status', 'completed')
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        $students = Student::with(['user', 'payments'])->get();
        $paidStudents = $students->filter(function($student) {
            return $student->payments->where('status', 'completed')->sum('amount') > 0;
        })->count();

        $unpaidStudents = $students->filter(function($student) {
            return $student->payments->where('status', 'completed')->sum('amount') == 0;
        })->count();

        return response()->json([
            'totalPayments' => $totalPayments,
            'pendingPayments' => $pendingPayments,
            'overduePayments' => $overduePayments,
            'monthlyPayments' => $monthlyPayments,
            'paidStudents' => $paidStudents,
            'unpaidStudents' => $unpaidStudents,
            'totalStudents' => $students->count()
        ]);
    }

    /**
     * Display payments pending approval
     */
    public function pendingApprovals()
    {
        $pendingPayments = Payment::pendingApproval()
            ->with(['student.user', 'enrollment.degree', 'studentCourse.course'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.payments.pending-approvals', compact('pendingPayments'));
    }

    /**
     * Approve payment slip
     */
    public function approveSlip(Request $request, Payment $payment)
    {
        $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $payment->approveSlip(auth()->id(), $request->notes);

        return redirect()->route('admin.payments.pending-approvals')
            ->with('success', 'Payment slip approved successfully.');
    }

    /**
     * Reject payment slip
     */
    public function rejectSlip(Request $request, Payment $payment)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $payment->rejectSlip(auth()->id(), $request->rejection_reason);

        return redirect()->route('admin.payments.pending-approvals')
            ->with('success', 'Payment slip rejected successfully.');
    }

    /**
     * Download payment slip
     */
    public function downloadSlip(Payment $payment)
    {
        if (!$payment->slip_path) {
            return redirect()->back()->with('error', 'No slip available for this payment.');
        }

        $filePath = storage_path('app/public/' . $payment->slip_path);
        
        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'Slip file not found.');
        }

        return response()->download($filePath, 'payment_slip_' . $payment->payment_id . '.pdf');
    }

    /**
     * View payment slip
     */
    public function viewSlip(Payment $payment)
    {
        if (!$payment->slip_path) {
            return redirect()->back()->with('error', 'No slip available for this payment.');
        }

        $filePath = storage_path('app/public/' . $payment->slip_path);
        
        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'Slip file not found.');
        }

        return response()->file($filePath);
    }

    /**
     * Download payment receipt
     */
    public function downloadReceipt(Payment $payment)
    {
        if (!$payment->receipt_path) {
            return redirect()->back()->with('error', 'No receipt available for this payment.');
        }

        $filePath = storage_path('app/public/' . $payment->receipt_path);
        
        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'Receipt file not found.');
        }

        return response()->download($filePath, 'receipt_' . $payment->payment_id . '.pdf');
    }
}
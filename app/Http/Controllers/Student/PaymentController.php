<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Payment;
use App\Models\StudentEnrollment;
use App\Models\StudentCourse;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    protected $stripeService;

    public function __construct()
    {
        // Initialize StripeService when needed
    }

    /**
     * Get StripeService instance
     */
    private function getStripeService()
    {
        if (!$this->stripeService) {
            $this->stripeService = app(StripeService::class);
        }
        return $this->stripeService;
    }

    /**
     * Display student's payments
     */
    public function index()
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        $payments = $student->payments()
            ->with(['enrollment.degree', 'studentCourse.course'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Get payment statistics
        $stats = [
            'total_paid' => $student->payments()->where('status', 'completed')->sum('amount'),
            'total_due' => $student->total_due,
            'pending_payments' => $student->payments()->where('status', 'pending')->count(),
            'overdue_payments' => $student->payments()->overdue()->count(),
        ];

        // Get pending payments (for slip upload) - include both 'pending' and 'pending_approval'
        $pendingPayments = $student->payments()
            ->whereIn('status', ['pending', 'pending_approval'])
            ->get();

        // Get courses with pending payments
        $coursesWithPendingPayments = $student->studentCourses()
            ->with('course')
            ->where('status', 'active')
            ->get();

        // Get active enrollments with due payments
        $enrollmentsWithDue = $student->studentEnrollments()
            ->where('status', 'active')
            ->with(['degree', 'installmentPlan', 'installments' => function($query) {
                $query->whereIn('status', ['pending', 'partial'])
                      ->orderBy('due_date', 'asc');
            }])
            ->get();

        return view('student.payments.index', compact('payments', 'stats', 'pendingPayments', 'coursesWithPendingPayments', 'enrollmentsWithDue'));
    }

    /**
     * Show payment details
     */
    public function show(Payment $payment)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        // Check if payment belongs to student
        if ($payment->student_id !== $student->id) {
            abort(403, 'Unauthorized access to payment.');
        }

        return view('student.payments.show', compact('payment'));
    }

    /**
     * Process Stripe payment
     */
    public function processStripePayment(Request $request)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        $request->validate([
            'payment_id' => 'required|exists:payments,id',
            'payment_method_id' => 'required|string',
        ]);

        $payment = Payment::findOrFail($request->payment_id);
        
        // Check if payment belongs to student
        if ($payment->student_id !== $student->id) {
            abort(403, 'Unauthorized payment access.');
        }

        // Check if payment is still pending
        if ($payment->status !== 'pending') {
            return redirect()->back()->with('error', 'Payment is no longer pending.');
        }

        try {
            // Get or create Stripe customer
            $customer = $this->getOrCreateStripeCustomer($student);

            // Process payment using StripeService
            $result = $this->getStripeService()->processPayment($payment, $request->payment_method_id, $customer->id);

            if ($result['success']) {
                // Update enrollment or course payment amounts
                $this->updatePaymentAmounts($payment);

                return redirect()->route('student.payments.show', $payment)
                    ->with('success', $result['message']);
            } else {
                return redirect()->back()->with('error', $result['message']);
            }

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Payment failed: ' . $e->getMessage());
        }
    }

    /**
     * Upload payment slip
     */
    public function uploadSlip(Request $request, Payment $payment)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        $request->validate([
            'slip_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120', // 5MB max
        ]);

        // Check if payment belongs to student
        if ($payment->student_id !== $student->id) {
            abort(403, 'Unauthorized payment access.');
        }

        // Check if payment is still pending
        if ($payment->status !== 'pending' && $payment->status !== 'pending_approval') {
            return redirect()->back()->with('error', 'Payment is no longer pending.');
        }

        // Handle file upload
        $file = $request->file('slip_file');
        $fileName = 'slip_' . $payment->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        $filePath = $file->storeAs('payment-slips', $fileName, 'public');

        // Update payment with slip information
        $payment->update([
            'slip_path' => $filePath,
            'status' => 'pending_approval',
            'notes' => 'Payment slip uploaded - awaiting admin approval',
        ]);

        return redirect()->route('student.payments.index')
            ->with('success', 'Payment slip uploaded successfully! Please wait for admin approval.');
    }

    /**
     * View payment slip
     */
    public function viewSlip(Payment $payment)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            abort(404);
        }

        // Check if payment belongs to student
        if ($payment->student_id !== $student->id) {
            abort(403, 'Unauthorized access.');
        }

        if (!$payment->slip_path) {
            abort(404, 'Slip not found.');
        }

        $filePath = storage_path('app/public/' . $payment->slip_path);
        
        if (!file_exists($filePath)) {
            abort(404, 'Slip file not found.');
        }

        return response()->file($filePath);
    }

    /**
     * Download payment slip
     */
    public function downloadSlip(Payment $payment)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        // Check if payment belongs to student
        if ($payment->student_id !== $student->id) {
            abort(403, 'Unauthorized access to payment.');
        }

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
     * Get Stripe payment methods
     */
    public function getPaymentMethods()
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return response()->json(['error' => 'Student profile not found.'], 400);
        }

        try {
            // In a real application, you would store customer IDs for students
            // For now, we'll create a simple payment method list
            $paymentMethods = [
                [
                    'id' => 'pm_card_visa',
                    'type' => 'card',
                    'card' => [
                        'brand' => 'visa',
                        'last4' => '4242',
                        'exp_month' => 12,
                        'exp_year' => 2025,
                    ]
                ]
            ];

            return response()->json(['payment_methods' => $paymentMethods]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to retrieve payment methods.'], 500);
        }
    }

    /**
     * Update payment amounts in related models
     */
    private function updatePaymentAmounts(Payment $payment)
    {
        if ($payment->enrollment_id) {
            $enrollment = StudentEnrollment::find($payment->enrollment_id);
            if ($enrollment) {
                $enrollment->update([
                    'paid_amount' => $enrollment->paid_amount + $payment->amount,
                    'remaining_amount' => max(0, $enrollment->remaining_amount - $payment->amount),
                ]);
            }
        }

        if ($payment->student_course_id) {
            $studentCourse = StudentCourse::find($payment->student_course_id);
            if ($studentCourse) {
                $studentCourse->update([
                    'paid_amount' => $studentCourse->paid_amount + $payment->amount,
                    'remaining_amount' => max(0, $studentCourse->remaining_amount - $payment->amount),
                ]);
            }
        }
    }

    /**
     * Create payment for enrollment (full or installment)
     */
    public function createEnrollmentPayment(Request $request, StudentEnrollment $enrollment)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return redirect()->route('profile.show')->with('error', 'Student profile not found.');
        }

        // Check if enrollment belongs to student
        if ($enrollment->student_id !== $student->id) {
            abort(403, 'Unauthorized access to enrollment.');
        }

        $request->validate([
            'payment_type' => 'required|in:full,installment',
            'installment_id' => 'nullable|exists:installments,id',
            'payment_method' => 'required|in:stripe,bank_transfer',
            'amount' => 'required|numeric|min:0.01',
            'reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'slip_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        // Generate unique payment ID
        $paymentId = 'PAY-' . date('Y') . '-' . str_pad(Payment::max('id') + 1, 3, '0', STR_PAD_LEFT);

        if ($request->payment_type === 'full') {
            // Create full payment
            $payment = Payment::create([
                'payment_id' => $paymentId,
                'student_id' => $student->id,
                'enrollment_id' => $enrollment->id,
                'payment_type' => 'degree_fee',
                'payment_method' => $request->payment_method,
                'amount' => $request->amount,
                'discount_amount' => 0,
                'late_fee' => 0,
                'total_amount' => $request->amount,
                'status' => $request->payment_method === 'stripe' ? 'pending' : 'pending',
                'payment_date' => now(),
                'reference_number' => $request->reference_number,
                'description' => 'Full payment for ' . $enrollment->degree->name,
                'notes' => $request->notes ?? 'Full payment for degree enrollment',
            ]);

            // Handle slip upload for bank transfer
            if ($request->payment_method === 'bank_transfer' && $request->hasFile('slip_file')) {
                $file = $request->file('slip_file');
                $fileName = 'slip_' . $payment->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs('payment-slips', $fileName, 'public');
                
                $payment->update([
                    'slip_path' => $filePath,
                    'status' => 'pending_approval',
                    'notes' => ($request->notes ?? 'Full payment for degree enrollment') . ' - Payment slip uploaded - awaiting admin approval',
                ]);
                
                return redirect()->route('student.payments.index')
                    ->with('success', 'Bank transfer payment submitted successfully! Please wait for admin approval.');
            }

            // If Stripe, simulate payment completion (auto-approve)
            if ($request->payment_method === 'stripe') {
                // Update payment as completed
                $payment->update([
                    'status' => 'completed',
                    'payment_date' => now(),
                ]);
                
                // Update enrollment amounts
                $enrollment->update([
                    'paid_amount' => $enrollment->paid_amount + $payment->amount,
                    'remaining_amount' => max(0, $enrollment->remaining_amount - $payment->amount),
                ]);
                
                return redirect()->route('student.payments.index')
                    ->with('success', 'Payment completed successfully! Balance has been updated.');
            }

            return redirect()->route('student.payments.index')
                ->with('success', 'Payment created. Please upload payment slip.');
        } else {
            // Installment payment
            $installment = \App\Models\Installment::findOrFail($request->installment_id);
            
            if ($installment->student_enrollment_id !== $enrollment->id) {
                return redirect()->back()->with('error', 'Invalid installment.');
            }

            $payment = Payment::create([
                'payment_id' => $paymentId,
                'student_id' => $student->id,
                'enrollment_id' => $enrollment->id,
                'payment_type' => 'degree_fee',
                'payment_method' => $request->payment_method,
                'amount' => $request->amount,
                'discount_amount' => 0,
                'late_fee' => $installment->late_fee ?? 0,
                'total_amount' => $request->amount + ($installment->late_fee ?? 0),
                'status' => $request->payment_method === 'stripe' ? 'pending' : 'pending',
                'payment_date' => now(),
                'reference_number' => $request->reference_number,
                'description' => 'Installment #' . $installment->installment_number . ' payment',
                'notes' => $request->notes ?? 'Installment payment for ' . $enrollment->degree->name,
            ]);

            // Handle slip upload for bank transfer
            if ($request->payment_method === 'bank_transfer' && $request->hasFile('slip_file')) {
                $file = $request->file('slip_file');
                $fileName = 'slip_' . $payment->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs('payment-slips', $fileName, 'public');
                
                $payment->update([
                    'slip_path' => $filePath,
                    'status' => 'pending_approval',
                    'notes' => ($request->notes ?? 'Installment payment for ' . $enrollment->degree->name) . ' - Payment slip uploaded - awaiting admin approval',
                ]);
                
                return redirect()->route('student.payments.index')
                    ->with('success', 'Bank transfer installment payment submitted successfully! Please wait for admin approval.');
            }

            // If Stripe, simulate payment completion (auto-approve)
            if ($request->payment_method === 'stripe') {
                // Update payment as completed
                $payment->update([
                    'status' => 'completed',
                    'payment_date' => now(),
                ]);
                
                // Update enrollment amounts
                $enrollment->update([
                    'paid_amount' => $enrollment->paid_amount + $payment->amount,
                    'remaining_amount' => max(0, $enrollment->remaining_amount - $payment->amount),
                ]);
                
                // Update installment status
                $installment->update([
                    'status' => 'paid',
                    'paid_date' => now(),
                    'paid_amount' => $installment->amount,
                ]);
                
                // Move to next month if there are more installments
                $nextInstallment = $enrollment->installments()
                    ->where('status', '!=', 'paid')
                    ->orderBy('due_date')
                    ->first();
                
                if ($nextInstallment) {
                    $nextInstallment->update([
                        'due_date' => now()->addMonth(),
                    ]);
                }
                
                return redirect()->route('student.payments.index')
                    ->with('success', 'Installment payment completed! Next installment due date updated.');
            }

            return redirect()->route('student.payments.index')
                ->with('success', 'Installment payment created. Please upload payment slip.');
        }
    }

    /**
     * Process installment payment
     */
    public function processInstallmentPayment(Request $request)
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            return response()->json(['error' => 'Student profile not found.'], 400);
        }

        $request->validate([
            'payment_id' => 'required|exists:payments,id',
        ]);

        $payment = Payment::findOrFail($request->payment_id);

        // Check if payment belongs to student
        if ($payment->student_id !== $student->id) {
            abort(403, 'Unauthorized payment access.');
        }

        // For now, just mark as completed (in real app, integrate with Stripe)
        $payment->update([
            'status' => 'completed',
            'payment_date' => now(),
        ]);

        // Update enrollment
        $enrollment = $payment->enrollment;
        if ($enrollment) {
            $enrollment->update([
                'paid_amount' => $enrollment->paid_amount + $payment->amount,
                'remaining_amount' => max(0, $enrollment->remaining_amount - $payment->amount),
            ]);

            // Find and update installment
            if (str_contains($payment->description, 'Installment')) {
                $installments = $enrollment->installments()->where('status', '!=', 'paid')->orderBy('due_date')->get();
                if ($installments->isNotEmpty()) {
                    $installment = $installments->first();
                    $installment->update([
                        'status' => 'paid',
                        'paid_date' => now(),
                        'paid_amount' => $installment->total_amount,
                    ]);

                    // Move to next month if there are more installments
                    $nextInstallment = $enrollment->installments()
                        ->where('status', '!=', 'paid')
                        ->orderBy('due_date')
                        ->first();
                    
                    if ($nextInstallment) {
                        $nextDueDate = now()->addMonth();
                        $nextInstallment->update([
                            'due_date' => $nextDueDate,
                        ]);
                    }
                }
            }
        }

        return redirect()->route('student.payments.index')
            ->with('success', 'Payment processed successfully!');
    }

    /**
     * Get or create Stripe customer for student
     */
    private function getOrCreateStripeCustomer(Student $student)
    {
        // Check if student already has a Stripe customer ID
        if ($student->stripe_customer_id) {
            try {
                return \Stripe\Customer::retrieve($student->stripe_customer_id);
            } catch (\Exception $e) {
                // Customer doesn't exist, create a new one
            }
        }

        // Create new customer
        $customer = $this->getStripeService()->createCustomer($student);

        // Store customer ID in student record
        $student->update(['stripe_customer_id' => $customer->id]);

        return $customer;
    }
}


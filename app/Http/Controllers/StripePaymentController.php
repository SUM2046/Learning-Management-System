<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\StripeService;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class StripePaymentController extends Controller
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
     * Create payment intent for Stripe payment
     */
    public function createPaymentIntent(Request $request)
    {
        $request->validate([
            'payment_id' => 'required|exists:payments,id',
        ]);

        $student = Auth::user()->student;
        if (!$student) {
            return response()->json(['error' => 'Student profile not found.'], 400);
        }

        $payment = Payment::findOrFail($request->payment_id);

        // Check if payment belongs to student
        if ($payment->student_id !== $student->id) {
            return response()->json(['error' => 'Unauthorized payment access.'], 403);
        }

        // Check if payment is still pending
        if ($payment->status !== 'pending') {
            return response()->json(['error' => 'Payment is no longer pending.'], 400);
        }

        try {
            // Create or get Stripe customer
            $customer = $this->getOrCreateStripeCustomer($student);

            // Create payment intent
            $paymentIntent = $this->getStripeService()->createPaymentIntent($payment, $customer->id);

            return response()->json([
                'client_secret' => $paymentIntent->client_secret,
                'payment_intent_id' => $paymentIntent->id,
                'customer_id' => $customer->id,
            ]);
        } catch (\Exception $e) {
            Log::error('Payment intent creation failed: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to create payment intent.'], 500);
        }
    }

    /**
     * Process Stripe payment
     */
    public function processPayment(Request $request)
    {
        $request->validate([
            'payment_id' => 'required|exists:payments,id',
            'payment_method_id' => 'required|string',
        ]);

        $student = Auth::user()->student;
        if (!$student) {
            return response()->json(['error' => 'Student profile not found.'], 400);
        }

        $payment = Payment::findOrFail($request->payment_id);

        // Check if payment belongs to student
        if ($payment->student_id !== $student->id) {
            return response()->json(['error' => 'Unauthorized payment access.'], 403);
        }

        // Check if payment is still pending
        if ($payment->status !== 'pending') {
            return response()->json(['error' => 'Payment is no longer pending.'], 400);
        }

        try {
            // Get or create Stripe customer
            $customer = $this->getOrCreateStripeCustomer($student);

            // Process payment
            $result = $this->getStripeService()->processPayment($payment, $request->payment_method_id, $customer->id);

            if ($result['success']) {
                // Update enrollment or course payment amounts
                $this->updatePaymentAmounts($payment);

                return response()->json([
                    'success' => true,
                    'message' => $result['message'],
                    'redirect_url' => route('student.payments.show', $payment)
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message']
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Stripe payment processing failed: ' . $e->getMessage());
            return response()->json(['error' => 'Payment processing failed.'], 500);
        }
    }

    /**
     * Get customer's payment methods
     */
    public function getPaymentMethods(Request $request)
    {
        $student = Auth::user()->student;
        if (!$student) {
            return response()->json(['error' => 'Student profile not found.'], 400);
        }

        try {
            $customer = $this->getOrCreateStripeCustomer($student);
            $paymentMethods = $this->getStripeService()->getCustomerPaymentMethods($customer->id);

            return response()->json([
                'payment_methods' => $paymentMethods->data,
                'customer_id' => $customer->id,
            ]);
        } catch (\Exception $e) {
            Log::error('Payment methods retrieval failed: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to retrieve payment methods.'], 500);
        }
    }

    /**
     * Create payment method
     */
    public function createPaymentMethod(Request $request)
    {
        $request->validate([
            'card_number' => 'required|string',
            'exp_month' => 'required|integer|min:1|max:12',
            'exp_year' => 'required|integer|min:' . date('Y'),
            'cvc' => 'required|string|min:3|max:4',
        ]);

        $student = Auth::user()->student;
        if (!$student) {
            return response()->json(['error' => 'Student profile not found.'], 400);
        }

        try {
            $customer = $this->getOrCreateStripeCustomer($student);

            // Create payment method
            $paymentMethod = $this->getStripeService()->createPaymentMethod('card', [
                'number' => $request->card_number,
                'exp_month' => $request->exp_month,
                'exp_year' => $request->exp_year,
                'cvc' => $request->cvc,
            ]);

            // Attach to customer
            $this->getStripeService()->attachPaymentMethodToCustomer($paymentMethod->id, $customer->id);

            return response()->json([
                'success' => true,
                'payment_method' => $paymentMethod,
                'message' => 'Payment method added successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Payment method creation failed: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to create payment method.'], 500);
        }
    }

    /**
     * Handle Stripe webhooks
     */
    public function handleWebhook(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('Stripe-Signature');

        return $this->getStripeService()->handleWebhook($payload, $signature);
    }

    /**
     * Refund payment
     */
    public function refundPayment(Request $request, Payment $payment)
    {
        $request->validate([
            'amount' => 'nullable|numeric|min:0.01',
        ]);

        // Check if user is admin or payment belongs to student
        $student = Auth::user()->student;
        if (!$student && !Auth::user()->hasRole('admin')) {
            return response()->json(['error' => 'Unauthorized.'], 403);
        }

        if ($student && $payment->student_id !== $student->id) {
            return response()->json(['error' => 'Unauthorized payment access.'], 403);
        }

        try {
            $refund = $this->getStripeService()->refundPayment($payment, $request->amount);

            return response()->json([
                'success' => true,
                'refund' => $refund,
                'message' => 'Payment refunded successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Refund failed: ' . $e->getMessage());
            return response()->json(['error' => 'Refund failed.'], 500);
        }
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

    /**
     * Update payment amounts in related models
     */
    private function updatePaymentAmounts(Payment $payment)
    {
        if ($payment->enrollment_id) {
            $enrollment = $payment->enrollment;
            if ($enrollment) {
                $enrollment->update([
                    'paid_amount' => $enrollment->paid_amount + $payment->amount,
                    'remaining_amount' => max(0, $enrollment->remaining_amount - $payment->amount),
                ]);
            }
        }

        if ($payment->student_course_id) {
            $studentCourse = $payment->studentCourse;
            if ($studentCourse) {
                $studentCourse->update([
                    'paid_amount' => $studentCourse->paid_amount + $payment->amount,
                    'remaining_amount' => max(0, $studentCourse->remaining_amount - $payment->amount),
                ]);
            }
        }
    }
}

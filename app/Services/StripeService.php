<?php

namespace App\Services;

use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Customer;
use Stripe\PaymentMethod;
use Stripe\Exception\ApiErrorException;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Support\Facades\Log;

class StripeService
{
    public function __construct()
    {
        // Check if Stripe configuration exists
        $stripeSecret = config('services.stripe.secret');
        if (empty($stripeSecret)) {
            Log::error('Stripe secret key not configured');
            throw new \Exception('Stripe secret key not configured. Please add STRIPE_SECRET to your .env file.');
        }

        // Initialize Stripe API key
        try {
            Stripe::setApiKey($stripeSecret);
        } catch (\Exception $e) {
            Log::error('Failed to initialize Stripe: ' . $e->getMessage());
            throw new \Exception('Stripe configuration error: ' . $e->getMessage());
        }
    }

    /**
     * Create a Stripe customer for a student
     */
    public function createCustomer(Student $student)
    {
        try {
            $customer = Customer::create([
                'email' => $student->user->email,
                'name' => $student->user->name,
                'metadata' => [
                    'student_id' => $student->id,
                    'user_id' => $student->user_id,
                ],
            ]);

            return $customer;
        } catch (ApiErrorException $e) {
            Log::error('Stripe customer creation failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Create a payment intent
     */
    public function createPaymentIntent(Payment $payment, $customerId = null)
    {
        try {
            $intentData = [
                'amount' => (int) ($payment->total_amount * 100), // Convert to cents
                'currency' => 'usd',
                'metadata' => [
                    'payment_id' => $payment->id,
                    'student_id' => $payment->student_id,
                    'payment_type' => $payment->payment_type,
                ],
                'description' => $payment->description ?? 'LMS Payment',
            ];

            if ($customerId) {
                $intentData['customer'] = $customerId;
            }

            $paymentIntent = PaymentIntent::create($intentData);

            return $paymentIntent;
        } catch (ApiErrorException $e) {
            Log::error('Stripe payment intent creation failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Confirm a payment intent
     */
    public function confirmPaymentIntent($paymentIntentId, $paymentMethodId)
    {
        try {
            $paymentIntent = PaymentIntent::retrieve($paymentIntentId);
            $paymentIntent->confirm([
                'payment_method' => $paymentMethodId,
            ]);

            return $paymentIntent;
        } catch (ApiErrorException $e) {
            Log::error('Stripe payment intent confirmation failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Retrieve a payment intent
     */
    public function retrievePaymentIntent($paymentIntentId)
    {
        try {
            return PaymentIntent::retrieve($paymentIntentId);
        } catch (ApiErrorException $e) {
            Log::error('Stripe payment intent retrieval failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Create a payment method
     */
    public function createPaymentMethod($type, $cardData)
    {
        try {
            $paymentMethod = PaymentMethod::create([
                'type' => $type,
                'card' => $cardData,
            ]);

            return $paymentMethod;
        } catch (ApiErrorException $e) {
            Log::error('Stripe payment method creation failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Attach payment method to customer
     */
    public function attachPaymentMethodToCustomer($paymentMethodId, $customerId)
    {
        try {
            $paymentMethod = PaymentMethod::retrieve($paymentMethodId);
            $paymentMethod->attach(['customer' => $customerId]);

            return $paymentMethod;
        } catch (ApiErrorException $e) {
            Log::error('Stripe payment method attachment failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get customer's payment methods
     */
    public function getCustomerPaymentMethods($customerId)
    {
        try {
            $paymentMethods = PaymentMethod::all([
                'customer' => $customerId,
                'type' => 'card',
            ]);

            return $paymentMethods;
        } catch (ApiErrorException $e) {
            Log::error('Stripe payment methods retrieval failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Process payment with existing payment method
     */
    public function processPayment(Payment $payment, $paymentMethodId, $customerId = null)
    {
        try {
            // Create payment intent
            $paymentIntent = $this->createPaymentIntent($payment, $customerId);

            // Confirm payment intent
            $confirmedIntent = $this->confirmPaymentIntent($paymentIntent->id, $paymentMethodId);

            if ($confirmedIntent->status === 'succeeded') {
                // Update payment record
                $payment->update([
                    'status' => 'completed',
                    'payment_date' => now(),
                    'transaction_id' => $confirmedIntent->id,
                    'payment_method' => 'stripe',
                ]);

                return [
                    'success' => true,
                    'payment_intent' => $confirmedIntent,
                    'message' => 'Payment completed successfully!'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Payment failed. Please try again.'
                ];
            }
        } catch (ApiErrorException $e) {
            Log::error('Stripe payment processing failed: ' . $e->getMessage());
            
            // Update payment status to failed
            $payment->update([
                'status' => 'failed',
                'notes' => 'Stripe payment failed: ' . $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'Payment failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Handle webhook events
     */
    public function handleWebhook($payload, $signature)
    {
        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload,
                $signature,
                config('services.stripe.webhook_secret')
            );

            switch ($event->type) {
                case 'payment_intent.succeeded':
                    $this->handlePaymentSucceeded($event->data->object);
                    break;
                case 'payment_intent.payment_failed':
                    $this->handlePaymentFailed($event->data->object);
                    break;
                default:
                    Log::info('Unhandled Stripe webhook event: ' . $event->type);
            }

            return response('Webhook handled', 200);
        } catch (\Exception $e) {
            Log::error('Stripe webhook handling failed: ' . $e->getMessage());
            return response('Webhook error', 400);
        }
    }

    /**
     * Handle successful payment webhook
     */
    private function handlePaymentSucceeded($paymentIntent)
    {
        $paymentId = $paymentIntent->metadata->payment_id ?? null;
        
        if ($paymentId) {
            $payment = Payment::find($paymentId);
            if ($payment && $payment->status === 'pending') {
                $payment->update([
                    'status' => 'completed',
                    'payment_date' => now(),
                    'transaction_id' => $paymentIntent->id,
                ]);
            }
        }
    }

    /**
     * Handle failed payment webhook
     */
    private function handlePaymentFailed($paymentIntent)
    {
        $paymentId = $paymentIntent->metadata->payment_id ?? null;
        
        if ($paymentId) {
            $payment = Payment::find($paymentId);
            if ($payment && $payment->status === 'pending') {
                $payment->update([
                    'status' => 'failed',
                    'notes' => 'Payment failed via Stripe webhook',
                ]);
            }
        }
    }

    /**
     * Refund a payment
     */
    public function refundPayment(Payment $payment, $amount = null)
    {
        try {
            if (!$payment->transaction_id) {
                throw new \Exception('No transaction ID found for this payment');
            }

            $refundData = [
                'payment_intent' => $payment->transaction_id,
            ];

            if ($amount) {
                $refundData['amount'] = (int) ($amount * 100); // Convert to cents
            }

            $refund = \Stripe\Refund::create($refundData);

            // Update payment status
            $payment->update([
                'status' => 'refunded',
                'notes' => ($payment->notes ?? '') . ' - Refunded via Stripe: ' . $refund->id,
            ]);

            return $refund;
        } catch (ApiErrorException $e) {
            Log::error('Stripe refund failed: ' . $e->getMessage());
            throw $e;
        }
    }
}

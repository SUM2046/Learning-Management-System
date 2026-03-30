<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .email-container {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
        }
        .header h1 {
            color: #28a745;
            margin: 0;
            font-size: 28px;
        }
        .header .icon {
            font-size: 48px;
            color: #28a745;
            margin-bottom: 10px;
        }
        .content {
            margin-bottom: 30px;
        }
        .payment-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #28a745;
        }
        .payment-details h3 {
            margin-top: 0;
            color: #495057;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 5px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .detail-row:last-child {
            border-bottom: none;
            font-weight: bold;
            font-size: 1.1em;
            color: #28a745;
        }
        .detail-label {
            font-weight: bold;
            color: #6c757d;
        }
        .detail-value {
            text-align: right;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-completed {
            background: #d4edda;
            color: #155724;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
            color: #6c757d;
            font-size: 14px;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 5px;
            font-weight: bold;
        }
        .btn:hover {
            background: #0056b3;
        }
        .btn-success {
            background: #28a745;
        }
        .btn-success:hover {
            background: #1e7e34;
        }
        .summary-section {
            background: #d4edda;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #28a745;
            margin: 20px 0;
        }
        .summary-section h4 {
            margin-top: 0;
            color: #155724;
        }
        @media (max-width: 600px) {
            body {
                padding: 10px;
            }
            .email-container {
                padding: 20px;
            }
            .detail-row {
                flex-direction: column;
            }
            .detail-value {
                text-align: left;
                margin-top: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="icon">💰</div>
            <h1>Payment Receipt</h1>
            <p>Payment Confirmation</p>
        </div>

        <div class="content">
            <p>Dear {{ $payment->student->user->name }},</p>
            
            <p>Your payment has been <strong>successfully processed and approved</strong>. Please find the details below:</p>

            <div class="payment-details">
                <h3>💳 Payment Details</h3>
                <div class="detail-row">
                    <div class="detail-label">Payment ID:</div>
                    <div class="detail-value">{{ $payment->payment_id }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Transaction Date:</div>
                    <div class="detail-value">{{ $payment->payment_date->format('M j, Y') }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Payment Method:</div>
                    <div class="detail-value">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Payment Type:</div>
                    <div class="detail-value">{{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}</div>
                </div>
                @if($payment->reference_number)
                <div class="detail-row">
                    <div class="detail-label">Reference Number:</div>
                    <div class="detail-value">{{ $payment->reference_number }}</div>
                </div>
                @endif
                @if($payment->transaction_id)
                <div class="detail-row">
                    <div class="detail-label">Transaction ID:</div>
                    <div class="detail-value">{{ $payment->transaction_id }}</div>
                </div>
                @endif
                <div class="detail-row">
                    <div class="detail-label">Status:</div>
                    <div class="detail-value">
                        <span class="status-badge status-completed">Completed</span>
                    </div>
                </div>
            </div>

            <div class="payment-details">
                <h3>💰 Amount Breakdown</h3>
                <div class="detail-row">
                    <div class="detail-label">Base Amount:</div>
                    <div class="detail-value">${{ number_format($payment->amount, 2) }}</div>
                </div>
                @if($payment->discount_amount > 0)
                <div class="detail-row">
                    <div class="detail-label">Discount:</div>
                    <div class="detail-value">-${{ number_format($payment->discount_amount, 2) }}</div>
                </div>
                @endif
                @if($payment->late_fee > 0)
                <div class="detail-row">
                    <div class="detail-label">Late Fee:</div>
                    <div class="detail-value">+${{ number_format($payment->late_fee, 2) }}</div>
                </div>
                @endif
                <div class="detail-row">
                    <div class="detail-label">Total Paid:</div>
                    <div class="detail-value">${{ number_format($payment->total_amount, 2) }}</div>
                </div>
            </div>

            @if($payment->enrollment)
            <div class="summary-section">
                <h4>🎓 Enrollment Details</h4>
                <p><strong>Degree:</strong> {{ $payment->enrollment->degree->name }}</p>
                <p><strong>Batch:</strong> {{ $payment->enrollment->batch->name ?? 'N/A' }}</p>
                <p><strong>Semester:</strong> {{ $payment->enrollment->semester->name ?? 'N/A' }}</p>
            </div>
            @elseif($payment->studentCourse)
            <div class="summary-section">
                <h4>📚 Course Details</h4>
                <p><strong>Course:</strong> {{ $payment->studentCourse->course->title }}</p>
                <p><strong>Course Code:</strong> {{ $payment->studentCourse->course->code ?? 'N/A' }}</p>
            </div>
            @endif

            @if($payment->notes)
            <div class="summary-section">
                <h4>📝 Additional Notes</h4>
                <p>{{ $payment->notes }}</p>
            </div>
            @endif

            <p><strong>Important:</strong> Please keep this receipt for your records. You can also download a PDF copy from your student portal.</p>

            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ route('student.payments.index') }}" class="btn btn-success">View Payment History</a>
                <a href="{{ route('student.dashboard') }}" class="btn">Student Portal</a>
            </div>
        </div>

        <div class="footer">
            <p><strong>Education Management System</strong></p>
            <p>This is an automated receipt. Please do not reply to this email.</p>
            <p>For support, contact: support@yourinstitution.edu</p>
        </div>
    </div>
</body>
</html>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecture Completed</title>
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
            color: #17a2b8;
            margin: 0;
            font-size: 28px;
        }
        .header .icon {
            font-size: 48px;
            color: #17a2b8;
            margin-bottom: 10px;
        }
        .content {
            margin-bottom: 30px;
        }
        .lesson-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #17a2b8;
        }
        .lesson-details h3 {
            margin-top: 0;
            color: #495057;
        }
        .detail-row {
            display: flex;
            margin-bottom: 10px;
        }
        .detail-label {
            font-weight: bold;
            width: 120px;
            color: #6c757d;
        }
        .detail-value {
            flex: 1;
        }
        .summary-section {
            background: #d1ecf1;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #17a2b8;
            margin: 20px 0;
        }
        .summary-section h4 {
            margin-top: 0;
            color: #0c5460;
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
        .btn-info {
            background: #17a2b8;
        }
        .btn-info:hover {
            background: #138496;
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
            .detail-label {
                width: 100%;
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="icon">✅</div>
            <h1>Lecture Completed</h1>
            <p>Class Summary</p>
        </div>

        <div class="content">
            <p>Dear Students,</p>
            
            <p>Your lecture has been <strong>completed</strong>. Here's a summary:</p>

            <div class="lesson-details">
                <h3>📖 Lecture Summary</h3>
                <div class="detail-row">
                    <div class="detail-label">Course:</div>
                    <div class="detail-value">{{ $lesson->course->title ?? 'N/A' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Teacher:</div>
                    <div class="detail-value">{{ $lesson->teacher->user->name ?? 'N/A' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Date:</div>
                    <div class="detail-value">{{ $lesson->created_at->format('l, F j, Y') }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Duration:</div>
                    <div class="detail-value">
                        {{ $lesson->slot->start_time ?? 'N/A' }} - {{ $lesson->slot->end_time ?? 'N/A' }}
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Room:</div>
                    <div class="detail-value">
                        @if($lesson->timetable->lecture_type === 'online')
                            <span class="badge bg-success">Online Meeting</span>
                            @if($lesson->room)
                                <br><small>{{ $lesson->room }}</small>
                            @endif
                        @elseif($lesson->timetable->lecture_type === 'hybrid')
                            <span class="badge bg-warning">Hybrid</span>
                            @if($lesson->room)
                                <br><small>{{ $lesson->room }}</small>
                            @endif
                        @else
                            {{ $lesson->room ?? 'TBA' }}
                        @endif
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Type:</div>
                    <div class="detail-value">
                        @if($lesson->timetable->lecture_type === 'online')
                            <span class="badge bg-success">Online Lecture</span>
                        @elseif($lesson->timetable->lecture_type === 'hybrid')
                            <span class="badge bg-warning">Hybrid Lecture</span>
                        @else
                            <span class="badge bg-primary">Physical Lecture</span>
                        @endif
                    </div>
                </div>
                @if($lesson->actual_start_time && $lesson->actual_end_time)
                <div class="detail-row">
                    <div class="detail-label">Actual Duration:</div>
                    <div class="detail-value">
                        {{ $lesson->actual_start_time->format('H:i') }} - {{ $lesson->actual_end_time->format('H:i') }}
                    </div>
                </div>
                @endif
            </div>

            <div class="summary-section">
                <h4>📝 Next Steps:</h4>
                <ul>
                    @if($lesson->timetable->lecture_type === 'online')
                        <li>Download any shared materials from the online session</li>
                        <li>Review the recorded session if available</li>
                        <li>Complete any assigned homework or readings</li>
                        <li>Check for announcements or updates</li>
                    @elseif($lesson->timetable->lecture_type === 'hybrid')
                        <li>Review today's materials (physical or digital)</li>
                        <li>Access any online resources shared during class</li>
                        <li>Complete any assigned homework or readings</li>
                        <li>Prepare for upcoming assignments or exams</li>
                    @else
                        <li>Review today's materials and notes</li>
                        <li>Complete any assigned homework or readings</li>
                        <li>Prepare for upcoming assignments or exams</li>
                        <li>Check for announcements or updates</li>
                    @endif
                </ul>
            </div>

            <p>Thank you for your participation in today's class!</p>

            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ url('/student/courses') }}" class="btn btn-info">Course Materials</a>
                <a href="{{ url('/student/assignments') }}" class="btn">View Assignments</a>
            </div>
        </div>

        <div class="footer">
            <p><strong>Education Management System</strong></p>
            <p>This is an automated notification. Please do not reply to this email.</p>
            <p>For support, contact: support@yourinstitution.edu</p>
        </div>
    </div>
</body>
</html>

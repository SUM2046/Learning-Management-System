<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

// Test route for assign all degree courses
Route::get('/test-assign-courses', function () {
    $batch = \App\Models\Batch::first();
    if (!$batch) {
        return 'No batch found';
    }
    
    // Test degree courses
    $degreeCourses = \App\Models\Course::whereHas('courseDegreeSemesters', function($query) use ($batch) {
        $query->where('degree_id', $batch->degree_id);
    })->where('status', 'published')->get();
    
    // Test standalone courses
    $standaloneCourses = \App\Models\Course::whereDoesntHave('courseDegreeSemesters')
        ->where('status', 'published')->get();
    
    $coursesBefore = $batch->courses()->count();
    $batch->assignAllDegreeCourses();
    $coursesAfter = $batch->courses()->count();
    
    return "Batch: {$batch->batch_id} - Degree: " . ($batch->degree_id ?? 'NULL') . 
           "<br>Degree Courses Available: " . $degreeCourses->count() .
           "<br>Standalone Courses Available: " . $standaloneCourses->count() .
           "<br>Courses before: {$coursesBefore} - Courses after: {$coursesAfter}";
});

// Debug route for course assignment
Route::get('/debug-course-assignment', function () {
    $batch = \App\Models\Batch::first();
    if (!$batch) {
        return 'No batch found';
    }
    
    // Test the assignCourse method directly
    $course = \App\Models\Course::first();
    if ($course) {
        $batch->assignCourse($course, 'degree', true, 'Test assignment');
        return "Direct assignment test: Course {$course->title} assigned to batch {$batch->batch_id}";
    }
    
    return 'No course found';
});

// Debug route to test form data structure
Route::post('/debug-form-data', function (\Illuminate\Http\Request $request) {
    return response()->json([
        'raw_data' => $request->all(),
        'courses' => $request->input('courses', []),
        'valid_courses' => collect($request->input('courses', []))->filter(function($courseData) {
            return isset($courseData['course_id']) && !empty($courseData['course_id']);
        })->toArray()
    ]);
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Profile Routes (for all authenticated users)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/settings', [App\Http\Controllers\ProfileController::class, 'settings'])->name('profile.settings');
    Route::put('/profile/settings', [App\Http\Controllers\ProfileController::class, 'updateSettings'])->name('profile.settings.update');
    Route::put('/profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::delete('/profile/avatar', [App\Http\Controllers\ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', App\Http\Controllers\Admin\UserController::class);
    Route::post('/users/{id}/suspend', [App\Http\Controllers\Admin\UserController::class, 'suspend'])->name('users.suspend');
    Route::post('/users/import', [App\Http\Controllers\Admin\UserController::class, 'import'])->name('users.import');
    Route::get('/users/export/{role?}', [App\Http\Controllers\Admin\UserController::class, 'export'])->name('users.export');

    // Academic Management Routes
    Route::resource('degrees', App\Http\Controllers\DegreeController::class);
    Route::resource('semesters', App\Http\Controllers\SemesterController::class);
    Route::resource('batches', App\Http\Controllers\Admin\BatchController::class);
    Route::resource('courses', App\Http\Controllers\Admin\CourseController::class);
    Route::resource('modules', App\Http\Controllers\Admin\ModuleController::class);
    Route::resource('lessons', App\Http\Controllers\Admin\LessonController::class);
    Route::resource('course-degree-semesters', App\Http\Controllers\CourseDegreeSemesterController::class);
    
    // Enrollment and Payment Management Routes
    Route::resource('enrollments', App\Http\Controllers\Admin\EnrollmentController::class);
    Route::get('payments/statistics', [App\Http\Controllers\Admin\PaymentController::class, 'statistics'])->name('payments.statistics');
    Route::get('payments/overview', [App\Http\Controllers\Admin\PaymentController::class, 'overview'])->name('payments.overview');
    Route::get('payments/overdue', [App\Http\Controllers\Admin\PaymentController::class, 'overduePayments'])->name('payments.overdue');
    Route::get('payments/summary', [App\Http\Controllers\Admin\PaymentController::class, 'summary'])->name('payments.summary');
    Route::get('payments/student/{student}', [App\Http\Controllers\Admin\PaymentController::class, 'studentPayments'])->name('payments.student');
    Route::get('payments/{payment}/receipt', [App\Http\Controllers\Admin\PaymentController::class, 'downloadReceipt'])->name('payments.receipt');
    Route::get('payments/pending-approvals', [App\Http\Controllers\Admin\PaymentController::class, 'pendingApprovals'])->name('payments.pending-approvals');
    Route::post('payments/{payment}/approve-slip', [App\Http\Controllers\Admin\PaymentController::class, 'approveSlip'])->name('payments.approve-slip');
    Route::post('payments/{payment}/reject-slip', [App\Http\Controllers\Admin\PaymentController::class, 'rejectSlip'])->name('payments.reject-slip');
    Route::get('payments/{payment}/view-slip', [App\Http\Controllers\Admin\PaymentController::class, 'viewSlip'])->name('payments.view-slip');
    Route::get('payments/{payment}/download-slip', [App\Http\Controllers\Admin\PaymentController::class, 'downloadSlip'])->name('payments.download-slip');
    Route::resource('payments', App\Http\Controllers\Admin\PaymentController::class);
    Route::get('enrollments/batch/{batch}/students', [App\Http\Controllers\Admin\EnrollmentController::class, 'getBatchStudents'])->name('enrollments.batch.students');
    Route::get('enrollments/degree/{degree}/courses', [App\Http\Controllers\Admin\EnrollmentController::class, 'getDegreeCourses'])->name('enrollments.degree.courses');
    Route::resource('installment-plans', App\Http\Controllers\Admin\InstallmentPlanController::class);
    
    // Timetable Management Routes
    Route::resource('timetables', App\Http\Controllers\Admin\TimetableController::class);
    Route::post('timetables/{timetable}/activate', [App\Http\Controllers\Admin\TimetableController::class, 'activate'])->name('timetables.activate');
    Route::get('timetables/{timetable}/test-activate', [App\Http\Controllers\Admin\TimetableController::class, 'testActivate'])->name('timetables.test-activate');
    Route::post('timetables/{timetable}/archive', [App\Http\Controllers\Admin\TimetableController::class, 'archive'])->name('timetables.archive');
    Route::post('timetables/{timetable}/clone', [App\Http\Controllers\Admin\TimetableController::class, 'clone'])->name('timetables.clone');
    Route::get('timetables/bulk/create', [App\Http\Controllers\Admin\TimetableController::class, 'bulkCreate'])->name('timetables.bulk.create');
    Route::post('timetables/bulk/store', [App\Http\Controllers\Admin\TimetableController::class, 'bulkStore'])->name('timetables.bulk.store');
    Route::get('timetables/{timetable}/data', [App\Http\Controllers\Admin\TimetableController::class, 'getTimetableData'])->name('timetables.data');
    
    // Timetable Slots Routes
    Route::resource('timetables.slots', App\Http\Controllers\Admin\TimetableSlotController::class);
    Route::get('timetables/{timetable}/slots/bulk/create', [App\Http\Controllers\Admin\TimetableSlotController::class, 'bulkCreate'])->name('timetables.slots.bulk.create');
    Route::post('timetables/{timetable}/slots/bulk/store', [App\Http\Controllers\Admin\TimetableSlotController::class, 'bulkStore'])->name('timetables.slots.bulk.store');
    Route::post('timetables/{timetable}/slots/generate-default', [App\Http\Controllers\Admin\TimetableSlotController::class, 'generateDefault'])->name('timetables.slots.generate.default');
    
    // Timetable Lessons Routes
    Route::resource('timetables.lessons', App\Http\Controllers\Admin\TimetableLessonController::class);
    Route::post('timetables/{timetable}/lessons/{lesson}/reschedule', [App\Http\Controllers\Admin\TimetableLessonController::class, 'reschedule'])->name('timetables.lessons.reschedule');
    Route::post('timetables/{timetable}/lessons/{lesson}/cancel', [App\Http\Controllers\Admin\TimetableLessonController::class, 'cancel'])->name('timetables.lessons.cancel');
    Route::get('timetables/{timetable}/lessons/bulk/create', [App\Http\Controllers\Admin\TimetableLessonController::class, 'bulkCreate'])->name('timetables.lessons.bulk.create');
    Route::post('timetables/{timetable}/lessons/bulk/store', [App\Http\Controllers\Admin\TimetableLessonController::class, 'bulkStore'])->name('timetables.lessons.bulk.store');
    Route::get('courses/{course}/lessons', [App\Http\Controllers\Admin\TimetableLessonController::class, 'getCourseLessons'])->name('courses.lessons');
    Route::get('lessons/course-lessons/{course}', [App\Http\Controllers\Admin\TimetableLessonController::class, 'getCourseLessons'])->name('lessons.course-lessons');
    Route::get('timetables/{timetable}/teacher-availability', [App\Http\Controllers\Admin\TimetableLessonController::class, 'getTeacherAvailability'])->name('timetables.teacher.availability');
    
    // Batch Course Management Routes
    Route::get('batches/{batch}/courses', [App\Http\Controllers\Admin\BatchCourseController::class, 'index'])->name('batches.courses.index');
    Route::get('batches/{batch}/courses/create', [App\Http\Controllers\Admin\BatchCourseController::class, 'create'])->name('batches.courses.create');
    Route::post('batches/{batch}/courses', [App\Http\Controllers\Admin\BatchCourseController::class, 'store'])->name('batches.courses.store');
    Route::put('batches/{batch}/courses/{course}', [App\Http\Controllers\Admin\BatchCourseController::class, 'update'])->name('batches.courses.update');
    Route::delete('batches/{batch}/courses/{course}', [App\Http\Controllers\Admin\BatchCourseController::class, 'destroy'])->name('batches.courses.destroy');
    Route::post('batches/{batch}/courses/bulk-destroy', [App\Http\Controllers\Admin\BatchCourseController::class, 'bulkDestroy'])->name('batches.courses.bulk-destroy');
    Route::post('batches/{batch}/courses/assign-all-degree', [App\Http\Controllers\Admin\BatchCourseController::class, 'assignAllDegreeCourses'])->name('batches.courses.assign-all-degree');
    Route::post('batches/{batch}/courses/{course}/toggle-active', [App\Http\Controllers\Admin\BatchCourseController::class, 'toggleActive'])->name('batches.courses.toggle-active');
    
    // Results Management Routes
    Route::get('results', [App\Http\Controllers\Admin\ResultsController::class, 'index'])->name('results.index');
    Route::post('results/semester', [App\Http\Controllers\Admin\ResultsController::class, 'generateSemesterResults'])->name('results.semester');
    Route::post('results/year', [App\Http\Controllers\Admin\ResultsController::class, 'generateYearResults'])->name('results.year');
    Route::post('results/degree', [App\Http\Controllers\Admin\ResultsController::class, 'generateDegreeResults'])->name('results.degree');
    Route::get('results/download-pass-list', [App\Http\Controllers\Admin\ResultsController::class, 'downloadPassList'])->name('results.download-pass-list');
    Route::get('results/student-details/{degree}/{semester}/{student}', [App\Http\Controllers\Admin\ResultsController::class, 'studentDetails'])->name('results.student-details');
    Route::get('batches/by-degree/{degree}', [App\Http\Controllers\Admin\BatchController::class, 'getByDegree'])->name('batches.by-degree');
    Route::get('semesters/by-degree/{degree}', [App\Http\Controllers\SemesterController::class, 'getByDegree'])->name('semesters.by-degree');
    
    // Reports Routes
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\ReportsController::class, 'index'])->name('index');
        Route::get('/enrollments', [App\Http\Controllers\Admin\ReportsController::class, 'enrollments'])->name('enrollments');
        Route::get('/payments', [App\Http\Controllers\Admin\ReportsController::class, 'payments'])->name('payments');
        Route::get('/attendance', [App\Http\Controllers\Admin\ReportsController::class, 'attendance'])->name('attendance');
        Route::get('/courses', [App\Http\Controllers\Admin\ReportsController::class, 'courses'])->name('courses');
        Route::get('/students', [App\Http\Controllers\Admin\ReportsController::class, 'students'])->name('students');
        Route::get('/teachers', [App\Http\Controllers\Admin\ReportsController::class, 'teachers'])->name('teachers');
        Route::get('/export/{type}', [App\Http\Controllers\Admin\ReportsController::class, 'export'])->name('export');
    });
});

// Teacher Routes
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Teacher\DashboardController::class, 'index'])->name('dashboard');
    
    // Timetable Routes for Teachers
    Route::get('timetables', [App\Http\Controllers\Teacher\TimetableController::class, 'index'])->name('timetables.index');
    Route::get('timetables/{timetable}', [App\Http\Controllers\Teacher\TimetableController::class, 'show'])->name('timetables.show');
    Route::get('timetables/today/schedule', [App\Http\Controllers\Teacher\TimetableController::class, 'today'])->name('timetables.today');
    Route::get('timetables/upcoming/lessons', [App\Http\Controllers\Teacher\TimetableController::class, 'upcoming'])->name('timetables.upcoming');
    Route::get('timetables/{timetable}/upcoming/lessons', [App\Http\Controllers\Teacher\TimetableController::class, 'upcomingForTimetable'])->name('timetables.upcoming.specific');
    Route::get('timetables/history/lessons', [App\Http\Controllers\Teacher\TimetableController::class, 'history'])->name('timetables.history');
    Route::get('timetables/{timetable}/history/lessons', [App\Http\Controllers\Teacher\TimetableController::class, 'historyForTimetable'])->name('timetables.history.specific');
    
    // Module Management Routes for Teachers
    Route::resource('modules', App\Http\Controllers\Teacher\ModuleController::class);

    // Lesson Management Routes for Teachers (CRUD without delete)
    Route::get('lessons', [App\Http\Controllers\Teacher\LessonController::class, 'index'])->name('lessons.index');
    Route::get('lessons/create', [App\Http\Controllers\Teacher\LessonController::class, 'create'])->name('lessons.create');
    Route::post('lessons', [App\Http\Controllers\Teacher\LessonController::class, 'store'])->name('lessons.store');
    Route::get('lessons/{lesson}', [App\Http\Controllers\Teacher\LessonController::class, 'show'])->name('lessons.show');
    Route::get('lessons/{lesson}/edit', [App\Http\Controllers\Teacher\LessonController::class, 'edit'])->name('lessons.edit');
    Route::put('lessons/{lesson}', [App\Http\Controllers\Teacher\LessonController::class, 'update'])->name('lessons.update');
    Route::post('lessons/{lesson}/hide', [App\Http\Controllers\Teacher\LessonController::class, 'hide'])->name('lessons.hide');
    Route::post('lessons/{lesson}/show', [App\Http\Controllers\Teacher\LessonController::class, 'showLesson'])->name('lessons.showLesson');

    // Timetable Lesson Management Routes for Teachers
    Route::post('timetable-lessons/{timetableLesson}/start', [App\Http\Controllers\Teacher\TimetableLessonController::class, 'start'])->name('timetable-lessons.start');
    Route::post('timetable-lessons/{timetableLesson}/end', [App\Http\Controllers\Teacher\TimetableLessonController::class, 'end'])->name('timetable-lessons.end');
    Route::post('timetable-lessons/{timetableLesson}/complete', [App\Http\Controllers\Teacher\TimetableLessonController::class, 'complete'])->name('timetable-lessons.complete');
    Route::post('timetable-lessons/{timetableLesson}/cancel', [App\Http\Controllers\Teacher\TimetableLessonController::class, 'cancel'])->name('timetable-lessons.cancel');
    Route::get('timetable-lessons/{timetableLesson}', [App\Http\Controllers\Teacher\TimetableLessonController::class, 'show'])->name('timetable-lessons.show');

            // Assignment Management Routes
            Route::resource('assignments', App\Http\Controllers\Teacher\AssignmentController::class);
            Route::post('assignments/{assignment}/upload', [App\Http\Controllers\Teacher\AssignmentController::class, 'uploadFile'])->name('assignments.upload');
            Route::get('assignments/{assignment}/download/{submission}', [App\Http\Controllers\Teacher\AssignmentController::class, 'downloadSubmission'])->name('assignments.download');
            Route::post('assignments/{assignment}/grade/{submission}', [App\Http\Controllers\Teacher\AssignmentController::class, 'gradeSubmission'])->name('assignments.grade');
            Route::get('assignments/{assignment}/submissions', [App\Http\Controllers\Teacher\AssignmentController::class, 'submissions'])->name('assignments.submissions');
            Route::get('assignments/{assignment}/download-student-list', [App\Http\Controllers\Teacher\AssignmentController::class, 'downloadStudentList'])->name('assignments.download-student-list');
            Route::post('assignments/{assignment}/bulk-upload-marks', [App\Http\Controllers\Teacher\AssignmentController::class, 'bulkUploadMarks'])->name('assignments.bulk-upload-marks');
            Route::post('assignments/{assignment}/test-bulk-upload', [App\Http\Controllers\Teacher\AssignmentController::class, 'testBulkUpload'])->name('assignments.test-bulk-upload');
            Route::get('assignments/{assignment}/download-all-submissions', [App\Http\Controllers\Teacher\AssignmentController::class, 'downloadAllSubmissions'])->name('assignments.download-all-submissions');

            // Exam Management Routes
            Route::resource('exams', App\Http\Controllers\Teacher\ExamController::class);
            Route::get('exams/{exam}/submissions', [App\Http\Controllers\Teacher\ExamController::class, 'submissions'])->name('exams.submissions');
            Route::get('exams/{exam}/download-student-list', [App\Http\Controllers\Teacher\ExamController::class, 'downloadStudentList'])->name('exams.download-student-list');
            Route::post('exams/{exam}/bulk-upload-marks', [App\Http\Controllers\Teacher\ExamController::class, 'bulkUploadMarks'])->name('exams.bulk-upload-marks');
            Route::get('exams/{exam}/download-all-submissions', [App\Http\Controllers\Teacher\ExamController::class, 'downloadAllSubmissions'])->name('exams.download-all-submissions');
    
            // Grade Management Routes
            Route::get('grades', [App\Http\Controllers\Teacher\GradeController::class, 'index'])->name('grades.index');
            Route::get('grades/course/{course}', [App\Http\Controllers\Teacher\GradeController::class, 'courseGrades'])->name('grades.course');
            Route::get('grades/course/{course}/student/{student}', [App\Http\Controllers\Teacher\GradeController::class, 'studentDetails'])->name('grades.student-details');
            Route::post('grades/calculate-semester-gpa', [App\Http\Controllers\Teacher\GradeController::class, 'calculateSemesterGPA'])->name('grades.calculate-semester-gpa');
            Route::post('grades/save-semester-results', [App\Http\Controllers\Teacher\GradeController::class, 'saveSemesterResults'])->name('grades.save-semester-results');
    
            // Teacher Settings Routes
            Route::get('settings', [App\Http\Controllers\Teacher\SettingsController::class, 'index'])->name('settings.index');
            Route::put('settings', [App\Http\Controllers\Teacher\SettingsController::class, 'update'])->name('settings.update');
    
    // Attendance Management Routes
    Route::get('attendance', [App\Http\Controllers\Teacher\AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('attendance/course/{course}', [App\Http\Controllers\Teacher\AttendanceController::class, 'courseAttendance'])->name('attendance.course');
    Route::get('attendance/student/{student}', [App\Http\Controllers\Teacher\AttendanceController::class, 'studentAttendance'])->name('attendance.student');
    
    // Course Management Routes
    Route::get('courses', [App\Http\Controllers\Teacher\CourseController::class, 'index'])->name('courses.index');
    Route::get('courses/{course}', [App\Http\Controllers\Teacher\CourseController::class, 'show'])->name('courses.show');
    Route::get('courses/{course}/students', [App\Http\Controllers\Teacher\CourseController::class, 'students'])->name('courses.students');
    
    // Reports Routes
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [App\Http\Controllers\Teacher\ReportController::class, 'index'])->name('index');
        Route::get('/attendance', [App\Http\Controllers\Teacher\ReportController::class, 'attendance'])->name('attendance');
        Route::get('/grades', [App\Http\Controllers\Teacher\ReportController::class, 'grades'])->name('grades');
        Route::get('/course-performance/{course}', [App\Http\Controllers\Teacher\ReportController::class, 'coursePerformance'])->name('course-performance');
        Route::get('/assignments', [App\Http\Controllers\Teacher\ReportController::class, 'assignments'])->name('assignments');
        Route::get('/exams', [App\Http\Controllers\Teacher\ReportController::class, 'exams'])->name('exams');
    });
    
    // Settings Routes
    Route::get('settings', [App\Http\Controllers\Teacher\SettingsController::class, 'index'])->name('settings.index');
    Route::put('settings', [App\Http\Controllers\Teacher\SettingsController::class, 'update'])->name('settings.update');
});

// Student Routes
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Student\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/test', function () { return view('student.test'); })->name('test');
    Route::post('/enrollment/request', [App\Http\Controllers\Student\DashboardController::class, 'requestEnrollment'])->name('enrollment.request');
    
    // Course Management Routes
    Route::get('courses', [App\Http\Controllers\Student\CourseController::class, 'index'])->name('courses.index');
    Route::get('courses/lessons', [App\Http\Controllers\Student\CourseController::class, 'lessons'])->name('courses.lessons');
    Route::get('courses/{course}', [App\Http\Controllers\Student\CourseController::class, 'show'])->name('courses.show');
    
    // Assignment Management Routes
    Route::get('assignments', [App\Http\Controllers\Student\AssignmentController::class, 'index'])->name('assignments.index');
    Route::get('assignments/{assignment}', [App\Http\Controllers\Student\AssignmentController::class, 'show'])->name('assignments.show');
    Route::post('assignments/{assignment}/submit', [App\Http\Controllers\Student\AssignmentController::class, 'submit'])->name('assignments.submit');
    Route::get('assignments/{assignment}/download', [App\Http\Controllers\Student\AssignmentController::class, 'downloadFile'])->name('assignments.download');
    Route::get('assignments/{assignment}/submissions/{submission}/download', [App\Http\Controllers\Student\AssignmentController::class, 'downloadSubmission'])->name('assignments.submission.download');
    
    // Exam Management Routes
    Route::get('exams', [App\Http\Controllers\Student\ExamController::class, 'index'])->name('exams.index');
    Route::get('exams/{exam}', [App\Http\Controllers\Student\ExamController::class, 'show'])->name('exams.show');
    Route::post('exams/{exam}/submit', [App\Http\Controllers\Student\ExamController::class, 'submit'])->name('exams.submit');
    Route::get('exams/{exam}/result', [App\Http\Controllers\Student\ExamController::class, 'result'])->name('exams.result');
    
    // Payment Management Routes
    Route::get('payments', [App\Http\Controllers\Student\PaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/{payment}', [App\Http\Controllers\Student\PaymentController::class, 'show'])->name('payments.show');
    Route::post('payments/stripe/process', [App\Http\Controllers\Student\PaymentController::class, 'processStripePayment'])->name('payments.stripe.process');
    Route::post('payments/{payment}/upload-slip', [App\Http\Controllers\Student\PaymentController::class, 'uploadSlip'])->name('payments.upload-slip');
    Route::get('payments/{payment}/view-slip', [App\Http\Controllers\Student\PaymentController::class, 'viewSlip'])->name('payments.view-slip');
    Route::get('payments/{payment}/download-slip', [App\Http\Controllers\Student\PaymentController::class, 'downloadSlip'])->name('payments.download-slip');
    Route::get('payments/{payment}/download-receipt', [App\Http\Controllers\Student\PaymentController::class, 'downloadReceipt'])->name('payments.download-receipt');
    Route::get('payments/methods', [App\Http\Controllers\Student\PaymentController::class, 'getPaymentMethods'])->name('payments.methods');
    Route::post('enrollments/{enrollment}/payment', [App\Http\Controllers\Student\PaymentController::class, 'createEnrollmentPayment'])->name('enrollments.payment');
    Route::post('payments/process-installment', [App\Http\Controllers\Student\PaymentController::class, 'processInstallmentPayment'])->name('payments.process-installment');
    
    // Stripe Payment Routes
    Route::post('stripe/create-payment-intent', [App\Http\Controllers\StripePaymentController::class, 'createPaymentIntent'])->name('stripe.create-payment-intent');
    Route::post('stripe/process-payment', [App\Http\Controllers\StripePaymentController::class, 'processPayment'])->name('stripe.process-payment');
    Route::get('stripe/payment-methods', [App\Http\Controllers\StripePaymentController::class, 'getPaymentMethods'])->name('stripe.payment-methods');
    Route::post('stripe/create-payment-method', [App\Http\Controllers\StripePaymentController::class, 'createPaymentMethod'])->name('stripe.create-payment-method');
    Route::post('payments/{payment}/refund', [App\Http\Controllers\StripePaymentController::class, 'refundPayment'])->name('payments.refund');
    
    // Attendance Management Routes
    Route::get('attendance', [App\Http\Controllers\Student\AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('attendance/course', [App\Http\Controllers\Student\AttendanceController::class, 'courseAttendance'])->name('attendance.course');
    Route::get('attendance/calendar', [App\Http\Controllers\Student\AttendanceController::class, 'getCalendarData'])->name('attendance.calendar');
    
    // Grade Management Routes
    Route::get('grades', [App\Http\Controllers\Student\GradeController::class, 'index'])->name('grades.index');
    Route::get('grades/course/{course}', [App\Http\Controllers\Student\GradeController::class, 'courseGrades'])->name('grades.course');
    Route::get('grades/transcript', [App\Http\Controllers\Student\GradeController::class, 'transcript'])->name('grades.transcript');
    
    // Timetable Management Routes
    Route::get('timetable', [App\Http\Controllers\Student\TimetableController::class, 'index'])->name('timetable.index');
    Route::get('timetable/today', [App\Http\Controllers\Student\TimetableController::class, 'today'])->name('timetable.today');
    Route::get('timetable/upcoming', [App\Http\Controllers\Student\TimetableController::class, 'upcoming'])->name('timetable.upcoming');
    Route::get('timetable/history', [App\Http\Controllers\Student\TimetableController::class, 'history'])->name('timetable.history');
    Route::post('timetable/{timetableLesson}/mark-attendance', [App\Http\Controllers\Student\TimetableController::class, 'markAttendance'])->name('timetable.mark-attendance');
    Route::get('timetable/{timetableLesson}', [App\Http\Controllers\Student\TimetableController::class, 'show'])->name('timetable.show');
    Route::get('timetable/calendar/data', [App\Http\Controllers\Student\TimetableController::class, 'getCalendarData'])->name('timetable.calendar');
});

// Stripe Webhook Route (no authentication required)
Route::post('/stripe/webhook', [App\Http\Controllers\StripePaymentController::class, 'handleWebhook'])->name('stripe.webhook');

// Test Stripe Integration
Route::get('/test-stripe', function () {
    try {
        $stripeService = app(\App\Services\StripeService::class);
        return response()->json(['status' => 'success', 'message' => 'Stripe service loaded successfully']);
    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
    }
});

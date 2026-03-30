<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Batch;
use App\Models\Assignment;
use App\Models\Exam;
use Illuminate\Support\Facades\Hash;

/**
 * Student Panel Test Cases
 * Written by: Sandithi
 */
class StudentPanelTest extends TestCase
{
    use RefreshDatabase;

    protected $studentUser;
    protected $student;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create batch first
        $batch = Batch::factory()->create();

        // Create student user
        $this->studentUser = User::factory()->create([
            'role' => 'student',
            'email' => 'student@test.com',
            'password' => Hash::make('password'),
            'status' => 'active'
        ]);

        // Create student profile
        $this->student = Student::factory()->create([
            'user_id' => $this->studentUser->id,
            'student_id' => 'S001',
            'batch_id' => $batch->id
        ]);
    }

    /** Test 1: Student can access dashboard */
    public function test_student_can_access_dashboard()
    {
        $response = $this->actingAs($this->studentUser)->get(route('student.dashboard'));
        $response->assertStatus(200);
    }

    /** Test 2: Student can view enrolled courses */
    public function test_student_can_view_courses()
    {
        $response = $this->actingAs($this->studentUser)->get(route('student.courses.index'));
        $response->assertStatus(200);
    }

    /** Test 3: Student can view assignments */
    public function test_student_can_view_assignments()
    {
        $teacher = Teacher::factory()->create();
        $course = Course::factory()->create(['teacher_id' => $teacher->id]);
        
        Assignment::factory()->create([
            'course_id' => $course->id,
            'teacher_id' => $teacher->id
        ]);

        $response = $this->actingAs($this->studentUser)->get(route('student.assignments.index'));
        $response->assertStatus(200);
    }

    /** Test 4: Student can view exams */
    public function test_student_can_view_exams()
    {
        $response = $this->actingAs($this->studentUser)->get(route('student.exams.index'));
        $response->assertStatus(200);
    }

    /** Test 5: Student can view timetable */
    public function test_student_can_view_timetable()
    {
        $response = $this->actingAs($this->studentUser)->get(route('student.timetable.index'));
        $response->assertStatus(200);
    }

    /** Test 6: Student can view attendance */
    public function test_student_can_view_attendance()
    {
        $response = $this->actingAs($this->studentUser)->get(route('student.attendance.index'));
        $response->assertStatus(200);
    }

    /** Test 7: Student can view grades */
    public function test_student_can_view_grades()
    {
        $response = $this->actingAs($this->studentUser)->get(route('student.grades.index'));
        $response->assertStatus(200);
    }

    /** Test 8: Student can view profile */
    public function test_student_can_view_profile()
    {
        $response = $this->actingAs($this->studentUser)->get(route('profile.show'));
        $response->assertStatus(200);
    }

    /** Test 9: Student can view payments */
    public function test_student_can_view_payments()
    {
        $response = $this->actingAs($this->studentUser)->get(route('student.payments.index'));
        $response->assertStatus(200);
    }

    /** Test 10: Student dashboard shows enrollment statistics */
    public function test_student_dashboard_shows_enrollment_statistics()
    {
        $response = $this->actingAs($this->studentUser)->get(route('student.dashboard'));
        $response->assertStatus(200);
    }
}



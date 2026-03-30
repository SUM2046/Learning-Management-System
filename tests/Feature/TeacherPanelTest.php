<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Student;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\Lesson;
use Illuminate\Support\Facades\Hash;

/**
 * Teacher Panel Test Cases
 * Written by: Sandithi
 */
class TeacherPanelTest extends TestCase
{
    use RefreshDatabase;

    protected $teacherUser;
    protected $teacher;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create teacher user
        $this->teacherUser = User::factory()->create([
            'role' => 'teacher',
            'email' => 'teacher@test.com',
            'password' => Hash::make('password'),
            'status' => 'active'
        ]);

        // Create teacher profile
        $this->teacher = Teacher::factory()->create([
            'user_id' => $this->teacherUser->id,
            'teacher_id' => 'T001',
            'department' => 'Computer Science',
            'specialization' => 'Software Engineering'
        ]);
    }

    /** Test 1: Teacher can access dashboard */
    public function test_teacher_can_access_dashboard()
    {
        $response = $this->actingAs($this->teacherUser)->get(route('teacher.dashboard'));
        $response->assertStatus(200);
    }

    /** Test 2: Teacher can view their courses */
    public function test_teacher_can_view_courses()
    {
        // Create courses for this teacher
        Course::factory()->count(3)->create([
            'teacher_id' => $this->teacher->id
        ]);

        $response = $this->actingAs($this->teacherUser)->get(route('teacher.courses.index'));
        $response->assertStatus(200);
    }

    /** Test 3: Teacher can view students in their courses */
    public function test_teacher_can_view_course_students()
    {
        $course = Course::factory()->create([
            'teacher_id' => $this->teacher->id
        ]);

        $response = $this->actingAs($this->teacherUser)->get(route('teacher.courses.show', $course->id));
        $response->assertStatus(200);
    }

    /** Test 4: Teacher can view assignments */
    public function test_teacher_can_view_assignments()
    {
        $course = Course::factory()->create(['teacher_id' => $this->teacher->id]);
        Assignment::factory()->count(5)->create([
            'teacher_id' => $this->teacher->id,
            'course_id' => $course->id
        ]);

        $response = $this->actingAs($this->teacherUser)->get(route('teacher.assignments.index'));
        $response->assertStatus(200);
    }

    /** Test 5: Teacher can view exams */
    public function test_teacher_can_view_exams()
    {
        $course = Course::factory()->create(['teacher_id' => $this->teacher->id]);
        Exam::factory()->count(3)->create([
            'teacher_id' => $this->teacher->id,
            'course_id' => $course->id
        ]);

        $response = $this->actingAs($this->teacherUser)->get(route('teacher.exams.index'));
        $response->assertStatus(200);
    }

    /** Test 6: Teacher can view attendance */
    public function test_teacher_can_view_attendance()
    {
        $response = $this->actingAs($this->teacherUser)->get(route('teacher.attendance.index'));
        $response->assertStatus(200);
    }

    /** Test 7: Teacher can view timetable */
    public function test_teacher_can_view_timetable()
    {
        $response = $this->actingAs($this->teacherUser)->get(route('teacher.timetables.index'));
        $response->assertStatus(200);
    }

    /** Test 8: Teacher can view their profile */
    public function test_teacher_can_view_profile()
    {
        $response = $this->actingAs($this->teacherUser)->get(route('profile.show'));
        $response->assertStatus(200);
    }

    /** Test 9: Teacher dashboard shows course statistics */
    public function test_teacher_dashboard_shows_course_statistics()
    {
        Course::factory()->count(5)->create([
            'teacher_id' => $this->teacher->id
        ]);

        $response = $this->actingAs($this->teacherUser)->get(route('teacher.dashboard'));
        $response->assertStatus(200);
    }

    /** Test 10: Teacher can access grades/reports */
    public function test_teacher_can_view_grades()
    {
        $response = $this->actingAs($this->teacherUser)->get(route('teacher.grades.index'));
        $response->assertStatus(200);
    }
}



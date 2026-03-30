<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentTest extends TestCase
{
    use RefreshDatabase;

    private function makeStudent(): User
    {
        return User::factory()->create(['role' => 'student']);
    }

    private function makeInstructor(): User
    {
        return User::factory()->create(['role' => 'instructor']);
    }

    private function makePublishedCourse(User $instructor): Course
    {
        return Course::create([
            'title'         => 'PHP Basics',
            'description'   => 'Learn PHP.',
            'level'         => 'beginner',
            'instructor_id' => $instructor->id,
            'status'        => 'published',
        ]);
    }

    public function test_student_can_enroll_in_published_course(): void
    {
        $student    = $this->makeStudent();
        $instructor = $this->makeInstructor();
        $course     = $this->makePublishedCourse($instructor);

        $response = $this->actingAs($student)->post('/enrollments', [
            'course_id' => $course->id,
        ]);

        $response->assertRedirect('/enrollments');
        $this->assertDatabaseHas('enrollments', [
            'user_id'   => $student->id,
            'course_id' => $course->id,
            'status'    => 'active',
        ]);
    }

    public function test_student_cannot_enroll_twice(): void
    {
        $student    = $this->makeStudent();
        $instructor = $this->makeInstructor();
        $course     = $this->makePublishedCourse($instructor);

        // First enrollment
        $this->actingAs($student)->post('/enrollments', ['course_id' => $course->id]);

        // Second attempt
        $response = $this->actingAs($student)->post('/enrollments', ['course_id' => $course->id]);
        $response->assertSessionHas('error');
    }

    public function test_student_cannot_enroll_in_draft_course(): void
    {
        $student    = $this->makeStudent();
        $instructor = $this->makeInstructor();
        $course = Course::create([
            'title'         => 'Draft Course',
            'description'   => 'Not published.',
            'level'         => 'beginner',
            'instructor_id' => $instructor->id,
            'status'        => 'draft',
        ]);

        $response = $this->actingAs($student)->post('/enrollments', ['course_id' => $course->id]);
        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('enrollments', ['user_id' => $student->id, 'course_id' => $course->id]);
    }

    public function test_student_can_update_progress(): void
    {
        $student    = $this->makeStudent();
        $instructor = $this->makeInstructor();
        $course     = $this->makePublishedCourse($instructor);

        $enrollment = Enrollment::create([
            'user_id'   => $student->id,
            'course_id' => $course->id,
            'status'    => 'active',
            'progress'  => 0,
        ]);

        $response = $this->actingAs($student)->patch("/enrollments/{$enrollment->id}/progress", [
            'progress' => 75,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('enrollments', ['id' => $enrollment->id, 'progress' => 75, 'status' => 'active']);
    }

    public function test_progress_100_marks_enrollment_completed(): void
    {
        $student    = $this->makeStudent();
        $instructor = $this->makeInstructor();
        $course     = $this->makePublishedCourse($instructor);

        $enrollment = Enrollment::create([
            'user_id'   => $student->id,
            'course_id' => $course->id,
            'status'    => 'active',
            'progress'  => 0,
        ]);

        $this->actingAs($student)->patch("/enrollments/{$enrollment->id}/progress", [
            'progress' => 100,
        ]);

        $this->assertDatabaseHas('enrollments', ['id' => $enrollment->id, 'status' => 'completed']);
    }

    public function test_student_can_drop_their_enrollment(): void
    {
        $student    = $this->makeStudent();
        $instructor = $this->makeInstructor();
        $course     = $this->makePublishedCourse($instructor);

        $enrollment = Enrollment::create([
            'user_id'   => $student->id,
            'course_id' => $course->id,
            'status'    => 'active',
            'progress'  => 0,
        ]);

        $response = $this->actingAs($student)->delete("/enrollments/{$enrollment->id}");
        $response->assertRedirect('/enrollments');
        $this->assertDatabaseMissing('enrollments', ['id' => $enrollment->id]);
    }

    public function test_student_cannot_update_another_students_progress(): void
    {
        $student1   = $this->makeStudent();
        $student2   = $this->makeStudent();
        $instructor = $this->makeInstructor();
        $course     = $this->makePublishedCourse($instructor);

        $enrollment = Enrollment::create([
            'user_id'   => $student1->id,
            'course_id' => $course->id,
            'status'    => 'active',
            'progress'  => 0,
        ]);

        $response = $this->actingAs($student2)->patch("/enrollments/{$enrollment->id}/progress", [
            'progress' => 50,
        ]);

        $response->assertStatus(403);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseTest extends TestCase
{
    use RefreshDatabase;

    private function makeInstructor(): User
    {
        return User::factory()->create(['role' => 'instructor']);
    }

    private function makeStudent(): User
    {
        return User::factory()->create(['role' => 'student']);
    }

    private function makeAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function makeCourse(User $instructor, array $attrs = []): Course
    {
        return Course::create(array_merge([
            'title'         => 'Test Course',
            'description'   => 'A test course description.',
            'level'         => 'beginner',
            'instructor_id' => $instructor->id,
            'status'        => 'published',
        ], $attrs));
    }

    public function test_student_can_view_course_list(): void
    {
        $student = $this->makeStudent();
        $instructor = $this->makeInstructor();
        $this->makeCourse($instructor);

        $response = $this->actingAs($student)->get('/courses');
        $response->assertStatus(200);
        $response->assertSee('Test Course');
    }

    public function test_instructor_can_create_course(): void
    {
        $instructor = $this->makeInstructor();

        $response = $this->actingAs($instructor)->post('/courses', [
            'title'       => 'New PHP Course',
            'description' => 'Learn PHP from scratch.',
            'level'       => 'beginner',
            'status'      => 'published',
            'category'    => 'Backend',
        ]);

        $response->assertRedirect('/courses');
        $this->assertDatabaseHas('courses', ['title' => 'New PHP Course', 'instructor_id' => $instructor->id]);
    }

    public function test_student_cannot_create_course(): void
    {
        $student = $this->makeStudent();

        $response = $this->actingAs($student)->post('/courses', [
            'title'       => 'Hacked Course',
            'description' => 'Should not exist.',
            'level'       => 'beginner',
            'status'      => 'published',
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('courses', ['title' => 'Hacked Course']);
    }

    public function test_instructor_can_edit_own_course(): void
    {
        $instructor = $this->makeInstructor();
        $course = $this->makeCourse($instructor);

        $response = $this->actingAs($instructor)->put("/courses/{$course->id}", [
            'title'       => 'Updated Title',
            'description' => 'Updated description.',
            'level'       => 'intermediate',
            'status'      => 'published',
        ]);

        $response->assertRedirect("/courses/{$course->id}");
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'title' => 'Updated Title']);
    }

    public function test_instructor_cannot_edit_other_instructors_course(): void
    {
        $instructor1 = $this->makeInstructor();
        $instructor2 = $this->makeInstructor();
        $course = $this->makeCourse($instructor1);

        $response = $this->actingAs($instructor2)->put("/courses/{$course->id}", [
            'title'       => 'Hijacked Title',
            'description' => 'Description.',
            'level'       => 'beginner',
            'status'      => 'published',
        ]);

        $response->assertStatus(403);
    }

    public function test_admin_can_delete_any_course(): void
    {
        $admin = $this->makeAdmin();
        $instructor = $this->makeInstructor();
        $course = $this->makeCourse($instructor);

        $response = $this->actingAs($admin)->delete("/courses/{$course->id}");
        $response->assertRedirect('/courses');
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_course_create_requires_valid_data(): void
    {
        $instructor = $this->makeInstructor();

        $response = $this->actingAs($instructor)->post('/courses', []);
        $response->assertSessionHasErrors(['title', 'description', 'level', 'status']);
    }

    public function test_students_only_see_published_courses(): void
    {
        $student = $this->makeStudent();
        $instructor = $this->makeInstructor();
        $this->makeCourse($instructor, ['title' => 'Published', 'status' => 'published']);
        $this->makeCourse($instructor, ['title' => 'Draft', 'status' => 'draft']);

        $response = $this->actingAs($student)->get('/courses');
        $response->assertSee('Published');
        $response->assertDontSee('Draft');
    }
}

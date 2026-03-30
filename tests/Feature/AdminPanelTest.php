<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Batch;
use App\Models\Degree;
use Illuminate\Support\Facades\Hash;

/**
 * Admin Panel Test Cases
 * Written by: Sandithi
 */
class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create admin user
        $this->admin = User::factory()->create([
            'role' => 'admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'status' => 'active'
        ]);
    }

    /** Test 1: Admin can access dashboard */
    public function test_admin_can_access_dashboard()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
    }

    /** Test 2: Admin can view users list */
    public function test_admin_can_view_users_list()
    {
        // Create some test users
        User::factory()->count(5)->create(['role' => 'student']);
        User::factory()->count(3)->create(['role' => 'teacher']);

        $response = $this->actingAs($this->admin)->get(route('admin.users.index'));
        $response->assertStatus(200);
    }

    /** Test 3: Admin can search users */
    public function test_admin_can_search_users()
    {
        $user = User::factory()->create(['name' => 'John Doe', 'email' => 'john@test.com', 'role' => 'student']);

        $response = $this->actingAs($this->admin)->get(route('admin.users.index', ['search' => 'John']));
        $response->assertStatus(200);
    }

    /** Test 4: Admin can filter users by role */
    public function test_admin_can_filter_users_by_role()
    {
        User::factory()->create(['role' => 'student']);
        User::factory()->create(['role' => 'teacher']);

        $response = $this->actingAs($this->admin)->get(route('admin.users.index', ['role' => 'student']));
        $response->assertStatus(200);
    }

    /** Test 5: Admin can view courses */
    public function test_admin_can_view_courses()
    {
        $teacher = Teacher::factory()->create();
        Course::factory()->count(3)->create(['teacher_id' => $teacher->id]);

        $response = $this->actingAs($this->admin)->get(route('admin.courses.index'));
        $response->assertStatus(200);
    }

    /** Test 6: Admin can view batches */
    public function test_admin_can_view_batches()
    {
        $degree = Degree::factory()->create();
        Batch::factory()->count(3)->create(['degree_id' => $degree->id]);

        $response = $this->actingAs($this->admin)->get(route('admin.batches.index'));
        $response->assertStatus(200);
    }

    /** Test 7: Admin can view students statistics */
    public function test_admin_dashboard_shows_student_statistics()
    {
        $batch = Batch::factory()->create();
        Student::factory()->count(10)->create(['batch_id' => $batch->id]);
        
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
    }

    /** Test 8: Admin can view teacher statistics */
    public function test_admin_dashboard_shows_teacher_statistics()
    {
        User::factory()->count(5)->create(['role' => 'teacher']);
        Teacher::factory()->count(5)->create();
        
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
    }

    /** Test 9: Admin can access timetables */
    public function test_admin_can_view_timetables()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.timetables.index'));
        $response->assertStatus(200);
    }

    /** Test 10: Admin can filter courses by status */
    public function test_admin_can_filter_courses_by_status()
    {
        $teacher = Teacher::factory()->create();
        Course::factory()->create(['teacher_id' => $teacher->id, 'status' => 'active']);
        Course::factory()->create(['teacher_id' => $teacher->id, 'status' => 'inactive']);

        $response = $this->actingAs($this->admin)->get(route('admin.courses.index', ['status_filter' => 'active']));
        $response->assertStatus(200);
    }
}


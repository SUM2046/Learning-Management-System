<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_accessible(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Sign in');
    }

    public function test_register_page_is_accessible(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('Create your account');
    }

    public function test_user_can_register_as_student(): void
    {
        $response = $this->post('/register', [
            'name'                  => 'Test Student',
            'email'                 => 'student@test.com',
            'password'              => 'Password1!',
            'password_confirmation' => 'Password1!',
            'role'                  => 'student',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', ['email' => 'student@test.com', 'role' => 'student']);
    }

    public function test_user_can_register_as_instructor(): void
    {
        $response = $this->post('/register', [
            'name'                  => 'Test Instructor',
            'email'                 => 'instructor@test.com',
            'password'              => 'Password1!',
            'password_confirmation' => 'Password1!',
            'role'                  => 'instructor',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', ['email' => 'instructor@test.com', 'role' => 'instructor']);
    }

    public function test_registration_requires_valid_data(): void
    {
        $response = $this->post('/register', []);
        $response->assertSessionHasErrors(['name', 'email', 'password', 'role']);
    }

    public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'email'    => 'user@test.com',
            'password' => bcrypt('password'),
            'role'     => 'student',
        ]);

        $response = $this->post('/login', [
            'email'    => 'user@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_wrong_credentials(): void
    {
        User::factory()->create(['email' => 'user@test.com', 'password' => bcrypt('password')]);

        $response = $this->post('/login', [
            'email'    => 'user@test.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }
}

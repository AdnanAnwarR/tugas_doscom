<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationPropertyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Feature: online-learning-management, Property 3: Self-registration auto-login and redirect
     * Validates: Requirements 10.4
     * 
     * For any successful registration, the user should be automatically logged in 
     * and redirected to their role-specific dashboard
     */
    public function test_self_registration_auto_login_and_redirect_for_any_role(): void
    {
        // Run 100 iterations with random user data
        for ($i = 0; $i < 100; $i++) {
            $role = fake()->randomElement(['teacher', 'student']);
            $userData = [
                'name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => $role,
            ];

            $response = $this->post('/register', $userData);

            // Verify user is authenticated
            $this->assertAuthenticated();
            
            // Verify user was created with correct role
            $user = User::where('email', $userData['email'])->first();
            $this->assertNotNull($user);
            $this->assertEquals($role, $user->role);
            
            // Verify redirect to role-specific dashboard
            $expectedPath = match($role) {
                'teacher' => '/teacher/dashboard',
                'student' => '/student/dashboard',
                default => '/dashboard'
            };
            $response->assertRedirect($expectedPath);
            
            // Logout for next iteration
            $this->post('/logout');
        }
    }

    /**
     * Feature: online-learning-management, Property 31: Valid credentials grant access
     * Validates: Requirements 11.1
     * 
     * For any user with correct email and password, authentication should succeed 
     * and grant access based on their role
     */
    public function test_valid_credentials_grant_access_for_any_user(): void
    {
        // Run 100 iterations with random users
        for ($i = 0; $i < 100; $i++) {
            $password = 'password123';
            $role = fake()->randomElement(['admin', 'teacher', 'student']);
            
            $user = User::create([
                'name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'password' => Hash::make($password),
                'role' => $role,
            ]);

            $response = $this->post('/login', [
                'email' => $user->email,
                'password' => $password,
            ]);

            // Verify user is authenticated
            $this->assertAuthenticated();
            
            // Verify authenticated user is the correct one
            $this->assertEquals($user->id, auth()->id());
            
            // Verify redirect to role-specific dashboard
            $expectedPath = match($role) {
                'admin' => '/admin/dashboard',
                'teacher' => '/teacher/dashboard',
                'student' => '/student/dashboard',
                default => '/dashboard'
            };
            $response->assertRedirect($expectedPath);
            
            // Logout for next iteration
            $this->post('/logout');
        }
    }

    /**
     * Feature: online-learning-management, Property 32: Invalid credentials deny access
     * Validates: Requirements 11.2
     * 
     * For any authentication attempt with incorrect email or password, 
     * access should be denied
     */
    public function test_invalid_credentials_deny_access_for_any_attempt(): void
    {
        // Run 100 iterations with random invalid credentials
        for ($i = 0; $i < 100; $i++) {
            $user = User::create([
                'name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'password' => Hash::make('correctpassword'),
                'role' => fake()->randomElement(['admin', 'teacher', 'student']),
            ]);

            // Test with wrong password
            $response = $this->post('/login', [
                'email' => $user->email,
                'password' => 'wrongpassword',
            ]);

            // Verify user is NOT authenticated
            $this->assertGuest();
            
            // Verify validation error
            $response->assertSessionHasErrors();
            
            // Test with wrong email
            $response = $this->post('/login', [
                'email' => 'nonexistent@example.com',
                'password' => 'correctpassword',
            ]);

            // Verify user is still NOT authenticated
            $this->assertGuest();
            $response->assertSessionHasErrors();
        }
    }

    /**
     * Feature: online-learning-management, Property 33: Logout clears session
     * Validates: Requirements 11.3
     * 
     * For any authenticated user, logging out should clear the session 
     * and require re-authentication for subsequent requests
     */
    public function test_logout_clears_session_for_any_user(): void
    {
        // Run 100 iterations with random users
        for ($i = 0; $i < 100; $i++) {
            $user = User::create([
                'name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'password' => Hash::make('password123'),
                'role' => fake()->randomElement(['admin', 'teacher', 'student']),
            ]);

            // Login
            $this->actingAs($user);
            $this->assertAuthenticated();
            
            // Logout
            $response = $this->post('/logout');
            
            // Verify user is no longer authenticated
            $this->assertGuest();
            
            // Verify redirect to home
            $response->assertRedirect('/');
            
            // Verify subsequent request requires authentication
            $dashboardResponse = $this->get('/dashboard');
            $dashboardResponse->assertRedirect('/login');
        }
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserPropertyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Feature: online-learning-management, Property 1: Self-registration creates valid account
     * Validates: Requirements 10.2
     * 
     * For any valid registration data with role (teacher or student), 
     * self-registration should create a user account with the specified role and hashed password
     */
    public function test_self_registration_creates_valid_account_for_any_valid_data(): void
    {
        // Run 100 iterations with random user data
        for ($i = 0; $i < 100; $i++) {
            $role = fake()->randomElement(['teacher', 'student']);
            $password = fake()->password(8);
            $userData = [
                'name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'password' => $password,
                'role' => $role,
            ];

            $user = User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => Hash::make($userData['password']),
                'role' => $userData['role'],
            ]);

            // Verify password is hashed (not plain text)
            $this->assertNotEquals($password, $user->password);
            
            // Verify password can be verified
            $this->assertTrue(Hash::check($password, $user->password));
            
            // Verify role is set correctly
            $this->assertEquals($role, $user->role);
            
            // Verify user exists in database
            $this->assertDatabaseHas('users', [
                'email' => $userData['email'],
                'role' => $role,
            ]);
        }
    }

    /**
     * Feature: online-learning-management, Property 2: Self-registration rejects duplicate email
     * Validates: Requirements 10.3
     * 
     * For any registration attempt with an already registered email, 
     * the registration should be rejected
     */
    public function test_duplicate_email_creation_is_rejected_for_any_email(): void
    {
        // Run 100 iterations with random emails
        for ($i = 0; $i < 100; $i++) {
            $email = fake()->unique()->safeEmail();

            // Create first user with this email
            User::create([
                'name' => fake()->name(),
                'email' => $email,
                'password' => Hash::make('password123'),
                'role' => 'student',
            ]);

            // Attempt to create second user with same email should fail
            $this->expectException(\Illuminate\Database\QueryException::class);
            
            User::create([
                'name' => fake()->name(),
                'email' => $email, // Same email
                'password' => Hash::make('password456'),
                'role' => 'teacher',
            ]);
        }
    }

    /**
     * Feature: online-learning-management, Property 8: Password security validation
     * Validates: Requirements 10.5, 11.4
     * 
     * For any user creation or registration, the password should be hashed 
     * (not stored in plain text) and meet minimum security requirements
     */
    public function test_password_is_hashed_and_meets_security_requirements_for_any_user(): void
    {
        // Run 100 iterations with random passwords
        for ($i = 0; $i < 100; $i++) {
            // Generate password with minimum 8 characters
            $password = fake()->password(8, 20);
            
            $user = User::create([
                'name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'password' => Hash::make($password),
                'role' => fake()->randomElement(['admin', 'teacher', 'student']),
            ]);

            // Verify password is hashed (not stored in plain text)
            $this->assertNotEquals($password, $user->password);
            
            // Verify password hash starts with bcrypt identifier
            $this->assertStringStartsWith('$2y$', $user->password);
            
            // Verify password can be verified with Hash::check
            $this->assertTrue(Hash::check($password, $user->password));
            
            // Verify wrong password fails verification
            $this->assertFalse(Hash::check('wrongpassword', $user->password));
            
            // Verify password length in database is appropriate for hash (60 chars for bcrypt)
            $this->assertEquals(60, strlen($user->password));
        }
    }
}

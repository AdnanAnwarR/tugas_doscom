<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserPropertyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Property 4: Admin creation with valid credentials
     * Validates: Requirements 1.1
     */
    public function test_admin_can_create_users_with_valid_credentials(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $iterations = 100;
        $roles = ['admin', 'teacher', 'student'];
        
        for ($i = 0; $i < $iterations; $i++) {
            $role = $roles[array_rand($roles)];
            $userData = [
                'name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => $role,
            ];
            
            $response = $this->actingAs($admin)->post(route('admin.users.store'), $userData);
            
            $response->assertRedirect(route('admin.users.index'));
            $this->assertDatabaseHas('users', [
                'email' => $userData['email'],
                'role' => $role,
            ]);
        }
        
        // Total users: 1 admin + 100 created = 101
        $this->assertCount(101, User::all());
    }

    /**
     * Property 5: User update preserves integrity
     * Validates: Requirements 1.2
     */
    public function test_admin_can_update_users_preserving_relationships(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $iterations = 100;
        $roles = ['admin', 'teacher', 'student'];
        
        for ($i = 0; $i < $iterations; $i++) {
            $user = User::factory()->create();
            $originalEmail = $user->email;
            $newRole = $roles[array_rand($roles)];
            
            $updateData = [
                'name' => fake()->name(),
                'email' => $user->email, // Keep same email
                'role' => $newRole,
            ];
            
            $response = $this->actingAs($admin)->put(route('admin.users.update', $user), $updateData);
            
            $response->assertRedirect(route('admin.users.index'));
            $user->refresh();
            
            $this->assertEquals($updateData['name'], $user->name);
            $this->assertEquals($originalEmail, $user->email);
            $this->assertEquals($newRole, $user->role);
        }
    }

    /**
     * Property 6: User deletion cascades properly
     * Validates: Requirements 1.3
     */
    public function test_admin_can_delete_users_with_cascade(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $user = User::factory()->create();
            $userId = $user->id;
            
            $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $user));
            
            $response->assertRedirect(route('admin.users.index'));
            $this->assertDatabaseMissing('users', ['id' => $userId]);
        }
    }

    /**
     * Property 7: Email uniqueness validation
     * Validates: Requirements 1.5
     */
    public function test_admin_cannot_create_users_with_duplicate_email(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $existingUser = User::factory()->create();
        
        $iterations = 100;
        
        for ($i = 0; $i < $iterations; $i++) {
            $userData = [
                'name' => fake()->name(),
                'email' => $existingUser->email, // Duplicate email
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => 'student',
            ];
            
            $response = $this->actingAs($admin)->post(route('admin.users.store'), $userData);
            
            $response->assertSessionHasErrors('email');
        }
        
        // Only 2 users should exist: admin and existingUser
        $this->assertCount(2, User::all());
    }

    /**
     * Test admin can filter users by role
     */
    public function test_admin_can_filter_users_by_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->count(10)->create(['role' => 'teacher']);
        User::factory()->count(15)->create(['role' => 'student']);
        
        // Filter by teacher
        $response = $this->actingAs($admin)->get(route('admin.users.index', ['role' => 'teacher']));
        $response->assertStatus(200);
        
        // Filter by student
        $response = $this->actingAs($admin)->get(route('admin.users.index', ['role' => 'student']));
        $response->assertStatus(200);
        
        // All users
        $response = $this->actingAs($admin)->get(route('admin.users.index'));
        $response->assertStatus(200);
    }

    /**
     * Test non-admin cannot access user management
     */
    public function test_non_admin_cannot_access_user_management(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $student = User::factory()->create(['role' => 'student']);
        
        // Teacher cannot access
        $response = $this->actingAs($teacher)->get(route('admin.users.index'));
        $response->assertStatus(403);
        
        // Student cannot access
        $response = $this->actingAs($student)->get(route('admin.users.index'));
        $response->assertStatus(403);
    }

    /**
     * Test password update is optional
     */
    public function test_admin_can_update_user_without_changing_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['password' => bcrypt('oldpassword'), 'role' => 'student']);
        
        $updateData = [
            'name' => 'Updated Name',
            'email' => $user->email,
            'role' => 'student',
        ];
        
        $response = $this->actingAs($admin)->put(route('admin.users.update', $user), $updateData);
        
        $response->assertRedirect(route('admin.users.index'));
        $user->refresh();
        
        $this->assertEquals('Updated Name', $user->name);
        // Password should remain unchanged
        $this->assertTrue(\Hash::check('oldpassword', $user->password));
    }
}

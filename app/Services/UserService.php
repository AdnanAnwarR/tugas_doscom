<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function createUser(array $data): User
    {
        $data['password'] = Hash::make($data['password']);
        
        return User::create($data);
    }

    public function updateUser(User $user, array $data): User
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        
        $user->update($data);
        
        return $user->fresh();
    }

    public function deleteUser(User $user): bool
    {
        // Cascade deletion handled by database foreign key constraints
        return $user->delete();
    }

    public function getUsersByRole(?string $role = null)
    {
        $query = User::query();
        
        if ($role) {
            $query->where('role', $role);
        }
        
        return $query->orderBy('created_at', 'desc')->paginate(15);
    }
}

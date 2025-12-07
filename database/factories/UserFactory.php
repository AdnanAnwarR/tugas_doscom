<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Nama-nama Indonesia
        $firstNames = ['Budi', 'Siti', 'Ahmad', 'Dewi', 'Andi', 'Rina', 'Joko', 'Sri', 'Agus', 'Fitri', 'Hendra', 'Maya', 'Rudi', 'Ani', 'Bambang'];
        $lastNames = ['Santoso', 'Wijaya', 'Pratama', 'Kusuma', 'Setiawan', 'Putri', 'Hidayat', 'Lestari', 'Nugroho', 'Sari', 'Permana', 'Wati', 'Gunawan', 'Rahayu', 'Saputra'];
        
        $firstName = fake()->randomElement($firstNames);
        $lastName = fake()->randomElement($lastNames);
        $fullName = $firstName . ' ' . $lastName;
        
        return [
            'name' => $fullName,
            'email' => strtolower(str_replace(' ', '.', $fullName)) . fake()->unique()->numberBetween(1, 999) . '@example.com',
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}

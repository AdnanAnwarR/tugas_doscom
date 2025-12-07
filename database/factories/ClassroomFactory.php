<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ClassroomFactory extends Factory
{
    public function definition(): array
    {
        // Nama kelas Indonesia
        $grades = ['X', 'XI', 'XII'];
        $majors = ['IPA', 'IPS', 'Bahasa'];
        $classes = ['A', 'B', 'C', 'D'];
        
        $subjects = [
            'Matematika',
            'Bahasa Indonesia',
            'Bahasa Inggris',
            'Fisika',
            'Kimia',
            'Biologi',
            'Sejarah',
            'Geografi',
            'Ekonomi',
            'Sosiologi',
            'Seni Budaya',
            'Pendidikan Jasmani'
        ];
        
        $grade = fake()->randomElement($grades);
        $major = fake()->randomElement($majors);
        $class = fake()->randomElement($classes);
        $subject = fake()->randomElement($subjects);
        
        return [
            'name' => $subject . ' - Kelas ' . $grade . ' ' . $major . ' ' . $class,
            'description' => 'Kelas ' . $subject . ' untuk siswa kelas ' . $grade . ' ' . $major . ' ' . $class,
            'teacher_id' => User::factory()->create(['role' => 'teacher']),
            'class_code' => strtoupper(Str::random(6)),
        ];
    }
}

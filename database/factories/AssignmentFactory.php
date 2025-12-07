<?php

namespace Database\Factories;

use App\Models\Classroom;
use Illuminate\Database\Eloquent\Factories\Factory;

class AssignmentFactory extends Factory
{
    public function definition(): array
    {
        // Judul tugas Indonesia
        $assignmentTypes = [
            'Tugas Membuat Esai tentang',
            'Tugas Analisis',
            'Tugas Praktikum',
            'Tugas Kelompok',
            'Tugas Individu',
            'Tugas Penelitian',
            'Tugas Presentasi',
            'Tugas Membuat Laporan'
        ];
        
        $topics = [
            'Kemerdekaan Indonesia',
            'Sistem Pemerintahan',
            'Perubahan Iklim',
            'Teknologi Modern',
            'Budaya Nusantara',
            'Ekonomi Kreatif',
            'Pendidikan Karakter',
            'Lingkungan Hidup',
            'Kesehatan Masyarakat',
            'Revolusi Industri 4.0'
        ];
        
        $type = fake()->randomElement($assignmentTypes);
        $topic = fake()->randomElement($topics);
        
        return [
            'classroom_id' => Classroom::factory(),
            'title' => $type . ' ' . $topic,
            'description' => 'Buatlah tugas dengan tema ' . $topic . '. Kerjakan dengan teliti dan kumpulkan sebelum deadline.',
            'deadline' => now()->addDays(rand(1, 30)),
            'attachment_path' => null,
        ];
    }
}

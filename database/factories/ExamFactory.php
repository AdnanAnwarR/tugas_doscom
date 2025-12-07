<?php

namespace Database\Factories;

use App\Models\Classroom;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExamFactory extends Factory
{
    public function definition(): array
    {
        // Judul ujian Indonesia
        $examTypes = [
            'Ulangan Harian',
            'Ujian Tengah Semester',
            'Ujian Akhir Semester',
            'Ujian Praktik',
            'Kuis',
            'Ujian Susulan'
        ];
        
        $chapters = [
            'Bab 1 - Pengenalan',
            'Bab 2 - Konsep Dasar',
            'Bab 3 - Penerapan',
            'Bab 4 - Analisis',
            'Bab 5 - Evaluasi',
            'Materi Semester Ganjil',
            'Materi Semester Genap'
        ];
        
        $type = fake()->randomElement($examTypes);
        $chapter = fake()->randomElement($chapters);
        
        return [
            'classroom_id' => Classroom::factory(),
            'title' => $type . ' - ' . $chapter,
            'description' => 'Ujian ini mencakup materi ' . $chapter . '. Kerjakan dengan jujur dan teliti.',
            'duration_minutes' => rand(30, 120),
            'deadline' => now()->addDays(rand(1, 30)),
            'questions' => [
                [
                    'question' => 'Apa yang dimaksud dengan pembelajaran berbasis proyek?',
                    'type' => 'multiple_choice',
                    'options' => [
                        'Pembelajaran yang berfokus pada teori',
                        'Pembelajaran yang berfokus pada praktik dan proyek nyata',
                        'Pembelajaran yang hanya menggunakan buku',
                        'Pembelajaran tanpa guru'
                    ],
                    'correct_answer' => 'Pembelajaran yang berfokus pada praktik dan proyek nyata',
                ],
                [
                    'question' => 'Siapa proklamator kemerdekaan Indonesia?',
                    'type' => 'multiple_choice',
                    'options' => [
                        'Soekarno dan Mohammad Hatta',
                        'Soeharto dan BJ Habibie',
                        'Jokowi dan Prabowo',
                        'Megawati dan SBY'
                    ],
                    'correct_answer' => 'Soekarno dan Mohammad Hatta',
                ],
            ],
        ];
    }
}

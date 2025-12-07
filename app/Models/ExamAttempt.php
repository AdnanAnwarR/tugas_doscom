<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'student_id',
        'started_at',
        'submitted_at',
        'answers',
        'score',
        'is_auto_submitted',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'answers' => 'array',
        'is_auto_submitted' => 'boolean',
    ];

    /**
     * Get the exam this attempt belongs to
     */
    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    /**
     * Get the student who made this attempt
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Check if exam attempt is expired
     */
    public function isExpired(): bool
    {
        $endTime = $this->started_at->addMinutes($this->exam->duration_minutes);
        return now()->isAfter($endTime);
    }
}

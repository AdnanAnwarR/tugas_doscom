<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'classroom_id',
        'title',
        'description',
        'duration_minutes',
        'deadline',
        'questions',
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'questions' => 'array',
    ];

    /**
     * Get the classroom this exam belongs to
     */
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    /**
     * Get attempts for this exam
     */
    public function attempts()
    {
        return $this->hasMany(ExamAttempt::class);
    }

    /**
     * Check if exam has any attempts
     */
    public function hasAttempts(): bool
    {
        return $this->attempts()->exists();
    }
}

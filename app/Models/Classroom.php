<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'teacher_id',
        'class_code',
    ];

    /**
     * Get the teacher that owns this classroom
     */
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Get students enrolled in this classroom
     */
    public function students()
    {
        return $this->belongsToMany(User::class, 'classroom_student', 'classroom_id', 'user_id')
                    ->withTimestamps();
    }

    /**
     * Get assignments for this classroom
     */
    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    /**
     * Get exams for this classroom
     */
    public function exams()
    {
        return $this->hasMany(Exam::class);
    }
}

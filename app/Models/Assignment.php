<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'classroom_id',
        'title',
        'description',
        'deadline',
        'attachment_path',
    ];

    protected $casts = [
        'deadline' => 'datetime',
    ];

    /**
     * Get the classroom this assignment belongs to
     */
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    /**
     * Get submissions for this assignment
     */
    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    /**
     * Check if assignment is overdue
     */
    public function isOverdue(): bool
    {
        return now()->isAfter($this->deadline);
    }
}

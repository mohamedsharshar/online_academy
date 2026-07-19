<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LearningSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'session_date', 'duration_seconds', 'current_streak'
    ];

    protected $casts = [
        'session_date' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
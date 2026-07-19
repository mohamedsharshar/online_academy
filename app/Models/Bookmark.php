<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bookmark extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'bookmarkable_id', 'bookmarkable_type', 'title', 'url_or_timestamp'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function bookmarkable()
    {
        return $this->morphTo();
    }
}
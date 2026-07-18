<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    /** @use HasFactory<\Database\Factories\FileFactory> */
    use HasFactory;

    protected $fillable = ['lesson_id', 'title', 'path', 'type', 'size'];
    public function lesson() { return $this->belongsTo(Lesson::class); }
    
}

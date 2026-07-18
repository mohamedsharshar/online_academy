<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    /** @use HasFactory<\Database\Factories\LessonFactory> */
    use HasFactory;

    protected $fillable = ['section_id', 'title', 'slug', 'lesson_type', 'duration', 'preview', 'sort_order'];
    public function section() { return $this->belongsTo(CourseSection::class, 'section_id'); }
    public function video() { return $this->hasOne(Video::class); }
    public function pdfs() { return $this->hasMany(Pdf::class); }
    public function files() { return $this->hasMany(File::class); }
    public function progress() { return $this->hasMany(LessonProgress::class); }
    
}

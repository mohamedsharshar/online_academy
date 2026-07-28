<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    /** @use HasFactory<\Database\Factories\QuestionFactory> */
    use HasFactory;

    protected $fillable = ['category_id', 'type', 'question', 'difficulty', 'explanation', 'status', 'points', 'sort_order'];
    public function quizzes() { return $this->belongsToMany(Quiz::class, 'quiz_question'); }
    public function options() { return $this->hasMany(QuestionOption::class); }
    
}

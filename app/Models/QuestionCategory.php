<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description', 'status'];

    public function questions()
    {
        return $this->hasMany(Question::class, 'category_id');
    }
}
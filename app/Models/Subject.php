<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    /** @use HasFactory<\Database\Factories\SubjectFactory> */
    use HasFactory;

    protected $fillable = ['grade_id', 'name', 'slug', 'icon', 'color', 'description', 'status'];
    public function grade() { return $this->belongsTo(Grade::class); }
    public function courses() { return $this->hasMany(Course::class); }
    
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    /** @use HasFactory<\Database\Factories\GradeFactory> */
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description', 'sort_order', 'status'];
    public function subjects() { return $this->hasMany(Subject::class); }
    public function courses() { return $this->hasMany(Course::class); }
    public function students() { return $this->hasMany(Student::class); }
    
}

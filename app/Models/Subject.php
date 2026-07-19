<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = ['grade_id', 'name', 'slug', 'description', 'icon', 'color', 'status'];

    public function grade() { return $this->belongsTo(Grade::class); }
    public function courses() { return $this->hasMany(Course::class); }

}
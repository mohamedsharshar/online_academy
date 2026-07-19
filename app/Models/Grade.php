<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description', 'sort_order', 'status', 'icon', 'color'];

    public function subjects() { return $this->hasMany(Subject::class); }
    public function courses() { return $this->hasMany(Course::class); }

}
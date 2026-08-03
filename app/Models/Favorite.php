<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    /** @use HasFactory<\Database\Factories\FavoriteFactory> */
    use HasFactory;

    protected $fillable = ['student_id', 'favorable_id', 'favorable_type'];
    public function student() { return $this->belongsTo(Student::class); }
    public function favorable() { return $this->morphTo(); }
    
}

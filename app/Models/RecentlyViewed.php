<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecentlyViewed extends Model
{
    use HasFactory;

    protected $table = 'recently_viewed';

    protected $fillable = [
        'student_id', 'viewable_id', 'viewable_type', 'last_viewed_at'
    ];

    protected $casts = [
        'last_viewed_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function viewable()
    {
        return $this->morphTo();
    }
}
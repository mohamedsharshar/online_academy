<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pdf extends Model
{
    /** @use HasFactory<\Database\Factories\PdfFactory> */
    use HasFactory;

    protected $fillable = ['lesson_id', 'title', 'file', 'pages', 'size'];
    public function lesson() { return $this->belongsTo(Lesson::class); }
    
}

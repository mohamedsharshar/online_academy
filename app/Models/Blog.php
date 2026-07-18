<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    /** @use HasFactory<\Database\Factories\BlogFactory> */
    use HasFactory;

    protected $fillable = ['title', 'slug', 'image', 'content', 'author_id', 'status', 'published_at'];
    protected $casts = ['published_at' => 'datetime'];
    public function author() { return $this->belongsTo(User::class, 'author_id'); }
    
}

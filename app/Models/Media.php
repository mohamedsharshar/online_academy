<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Media extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'model_id', 'model_type', 'collection_name', 'original_name',
        'generated_name', 'disk', 'path', 'size', 'mime_type',
        'metadata', 'visibility', 'uploaded_by'
    ];

    protected $casts = [
        'metadata' => 'array',
        'size' => 'integer',
    ];

    public function model()
    {
        return $this->morphTo();
    }
}

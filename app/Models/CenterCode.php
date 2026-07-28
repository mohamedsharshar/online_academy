<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CenterCode extends Model
{
    protected $fillable = ['code', 'amount', 'is_used', 'used_by', 'used_at'];

    protected $casts = [
        'is_used' => 'boolean',
        'used_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'used_by');
    }
}

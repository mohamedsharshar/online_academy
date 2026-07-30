<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LiveSessionReminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'live_session_id',
        'is_sent'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function liveSession()
    {
        return $this->belongsTo(LiveSession::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    /** @use HasFactory<\Database\Factories\PaymentFactory> */
    use HasFactory;

    protected $table = 'payment_transactions';

    protected $fillable = ['order_id', 'method', 'transaction_id', 'status', 'paid_at'];
    protected $casts = ['paid_at' => 'datetime'];
    public function order() { return $this->belongsTo(Order::class); }
    
}

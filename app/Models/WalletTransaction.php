<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model
{
    protected $fillable = [
        'wallet_id',
        'transaction_number',
        'type', // e.g., deposit, deduction, refund, course_purchase
        'source', // e.g., fawry, admin, system
        'amount',
        'balance_before',
        'balance_after',
        'reference_type', // e.g., App\Models\Course or null
        'reference_id',
        'meta', // JSON extra data (like fawry reference number)
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'meta' => 'array',
    ];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }
}

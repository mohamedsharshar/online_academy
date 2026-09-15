<?php

namespace App\Livewire\Student;

use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class WalletComponent extends Component
{
    use WithPagination;

    public function getWalletProperty()
    {
        return Wallet::firstOrCreate(
            ['user_id' => Auth::id()],
            [
                'balance' => 0.00,
                'currency' => 'EGP',
                'status' => 'active'
            ]
        );
    }
    public function render()
    {
        $transactions = $this->wallet->transactions()->latest()->paginate(10);

        return view('livewire.student.wallet-component', [
            'transactions' => $transactions,
            'wallet' => $this->wallet,
        ])->layout('layouts.student');
    }
}

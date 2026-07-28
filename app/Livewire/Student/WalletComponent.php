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

    public $amount = '';
    public $predefinedAmounts = [50, 100, 200, 500];

    protected $rules = [
        'amount' => 'required|numeric|min:10',
    ];

    public function setAmount($val)
    {
        $this->amount = $val;
    }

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

    public function prepareFawryPayment()
    {
        $this->validate();

        // In the future, this is where we will integrate with Fawry API.
        // For now, we will simulate a pending request or just show a message.
        
        $this->dispatch('swal', [
            'title' => 'قريباً!',
            'text' => "جاري تجهيز الربط مع فوري لشحن مبلغ {$this->amount} جنيه. هذه الخدمة ستكون متاحة قريباً جداً.",
            'icon' => 'info',
            'confirmButtonText' => 'حسناً',
        ]);
        
        $this->amount = '';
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

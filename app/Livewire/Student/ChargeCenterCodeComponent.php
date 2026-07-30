<?php

namespace App\Livewire\Student;

use Livewire\Component;
use App\Models\CenterCode;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class ChargeCenterCodeComponent extends Component
{
    public $code = '';

    public function charge()
    {
        $this->validate([
            'code' => 'required|string|size:11',
        ], [
            'code.required' => 'يرجى إدخال كود الشحن.',
            'code.size' => 'كود الشحن يجب أن يتكون من 11 رقم أو حرف.',
        ]);

        $centerCode = CenterCode::where('code', $this->code)->first();

        if (!$centerCode) {
            $this->addError('code', 'هذا الكود غير صحيح.');
            return;
        }

        if ($centerCode->is_used) {
            $this->addError('code', 'هذا الكود تم استخدامه مسبقاً.');
            return;
        }

        try {
            DB::beginTransaction();

            $user = auth()->user();
            $wallet = $user->wallet;

            if (!$wallet) {
                $wallet = $user->wallet()->create(['balance' => 0]);
            }

            $balanceBefore = $wallet->balance;

            // Update code
            $centerCode->update([
                'is_used' => true,
                'used_by' => $user->id,
                'used_at' => now(),
            ]);

            // Add to wallet
            $wallet->increment('balance', $centerCode->amount);
            $balanceAfter = $wallet->balance;

            // Log transaction
            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'transaction_number' => 'TRX-' . strtoupper(uniqid()),
                'type' => 'credit',
                'source' => 'center_code',
                'amount' => $centerCode->amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'meta' => ['description' => 'شحن رصيد من كود سنتر: ' . $centerCode->code],
            ]);

            DB::commit();

            $this->code = '';
            $this->dispatch('notify', ['message' => 'تم شحن الكود بنجاح وإضافة الرصيد لمحفظتك!', 'type' => 'success']);

        } catch (\Exception $e) {
            DB::rollBack();
            $this->addError('code', 'حدث خطأ: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.student.charge-center-code-component')->layout('layouts.student');
    }
}

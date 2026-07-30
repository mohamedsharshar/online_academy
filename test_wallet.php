<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    $user = App\Models\User::find(4); 
    auth()->login($user); 
    $centerCode = App\Models\CenterCode::where('code', '12345678901')->first(); 
    $wallet = $user->wallet ?: $user->wallet()->create(['balance' => 0]); 
    $balanceBefore = $wallet->balance; 
    $wallet->increment('balance', $centerCode->amount); 
    $balanceAfter = $wallet->balance; 
    
    App\Models\WalletTransaction::create([
        'wallet_id' => $wallet->id, 
        'transaction_number' => 'TRX-' . strtoupper(uniqid()), 
        'type' => 'credit', 
        'source' => 'center_code', 
        'amount' => $centerCode->amount, 
        'balance_before' => $balanceBefore, 
        'balance_after' => $balanceAfter, 
        'meta' => ['description' => 'شحن رصيد من كود سنتر: ' . $centerCode->code]
    ]);
    
    echo "SUCCESS\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

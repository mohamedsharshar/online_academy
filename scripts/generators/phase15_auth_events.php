<?php

$basePath = __DIR__ . '/../../';

// Generate Requests
$requests = [
    'CreateWithdrawalRequest', 'ApproveWithdrawalRequest', 'RejectWithdrawalRequest', 'UpdateWalletRequest'
];
foreach($requests as $request) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:request Financial/$request");
}

// Generate Policies
$policies = ['WalletPolicy' => 'Wallet', 'RevenuePolicy' => 'Revenue', 'WithdrawalPolicy' => 'WithdrawalRequest'];
foreach($policies as $policy => $model) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy Financial/$policy --model=$model");
}

// Generate Events
$events = [
    'WalletCredited', 'WalletDebited', 'RevenueGenerated', 'WithdrawalRequested',
    'WithdrawalApproved', 'WithdrawalRejected', 'WithdrawalCompleted'
];
foreach($events as $event) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:event Financial/$event");
}

// Generate Feature Tests
$tests = [
    'WalletTest', 'RevenueTest', 'WithdrawalTest', 'TransactionTest'
];
foreach($tests as $test) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test Financial/$test");
}

echo "Requests, Policies, Events, and Tests Generated Successfully.\n";

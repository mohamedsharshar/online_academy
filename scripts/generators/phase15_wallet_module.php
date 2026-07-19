<?php

$basePath = __DIR__ . '/../../';

function makeDir($path) {
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
    }
}

makeDir($basePath . 'app/Models');
makeDir($basePath . 'app/Repositories');
makeDir($basePath . 'app/Services');
makeDir($basePath . 'app/Livewire/Student/Wallet');
makeDir($basePath . 'app/Livewire/Teacher/Revenue');
makeDir($basePath . 'resources/views/livewire/student/wallet');
makeDir($basePath . 'resources/views/livewire/teacher/revenue');

// 1. Models
$models = ['Wallet', 'WalletTransaction', 'Revenue', 'WithdrawalRequest'];
foreach($models as $model) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:model $model");
}

// 2. Repositories
$repos = ['WalletRepository', 'RevenueRepository', 'WithdrawalRepository', 'TransactionRepository'];
foreach($repos as $repo) {
    $repoPath = $basePath . 'app/Repositories/' . $repo . '.php';
    $repoContent = <<<PHP
<?php

namespace App\Repositories;

class $repo
{
    // Scaffolding for $repo
}
PHP;
    file_put_contents($repoPath, $repoContent);
}

// 3. Services
$services = [
    'WalletService', 'RevenueService', 'WithdrawalService', 'FinancialReportService', 'TransactionService'
];
foreach($services as $service) {
    $servicePath = $basePath . 'app/Services/' . $service . '.php';
    $serviceContent = <<<PHP
<?php

namespace App\Services;

class $service
{
    // Scaffolding for $service
}
PHP;
    file_put_contents($servicePath, $serviceContent);
}

// 4. Livewire Components
$components = [
    'Student\\Wallet\\WalletOverview',
    'Student\\Wallet\\TransactionHistory',
    'Teacher\\Revenue\\RevenueDashboard',
    'Teacher\\Revenue\\WithdrawalForm',
    'Teacher\\Revenue\\WithdrawalHistory',
    'Admin\\Financial\\FinancialReports'
];
foreach($components as $component) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:livewire $component");
}

echo "Phase 15 Generation Completed.\n";

<?php

$basePath = __DIR__ . '/../../';

function makeDir($path) {
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
    }
}

makeDir($basePath . 'app/Http/Controllers/Admin');
makeDir($basePath . 'app/Services');
makeDir($basePath . 'app/Livewire/Admin');
makeDir($basePath . 'app/Livewire/Admin/Widgets');
makeDir($basePath . 'app/Livewire/Admin/Reports');
makeDir($basePath . 'app/Livewire/Admin/Users');
makeDir($basePath . 'app/Livewire/Admin/Education');
makeDir($basePath . 'app/Livewire/Admin/Commerce');
makeDir($basePath . 'app/Livewire/Admin/CMS');
makeDir($basePath . 'app/Livewire/Admin/Communication');
makeDir($basePath . 'app/Livewire/Admin/System');
makeDir($basePath . 'resources/views/livewire/admin');

// 1. Models
$models = ['SystemSetting', 'ActivityLog'];
foreach($models as $model) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:model $model");
}

// 2. Controllers
$controllers = ['DashboardController', 'SettingsController'];
foreach($controllers as $controller) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:controller Admin/$controller");
}

// 3. Services
$services = ['AdminDashboardService', 'AdminReportService', 'SystemSettingsService', 'SecurityAuditService'];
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
    // Dashboard & Reports
    'Admin\\Dashboard', // Important: Used in routes/admin.php
    'Admin\\Overview',
    'Admin\\Widgets\\GlobalStats',
    'Admin\\Reports\\RevenueReport',
    'Admin\\Reports\\SalesChart',
    // User Management
    'Admin\\Users\\UserList',
    'Admin\\Users\\RoleManager',
    'Admin\\Users\\BlockedUsers',
    // Education Management
    'Admin\\Education\\CourseList',
    'Admin\\Education\\CategoryManager',
    'Admin\\Education\\SubjectManager',
    'Admin\\Education\\AssessmentReview',
    // Commerce Management
    'Admin\\Commerce\\OrderList',
    'Admin\\Commerce\\TransactionLedger',
    'Admin\\Commerce\\WithdrawalApprovals',
    // CMS & Communication
    'Admin\\CMS\\PageManager',
    'Admin\\CMS\\BannerManager',
    'Admin\\Communication\\SystemAnnouncements',
    // System & Security
    'Admin\\System\\SettingsManager',
    'Admin\\System\\ActivityLogs',
    'Admin\\System\\BackupManager'
];
foreach($components as $component) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:livewire $component");
}

// 5. Feature Tests
$tests = ['AdminMiddlewareTest', 'AdminReportTest', 'SecurityAuditTest', 'SystemSettingsTest'];
foreach($tests as $test) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test Admin/$test");
}

echo "Phase 20 Generation Completed.\n";

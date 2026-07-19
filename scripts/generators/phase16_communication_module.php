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
makeDir($basePath . 'app/Livewire/Communication');
makeDir($basePath . 'resources/views/livewire/communication');

// 1. Models
$models = ['Announcement', 'Message', 'NotificationPreference'];
foreach($models as $model) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:model $model");
}

// 2. Repositories
$repos = ['NotificationRepository', 'AnnouncementRepository', 'MessageRepository'];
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
    'NotificationService', 'AnnouncementService', 'MessageService', 'EmailService', 'NotificationPreferenceService'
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
    'Communication\\NotificationBell',
    'Communication\\NotificationCenter',
    'Communication\\AnnouncementBanner',
    'Communication\\Inbox',
    'Communication\\MessageComposer',
    'Communication\\MessageDetails',
    'Communication\\NotificationSettings'
];
foreach($components as $component) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:livewire $component");
}

echo "Phase 16 Generation Completed.\n";

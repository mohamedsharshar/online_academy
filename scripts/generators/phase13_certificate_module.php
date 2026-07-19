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
makeDir($basePath . 'app/Livewire/Admin/Certificate');
makeDir($basePath . 'app/Livewire/Student/Certificate');
makeDir($basePath . 'app/Livewire/Public');
makeDir($basePath . 'resources/views/livewire/admin/certificate');
makeDir($basePath . 'resources/views/livewire/student/certificate');
makeDir($basePath . 'resources/views/livewire/public');

// 1. Models
$models = ['CertificateTemplate', 'Certificate'];
foreach($models as $model) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:model $model");
}

// 2. Repositories
$repos = ['CertificateRepository', 'CertificateTemplateRepository'];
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
$services = ['CertificateService', 'CertificateTemplateService', 'CertificateGeneratorService', 'CertificateVerificationService', 'PdfCertificateService', 'QrCodeService'];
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
    'Admin\\Certificate\\CertificateManager',
    'Admin\\Certificate\\TemplateManager',
    'Student\\Certificate\\CertificateViewer',
    'Public\\VerificationForm'
];
foreach($components as $component) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:livewire $component");
}

echo "Phase 13 Generation Completed.\n";

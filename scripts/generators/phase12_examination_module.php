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
makeDir($basePath . 'app/Livewire/Teacher/Exam');
makeDir($basePath . 'app/Livewire/Student/Exam');
makeDir($basePath . 'resources/views/livewire/teacher/exam');
makeDir($basePath . 'resources/views/livewire/student/exam');

// 1. Models
$models = ['Exam', 'ExamAttempt', 'ExamAttemptAnswer', 'ExamSuspiciousActivity'];
foreach($models as $model) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:model $model");
}

// 2. Repositories
$repos = ['ExamRepository', 'ExamAttemptRepository', 'ExamResultRepository'];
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
$services = ['ExamService', 'QuestionPoolService', 'ExamAttemptService', 'ExamMonitoringService', 'ExamResultService'];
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
    'Teacher\\Exam\\ExamBuilder',
    'Teacher\\Exam\\ExamMonitoringPanel',
    'Teacher\\Exam\\ExamResults',
    'Student\\Exam\\ExamPlayer',
    'Student\\Exam\\ExamTimer'
];
foreach($components as $component) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:livewire $component");
}

echo "Phase 12 Generation Completed.\n";

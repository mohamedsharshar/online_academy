<?php

$basePath = __DIR__ . '/../../';

// Use artisan to make models with migrations
$commands = [
    'php artisan make:model Grade -m',
    'php artisan make:model Subject -m',
    'php artisan make:model Category -m',
    'php artisan make:model Course -m',
    'php artisan make:model CourseSection -m',
];

foreach ($commands as $command) {
    echo "Running: $command\n";
    echo shell_exec('cd ' . escapeshellarg($basePath) . ' && ' . $command);
}

// Generate Repositories, Services, and Interfaces structure
$dirs = [
    $basePath . 'app/Repositories/Interfaces',
    $basePath . 'app/Services',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

echo "Base files generated.\n";

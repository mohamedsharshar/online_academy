<?php

$basePath = __DIR__ . '/../../';

function makeDir($path) {
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
    }
}

makeDir($basePath . 'tests/Feature/Livewire');

// Generate Feature Tests
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test LessonManagerTest");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test SectionManagerTest");

echo "Feature Tests Generated Successfully.\n";

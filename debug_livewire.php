<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

// Check Livewire version from composer
$lockFile = json_decode(file_get_contents('composer.lock'), true);
foreach ($lockFile['packages'] as $pkg) {
    if ($pkg['name'] === 'livewire/livewire') {
        echo "Livewire version: " . $pkg['version'] . PHP_EOL;
        break;
    }
}

// Check APP_URL config
echo "APP_URL: " . config('app.url') . PHP_EOL;
echo "Asset URL: " . config('app.asset_url', 'NULL') . PHP_EOL;

// Try to get Livewire scripts
try {
    $scripts = \Livewire\Livewire::scripts();
    echo "Livewire::scripts(): " . $scripts . PHP_EOL;
} catch (\Throwable $e) {
    echo "Livewire::scripts() error: " . $e->getMessage() . PHP_EOL;
}

// Check the Livewire update route URL
try {
    echo "Update URL: " . route('default-livewire.update') . PHP_EOL;
} catch (\Throwable $e) {
    echo "Update route error: " . $e->getMessage() . PHP_EOL;
}

// Check if @livewireScripts directive exists and what it outputs
echo "\n--- Checking Blade directive output ---\n";
$blade = app('blade.compiler');
$directives = $blade->getCustomDirectives();
echo "Has @livewireStyles: " . (isset($directives['livewireStyles']) ? 'YES' : 'NO') . PHP_EOL;
echo "Has @livewireScripts: " . (isset($directives['livewireScripts']) ? 'YES' : 'NO') . PHP_EOL;

<?php

$basePath = __DIR__ . '/../../';

function applySahabaSpecificColors($dir) {
    if (!is_dir($dir)) return;
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($files as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $content = file_get_contents($file->getRealPath());
            
            // Large Texts
            $content = preg_replace('/class="([^"]*)text-slate-900([^"]*)"/', 'class="$1text-sahaba-dark$2"', $content);
            $content = preg_replace('/class="([^"]*)text-slate-800([^"]*)"/', 'class="$1text-sahaba-dark$2"', $content);
            
            // Primary Buttons (Sky-600) -> Sahaba Light background with Dark Text
            $content = preg_replace('/class="([^"]*)bg-sky-600 text-white([^"]*)"/', 'class="$1bg-sahaba-light text-sahaba-dark font-bold hover:bg-sahaba-dark hover:text-white transition-colors duration-300$2"', $content);
            
            // Navbar Text
            $content = preg_replace('/text-slate-700 hover:text-sky-600/', 'text-sahaba-dark hover:text-sky-500 font-semibold', $content);

            file_put_contents($file->getRealPath(), $content);
        }
    }
}

applySahabaSpecificColors($basePath . 'resources/views/landing');
applySahabaSpecificColors($basePath . 'resources/views/components/marketing');
applySahabaSpecificColors($basePath . 'resources/views/layouts/marketing.blade.php');

echo "Specific Sahaba colors applied.\n";

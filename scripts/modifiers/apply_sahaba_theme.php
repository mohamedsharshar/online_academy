<?php

$basePath = __DIR__ . '/../../';

function processFiles($dir) {
    if (!is_dir($dir)) return;
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($files as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $content = file_get_contents($file->getRealPath());
            
            // Remove 'dark:bg-xxx', 'dark:text-xxx', etc.
            $content = preg_replace('/\s*dark:[a-zA-Z0-9\-\/]+/i', '', $content);
            
            // Replace colors to match 'Sahaba' theme (Sky/Cyan)
            $content = str_replace('indigo-', 'sky-', $content);
            $content = str_replace('purple-', 'cyan-', $content);
            
            file_put_contents($file->getRealPath(), $content);
        }
    }
}

processFiles($basePath . 'resources/views');

echo "Theme applied: Sky/Cyan Lite Mode.\n";

<?php

$basePath = __DIR__ . '/../../';

function restoreDarkModeAndFixBlues($dir) {
    if (!is_dir($dir)) return;
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($files as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $content = file_get_contents($file->getRealPath());
            
            // Restore Dark Mode
            $content = preg_replace('/\bbg-white\b(?! dark:)/', 'bg-white dark:bg-[#080C14]', $content);
            $content = preg_replace('/\bbg-slate-50\b(?! dark:)/', 'bg-slate-50 dark:bg-[#0A101A]', $content);
            $content = preg_replace('/\bbg-slate-100\b(?! dark:)/', 'bg-slate-100 dark:bg-[#0D1522]', $content);
            
            $content = preg_replace('/\btext-slate-900\b(?! dark:)/', 'text-slate-900 dark:text-white', $content);
            $content = preg_replace('/\btext-slate-800\b(?! dark:)/', 'text-slate-800 dark:text-slate-200', $content);
            $content = preg_replace('/\btext-slate-600\b(?! dark:)/', 'text-slate-600 dark:text-slate-400', $content);
            $content = preg_replace('/\btext-slate-500\b(?! dark:)/', 'text-slate-500 dark:text-slate-400', $content);
            
            $content = preg_replace('/\bborder-slate-200\b(?! dark:)/', 'border-slate-200 dark:border-slate-800', $content);
            $content = preg_replace('/\bborder-slate-100\b(?! dark:)/', 'border-slate-100 dark:border-slate-800', $content);

            // Fix leftover blues and indigos
            $content = str_replace('blue-', 'sky-', $content);
            $content = str_replace('indigo-', 'sky-', $content);
            
            file_put_contents($file->getRealPath(), $content);
        }
    }
}

restoreDarkModeAndFixBlues($basePath . 'resources/views');

// Fix app.css dark mode background
$appCssPath = $basePath . 'resources/css/app.css';
if(file_exists($appCssPath)) {
    $css = file_get_contents($appCssPath);
    $css = preg_replace('/--bg-base:\s*#[0-9a-fA-F]+;/', '--bg-base: #080C14;', $css);
    $css = preg_replace('/--bg-surface:\s*#[0-9a-fA-F]+;/', '--bg-surface: #0A101A;', $css);
    file_put_contents($appCssPath, $css);
}

echo "Dark mode restored and blues fixed.\n";

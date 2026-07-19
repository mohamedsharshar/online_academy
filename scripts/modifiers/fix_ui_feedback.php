<?php

$basePath = __DIR__ . '/../../';

// 1. Update Layout for Dark Mode Toggle
$layoutPath = $basePath . 'resources/views/layouts/marketing.blade.php';
$layoutContent = file_get_contents($layoutPath);
$layoutContent = str_replace(
    '<html lang="{{ str_replace(\'_\', \'-\', app()->getLocale()) }}" class="scroll-smooth" dir="{{ app()->getLocale() == \'ar\' ? \'rtl\' : \'ltr\' }}">',
    '<html lang="{{ str_replace(\'_\', \'-\', app()->getLocale()) }}" class="scroll-smooth" dir="{{ app()->getLocale() == \'ar\' ? \'rtl\' : \'ltr\' }}" x-data="{ darkMode: localStorage.getItem(\'darkMode\') === \'true\' }" x-init="$watch(\'darkMode\', val => localStorage.setItem(\'darkMode\', val))" :class="{ \'dark\': darkMode }">',
    $layoutContent
);
file_put_contents($layoutPath, $layoutContent);

// 2. Update Navbar Toggle Button
$navbarPath = $basePath . 'resources/views/components/marketing/navbar.blade.php';
$navbarContent = file_get_contents($navbarPath);
$navbarContent = preg_replace(
    '/<button class="text-slate-500 [^>]* aria-label="Theme">\s*<i data-lucide="moon" class="w-5 h-5"><\/i>\s*<\/button>/',
    '<button @click="darkMode = !darkMode" class="text-slate-500 dark:text-slate-400 hover:text-sky-600 dark:hover:text-sky-400 transition-colors" aria-label="Theme">
                        <i data-lucide="moon" class="w-5 h-5" x-show="!darkMode"></i>
                        <i data-lucide="sun" class="w-5 h-5" x-show="darkMode" style="display: none;"></i>
                    </button>',
    $navbarContent
);
file_put_contents($navbarPath, $navbarContent);

// 3. Fix Images
function replacePlaceholders($dir) {
    if (!is_dir($dir)) return;
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($files as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $content = file_get_contents($file->getRealPath());
            
            // Replace /images/placeholder... with placehold.co
            $content = preg_replace('/"\/images\/placeholder-[^"]*"/', '"https://placehold.co/800x600/2A6074/FFFFFF?text=Masarat"', $content);
            $content = preg_replace('/"\/images\/hero-[^"]*"/', '"https://placehold.co/800x600/B8E1E9/2A6074?text=Hero"', $content);
            $content = preg_replace('/"\/images\/avatar[^"]*"/', '"https://ui-avatars.com/api/?name=User&background=B8E1E9&color=2A6074"', $content);
            
            // Fix text contrast
            $content = str_replace('text-sahaba-dark"', 'text-sahaba-dark dark:text-white"', $content);
            $content = str_replace('text-sahaba-dark ', 'text-sahaba-dark dark:text-white ', $content);

            file_put_contents($file->getRealPath(), $content);
        }
    }
}
replacePlaceholders($basePath . 'resources/views/landing');
replacePlaceholders($basePath . 'resources/views/components/marketing');

// 4. Update Button Component
$buttonPath = $basePath . 'resources/views/components/ui/button.blade.php';
if(file_exists($buttonPath)) {
    $btnContent = file_get_contents($buttonPath);
    // Replace indigo with sahaba
    $btnContent = preg_replace("/'primary' => '[^']*'/", "'primary' => 'bg-sahaba-light text-sahaba-dark hover:bg-sahaba-dark hover:text-white dark:bg-sahaba-dark dark:text-white dark:hover:bg-sahaba-light dark:hover:text-sahaba-dark shadow-sm'", $btnContent);
    file_put_contents($buttonPath, $btnContent);
}

echo "UI Feedback fixes applied.\n";

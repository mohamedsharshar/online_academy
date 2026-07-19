<?php

$basePath = __DIR__ . '/../../';

// 1. Fix app.css to enable class-based dark mode in Tailwind v4
$appCssPath = $basePath . 'resources/css/app.css';
if(file_exists($appCssPath)) {
    $css = file_get_contents($appCssPath);
    if(strpos($css, '@variant dark') === false) {
        $css = str_replace('@import "tailwindcss";', "@import \"tailwindcss\";\n\n@variant dark (&:where(.dark, .dark *));", $css);
        file_put_contents($appCssPath, $css);
    }
}

// 2. Fix Modal containing block issue (move to layouts/marketing.blade.php)
$layoutPath = $basePath . 'resources/views/layouts/marketing.blade.php';
$layoutContent = file_get_contents($layoutPath);

// Update body x-data to include loginModalOpen
$layoutContent = preg_replace(
    '/x-data="\{ darkMode: [^}]* \}"/',
    'x-data="{ darkMode: localStorage.getItem(\'darkMode\') === \'true\', loginModalOpen: false }"',
    $layoutContent
);

// Add modal before @livewireScripts if it doesn't exist
if(strpos($layoutContent, '<!-- Global Login Modal -->') === false) {
    $modalContent = <<<HTML

    <!-- Global Login Modal -->
    <div x-show="loginModalOpen" class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto overflow-x-hidden bg-black/50 backdrop-blur-sm" x-transition.opacity.duration.300ms style="display: none;">
        <div class="relative w-full max-w-md p-4" @click.away="loginModalOpen = false" x-transition.scale.80.duration.300ms>
            <div class="relative bg-white dark:bg-[#080C14] rounded-2xl shadow-2xl overflow-hidden border border-slate-200 dark:border-slate-800">
                <div class="absolute top-4 right-4 z-10 rtl:right-auto rtl:left-4">
                    <button @click="loginModalOpen = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-white transition-colors">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <div class="p-6">
                    <livewire:auth.login />
                </div>
            </div>
        </div>
    </div>

HTML;
    $layoutContent = str_replace('@livewireScripts', $modalContent . '    @livewireScripts', $layoutContent);
    file_put_contents($layoutPath, $layoutContent);
}

// 3. Remove modal from navbar.blade.php
$navbarPath = $basePath . 'resources/views/components/marketing/navbar.blade.php';
$navbarContent = file_get_contents($navbarPath);
$navbarContent = preg_replace(
    '/<div x-data="\{ loginModalOpen: false \}">\s*<button @click="loginModalOpen = true"[^>]*>تسجيل الدخول<\/button>.*?<\/div>\s*<\/div>/s',
    '<button @click="loginModalOpen = true" class="text-slate-600 dark:text-slate-400 hover:text-sky-600 dark:hover:text-sky-400 font-medium transition-colors ml-4">تسجيل الدخول</button>',
    $navbarContent
);
file_put_contents($navbarPath, $navbarContent);

// 4. Clean up duplicate dark:text-white
$navbarContent = str_replace('dark:text-white dark:text-white', 'dark:text-white', $navbarContent);
file_put_contents($navbarPath, $navbarContent);

echo "Modal fix and Tailwind 4 dark mode fix applied.\n";

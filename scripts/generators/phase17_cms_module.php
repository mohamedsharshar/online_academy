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
makeDir($basePath . 'app/Livewire/CMS');
makeDir($basePath . 'resources/views/livewire/cms');

// 1. Models
$models = [
    'Page', 'BlogCategory', 'BlogTag', 'BlogPost', 'FaqCategory', 'Faq', 
    'Banner', 'Testimonial', 'Partner', 'Menu', 'MenuItem'
];
foreach($models as $model) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:model $model");
}

// 2. Repositories
$repos = [
    'PageRepository', 'BlogRepository', 'FaqRepository', 
    'BannerRepository', 'TestimonialRepository', 'PartnerRepository', 'MenuRepository'
];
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
$services = [
    'PageService', 'BlogService', 'FaqService', 'BannerService', 'MediaLibraryService'
];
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
    'CMS\\BlogGrid',
    'CMS\\BlogPostDetail',
    'CMS\\BlogSidebar',
    'CMS\\DynamicPageViewer',
    'CMS\\FaqAccordion',
    'CMS\\HeroSlider',
    'CMS\\TestimonialCarousel',
    'CMS\\PartnerLogos'
];
foreach($components as $component) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:livewire $component");
}

echo "Phase 17 Generation Completed.\n";

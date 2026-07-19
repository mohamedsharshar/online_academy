<?php

$basePath = __DIR__ . '/../../';

// Generate Requests
$requests = [
    'StorePageRequest', 'StoreBlogPostRequest', 'StoreFaqRequest', 'StoreBannerRequest'
];
foreach($requests as $request) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:request CMS/$request");
}

// Generate Policies
$policies = [
    'PagePolicy' => 'Page', 'BlogPostPolicy' => 'BlogPost', 
    'FaqPolicy' => 'Faq', 'BannerPolicy' => 'Banner'
];
foreach($policies as $policy => $model) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy CMS/$policy --model=$model");
}

// Generate Feature Tests
$tests = [
    'PageTest', 'BlogTest', 'FaqTest', 'BannerTest', 'SeoTest'
];
foreach($tests as $test) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test CMS/$test");
}

echo "Requests, Policies, and Tests Generated Successfully.\n";

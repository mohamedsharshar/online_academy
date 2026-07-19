<?php

$basePath = __DIR__ . '/../../';
$landingPath = $basePath . 'resources/views/landing';

if (!is_dir($landingPath)) mkdir($landingPath, 0755, true);

// Create empty partials directory
$partialsPath = $landingPath . '/partials';
if (!is_dir($partialsPath)) mkdir($partialsPath, 0755, true);

// Helper function to generate generic page shell
function createPage($title, $content) {
    return <<<BLADE
<x-marketing-layout>
    <x-slot:seo>
        <x-seo title="$title | EduPlatform" description="Learn more about $title at EduPlatform." />
    </x-slot:seo>

    <div class="pt-32 pb-20 bg-slate-50 dark:bg-slate-900 min-h-[60vh] flex flex-col items-center justify-center">
        <div class="max-w-7xl mx-auto px-4 text-center" data-aos="fade-up">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white mb-6">$title</h1>
            <p class="text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">$content</p>
        </div>
    </div>
</x-marketing-layout>
BLADE;
}

$pages = [
    'about' => ['About Us', 'Discover our mission, vision, and the team behind EduPlatform.'],
    'teachers' => ['Our Teachers', 'Learn from the best educators in the world.'],
    'courses' => ['Course Catalog', 'Explore hundreds of premium courses across various domains.'],
    'pricing' => ['Pricing & Plans', 'Choose the perfect plan for your learning journey.'],
    'faq' => ['Frequently Asked Questions', 'Find answers to common questions about our platform.'],
    'blog' => ['EduPlatform Blog', 'Read the latest news, tips, and insights.'],
    'contact' => ['Contact Us', 'Get in touch with our support team.'],
];

foreach ($pages as $file => $data) {
    file_put_contents("$landingPath/$file.blade.php", createPage($data[0], $data[1]));
}

// Special case for Legal
file_put_contents("$landingPath/legal.blade.php", <<<'BLADE'
<x-marketing-layout>
    <x-slot:seo>
        <x-seo title="{{ ucfirst($page) }} | EduPlatform" />
    </x-slot:seo>

    <div class="pt-32 pb-20 max-w-4xl mx-auto px-4">
        <div class="prose dark:prose-invert max-w-none" data-aos="fade-up">
            <h1>{{ $page == 'terms' ? 'Terms of Service' : 'Privacy Policy' }}</h1>
            <p>Last updated: {{ date('F j, Y') }}</p>
            <p>This is a placeholder for the {{ $page }} document. Real content will be provided by the legal team.</p>
            <h2>1. Introduction</h2>
            <p>Welcome to EduPlatform. By accessing our website, you agree to these terms.</p>
            <h2>2. User Content</h2>
            <p>You retain all rights to the content you post, but grant us a license to use it.</p>
        </div>
    </div>
</x-marketing-layout>
BLADE);

// Special case for Home page which will assemble the partials
file_put_contents("$landingPath/home.blade.php", <<<'BLADE'
<x-marketing-layout>
    @include('landing.partials.hero')
    @include('landing.partials.stats')
    @include('landing.partials.partners')
    @include('landing.partials.features')
    @include('landing.partials.popular-courses')
    @include('landing.partials.featured-teachers')
    @include('landing.partials.learning-journey')
    @include('landing.partials.testimonials')
    @include('landing.partials.cta')
</x-marketing-layout>
BLADE);

// Create the partials for home page with initial placeholders
$partials = ['hero', 'stats', 'partners', 'features', 'popular-courses', 'featured-teachers', 'learning-journey', 'testimonials', 'cta'];
foreach ($partials as $partial) {
    file_put_contents("$partialsPath/$partial.blade.php", "<!-- $partial section -->\n<section class=\"py-20\"><div class=\"max-w-7xl mx-auto px-4 text-center\"><h2 class=\"text-3xl font-bold\">$partial Section</h2></div></section>");
}

echo "Marketing pages and partials generated.\n";

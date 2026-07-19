<?php

$basePath = __DIR__ . '/../../';

function makeDir($path) {
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
    }
}

makeDir($basePath . 'app/Http/Controllers/Student');
makeDir($basePath . 'app/Services');
makeDir($basePath . 'app/Livewire/Student');
makeDir($basePath . 'app/Livewire/Student/Widgets');
makeDir($basePath . 'resources/views/livewire/student');

// 1. Controllers
$controllers = ['DashboardController', 'ProfileController'];
foreach($controllers as $controller) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:controller Student/$controller");
}

// 2. Services
$services = ['StudentDashboardService', 'StreakTrackingService', 'StudentProfileService'];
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

// 3. Livewire Components
$components = [
    // Overview
    'Student\\DashboardOverview',
    'Student\\Widgets\\WelcomeCard',
    'Student\\Widgets\\LearningStats',
    'Student\\Widgets\\StreakTracker',
    // Learning
    'Student\\MyCourses',
    'Student\\ContinueLearningCard',
    'Student\\StudyHistory',
    // Assessments & Achievements
    'Student\\UpcomingAssessments',
    'Student\\MyCertificates',
    // Commerce & Settings
    'Student\\PurchaseHistory',
    'Student\\MyBookmarks',
    'Student\\MyNotes',
    'Student\\MyWishlist',
    'Student\\ProfileSettings',
    'Student\\NotificationPreferences'
];
foreach($components as $component) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:livewire $component");
}

// 4. Feature Tests
$tests = ['StudentDashboardTest', 'StreakTrackingTest', 'StudentProfileTest'];
foreach($tests as $test) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test Student/$test");
}

echo "Phase 18 Generation Completed.\n";

<?php

$basePath = __DIR__ . '/../../';

// Generate Requests
$requests = [
    'StoreLessonRequest', 'UpdateLessonRequest', 
    'StoreSectionRequest', 'UpdateSectionRequest'
];
foreach($requests as $request) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:request $request");
}

// Generate Policies
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy LessonPolicy --model=Lesson");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy SectionPolicy --model=CourseSection");

// Generate Events
$events = [
    'LessonCreated', 'LessonUpdated', 
    'LessonPublished', 'LessonArchived', 'LessonDeleted'
];
foreach($events as $event) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:event $event");
}

echo "Requests, Policies, and Events Generated Successfully.\n";

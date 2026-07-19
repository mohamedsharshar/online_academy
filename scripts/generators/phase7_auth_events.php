<?php

$basePath = __DIR__ . '/../../';

// Generate Requests
$requests = [
    'StoreVideoRequest', 'UpdateVideoRequest', 'UploadSubtitleRequest'
];
foreach($requests as $request) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:request $request");
}

// Generate Policies
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy VideoPolicy --model=Video");

// Generate Events
$events = [
    'VideoUploaded', 'VideoUpdated', 'VideoDeleted',
    'VideoStarted', 'VideoPaused', 'VideoCompleted', 'WatchProgressUpdated'
];
foreach($events as $event) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:event $event");
}

// Generate Feature Tests
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test VideoUploadTest");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test VideoPlaybackTest");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test ProgressTrackingTest");

echo "Requests, Policies, Events, and Tests Generated Successfully.\n";

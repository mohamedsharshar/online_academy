<?php

$basePath = __DIR__ . '/../../';

// Generate Requests
$requests = [
    'StoreExamRequest', 'UpdateExamRequest', 'StartExamRequest', 'SubmitExamRequest'
];
foreach($requests as $request) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:request $request");
}

// Generate Policies
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy ExamPolicy --model=Exam");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy ExamAttemptPolicy --model=ExamAttempt");

// Generate Events
$events = [
    'ExamCreated', 'ExamPublished', 'ExamStarted', 'ExamSubmitted', 'ExamReviewed', 'ExamResultGenerated'
];
foreach($events as $event) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:event $event");
}

// Generate Feature Tests
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test ExamCreationTest");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test ExamAntiCheatTest");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test ExamAttemptTest");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test ExamGradingTest");

echo "Requests, Policies, Events, and Tests Generated Successfully.\n";

<?php

$basePath = __DIR__ . '/../../';

// Generate Requests
$requests = [
    'StoreAssignmentRequest', 'UpdateAssignmentRequest', 'SubmitAssignmentRequest', 'GradeAssignmentRequest'
];
foreach($requests as $request) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:request $request");
}

// Generate Policies
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy AssignmentPolicy --model=Assignment");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy SubmissionPolicy --model=AssignmentSubmission");

// Generate Events
$events = [
    'AssignmentCreated', 'AssignmentPublished', 'AssignmentSubmitted', 'AssignmentGraded', 'AssignmentReturned', 'AssignmentResubmitted'
];
foreach($events as $event) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:event $event");
}

// Generate Feature Tests
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test AssignmentCreationTest");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test SubmissionTest");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test LateSubmissionTest");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test AssignmentGradingTest");

echo "Requests, Policies, Events, and Tests Generated Successfully.\n";

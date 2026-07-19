<?php

$basePath = __DIR__ . '/../../';

// Generate Requests
$requests = [
    'StoreQuizRequest', 'UpdateQuizRequest', 'StoreQuestionRequest', 'UpdateQuestionRequest', 'SubmitQuizRequest'
];
foreach($requests as $request) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:request $request");
}

// Generate Policies
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy QuizPolicy --model=Quiz");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy QuestionPolicy --model=Question");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy AttemptPolicy --model=QuizAttempt");

// Generate Events
$events = [
    'QuizCreated', 'QuizPublished', 'QuizStarted', 'QuizSubmitted', 'QuizCompleted', 'ResultGenerated'
];
foreach($events as $event) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:event $event");
}

// Generate Feature Tests
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test QuizCreationTest");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test QuestionBankTest");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test QuizAttemptTest");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test AutoGradingTest");

echo "Requests, Policies, Events, and Tests Generated Successfully.\n";

<?php

$basePath = __DIR__ . '/../../';

// Generate Requests
$requests = [
    'StoreBookmarkRequest', 'StoreNoteRequest', 'UpdateNoteRequest', 'UpdateProgressRequest'
];
foreach($requests as $request) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:request $request");
}

// Generate Policies
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy LearningProgressPolicy --model=Enrollment");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy BookmarkPolicy --model=Bookmark");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy NotesPolicy --model=Note");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy FavoritePolicy --model=Favorite");

// Generate Events
$events = [
    'LessonStarted', 'LessonCompleted', 'CourseCompleted',
    'BookmarkCreated', 'BookmarkRemoved', 'NoteCreated', 'NoteUpdated',
    'FavoriteAdded', 'FavoriteRemoved', 'ProgressUpdated'
];
foreach($events as $event) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:event $event");
}

// Generate Feature Tests
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test ProgressTrackingTest");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test BookmarkTest");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test NotesTest");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test LearningHistoryTest");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test StatisticsTest");

echo "Requests, Policies, Events, and Tests Generated Successfully.\n";

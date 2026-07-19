<?php

$basePath = __DIR__ . '/../../';

// Generate Requests
$requests = [
    'StoreAttachmentRequest', 'UpdateAttachmentRequest', 'UploadPdfRequest'
];
foreach($requests as $request) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:request $request");
}

// Generate Policies
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy AttachmentPolicy --model=Attachment");

// Generate Events
$events = [
    'AttachmentUploaded', 'AttachmentUpdated', 'AttachmentDeleted',
    'PdfViewed', 'FileDownloaded'
];
foreach($events as $event) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:event $event");
}

// Generate Feature Tests
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test AttachmentUploadTest");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test FileDownloadTest");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test AttachmentPermissionTest");

echo "Requests, Policies, Events, and Tests Generated Successfully.\n";

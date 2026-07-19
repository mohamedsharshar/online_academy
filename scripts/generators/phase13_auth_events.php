<?php

$basePath = __DIR__ . '/../../';

// Generate Requests
$requests = [
    'StoreCertificateRequest', 'UpdateCertificateRequest', 'VerifyCertificateRequest'
];
foreach($requests as $request) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:request $request");
}

// Generate Policies
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy CertificatePolicy --model=Certificate");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy CertificateTemplatePolicy --model=CertificateTemplate");

// Generate Events
$events = [
    'CertificateGenerated', 'CertificateDownloaded', 'CertificateVerified', 'CertificateShared'
];
foreach($events as $event) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:event $event");
}

// Generate Feature Tests
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test CertificateGenerationTest");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test CertificateVerificationTest");
shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test CertificateDownloadTest");

echo "Requests, Policies, Events, and Tests Generated Successfully.\n";

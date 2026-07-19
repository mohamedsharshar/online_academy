<?php

$basePath = __DIR__ . '/../../';

// Generate Requests
$requests = [
    'StoreAnnouncementRequest', 'SendMessageRequest', 'UpdateNotificationSettingsRequest'
];
foreach($requests as $request) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:request Communication/$request");
}

// Generate Policies
$policies = ['NotificationPolicy' => 'User', 'AnnouncementPolicy' => 'Announcement', 'MessagePolicy' => 'Message'];
foreach($policies as $policy => $model) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:policy Communication/$policy --model=$model");
}

// Generate Events
$events = [
    'NotificationCreated', 'NotificationRead', 'AnnouncementPublished', 'MessageSent', 'EmailSent'
];
foreach($events as $event) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:event Communication/$event");
}

// Generate Notifications
$notifications = [
    'CoursePurchasedNotification', 'SystemAnnouncementNotification', 'NewMessageNotification'
];
foreach($notifications as $notif) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:notification Communication/$notif");
}

// Generate Feature Tests
$tests = [
    'NotificationTest', 'AnnouncementTest', 'MessagingTest', 'NotificationPreferenceTest'
];
foreach($tests as $test) {
    shell_exec("cd " . escapeshellarg($basePath) . " && php artisan make:test Communication/$test");
}

echo "Requests, Policies, Events, Notifications, and Tests Generated Successfully.\n";

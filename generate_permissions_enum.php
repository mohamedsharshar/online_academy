<?php

$groups = [
    'DASHBOARD', 'USERS', 'ROLES', 'PERMISSIONS', 'TEACHERS', 'STUDENTS',
    'GRADES', 'SUBJECTS', 'CATEGORIES', 'COURSES', 'LESSONS', 'VIDEOS',
    'PDFS', 'ASSIGNMENTS', 'QUIZZES', 'CERTIFICATES', 'ORDERS', 'PAYMENTS',
    'COUPONS', 'WALLET', 'REVIEWS', 'MESSAGES', 'NOTIFICATIONS', 'REPORTS',
    'ANALYTICS', 'BLOGS', 'FAQS', 'BANNERS', 'CMS', 'SETTINGS', 'PROFILE'
];

$actions = ['VIEW', 'CREATE', 'UPDATE', 'DELETE'];
$extraActions = ['PUBLISH', 'APPROVE', 'REJECT', 'ARCHIVE', 'RESTORE', 'FORCEDELETE', 'EXPORT', 'IMPORT', 'ASSIGN', 'VERIFY', 'MANAGE'];

$content = "<?php\n\nnamespace App\Enums;\n\nenum Permissions: string\n{\n";

foreach ($groups as $group) {
    $content .= "    // $group\n";
    foreach ($actions as $action) {
        $name = "{$group}_{$action}";
        $value = strtolower("{$group}.{$action}");
        $content .= "    case $name = '$value';\n";
    }
    
    // Add extra actions to specific groups where it makes sense, or to all?
    // "Also generate: publish, approve, reject, archive, restore, forceDelete, export, import, assign, verify, manage"
    // I will add them to all to ensure a complete, scalable matrix as requested.
    foreach ($extraActions as $action) {
        $name = "{$group}_{$action}";
        $value = strtolower("{$group}.{$action}");
        $content .= "    case $name = '$value';\n";
    }
    $content .= "\n";
}

$content .= "}\n";

file_put_contents(__DIR__ . '/app/Enums/Permissions.php', $content);
echo "Permissions Enum Generated Successfully.\n";


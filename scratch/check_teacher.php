<?php
$u = App\Models\User::where('email', 'teacher@teacher.com')->first();
if ($u) {
    echo "Name: " . $u->name . "\n";
    echo "Email: " . $u->email . "\n";
    echo "Roles: " . $u->getRoleNames()->implode(',') . "\n";
    echo "Teacher Profile: " . ($u->teacher ? 'YES (id: '.$u->teacher->id.')' : 'NO') . "\n";
    echo "Verified: " . ($u->email_verified_at ? 'YES' : 'NO') . "\n";
} else {
    echo "NOT FOUND\n";
}

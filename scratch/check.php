<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
$c = App\Models\Certificate::find(1);
if ($c) {
    dump('Certificate student_id: ' . $c->student_id);
    dump('Student user_id: ' . ($c->student ? $c->student->user_id : 'NO STUDENT FOUND'));
    dump('Auth logic: ' . ($c->student_id));
    dump('Table certificates: ');
    dump($c->toArray());
} else {
    dump('Certificate not found');
}

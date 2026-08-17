<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

foreach(['assignments','live_sessions','quizzes'] as $t) {
    try {
        $fk = DB::select('SHOW CREATE TABLE ' . $t);
        echo $fk[0]->{'Create Table'} . "\n\n";
    } catch(Exception $e) {
        echo $e->getMessage() . "\n";
    }
}

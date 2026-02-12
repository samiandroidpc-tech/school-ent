<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
echo 'Students Count: ' . \App\Models\Student::count() . PHP_EOL;
echo 'Users Count: ' . \App\Models\User::count() . PHP_EOL;
echo 'Accepted Submissions: ' . \App\Models\Submission::where('status', 'accepted')->count() . PHP_EOL;

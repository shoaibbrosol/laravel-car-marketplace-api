<?php

require 'bootstrap/app.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Testing LoginStarted Event ===\n";
event(new \App\Events\Marketing\LoginStarted);
echo "✓ LoginStarted event dispatched\n\n";

echo "=== Testing LoginCompleted Event ===\n";
$user = \App\Models\User::first();
if ($user) {
    event(new \App\Events\Marketing\LoginCompleted($user));
    echo "✓ LoginCompleted event dispatched with user: " . $user->email . "\n";
} else {
    echo "✗ No users found in database\n";
}

echo "\nAll tests completed!\n";

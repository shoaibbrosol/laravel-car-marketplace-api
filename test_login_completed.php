echo '=== Testing LoginCompleted Event ===';
$user = App\Models\User::first();
if ($user) {
    event(new App\Events\Marketing\LoginCompleted($user));
    echo 'LoginCompleted dispatched with user: ' . $user->email . PHP_EOL;
} else {
    echo 'No users found in database' . PHP_EOL;
}

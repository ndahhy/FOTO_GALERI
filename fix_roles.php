<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Update all users without role to 'user'
$updated = DB::table('users')
    ->whereNull('role')
    ->orWhere('role', '')
    ->update(['role' => 'user']);

echo "Updated {$updated} users to role 'user'\n";

// Show all users and their roles
$users = DB::table('users')->select('UserID', 'Username', 'role')->get();
echo "\nCurrent users:\n";
foreach ($users as $user) {
    echo "UserID: {$user->UserID}, Username: {$user->Username}, Role: {$user->role}\n";
}

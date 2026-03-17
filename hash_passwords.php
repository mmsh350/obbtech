<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * This script hashes any passwords in the users table that are currently in plain text.
 * It detects plain text by checking if the password does NOT start with the Bcrypt prefix ($2y$).
 */

// Load Laravel
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Starting memory-efficient password hashing process...\n";

$count = 0;
$skipped = 0;

// Use chunking to prevent memory exhaustion
User::chunk(100, function ($users) use (&$count, &$skipped) {
    foreach ($users as $user) {
        // Bcrypt hashes always start with $2y$
        if (!str_starts_with($user->password, '$2y$')) {
            echo "Hashing password for user: {$user->id} | {$user->email}\n";
            $user->password = Hash::make($user->password);
            $user->save();
            $count++;
        } else {
            $skipped++;
        }
    }
    echo "Currently processed: " . ($count + $skipped) . " users...\n";
});

echo "\n------------------------------------------------\n";
echo "SUCCESS: Hashed $count plain-text passwords.\n";
echo "INFO: Skipped $skipped already-hashed passwords.\n";
echo "------------------------------------------------\n";

<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * This script verifies if the balances in the new 'wallets' table match
 * the original records in the 'old_balance' table.
 */

// Load Laravel
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Starting balance verification audit...\n";

$discrepancies = [];
$missing_old = 0;
$missing_wallet = 0;
$matching = 0;
$total_processed = 0;

// Process in chunks to handle memory efficiency
User::with('wallet')->chunk(200, function ($users) use (&$discrepancies, &$missing_old, &$missing_wallet, &$matching, &$total_processed) {
    foreach ($users as $user) {
        $total_processed++;

        // Fetch old balance record by email
        $old_balance = DB::table('old_balance')->where('user', $user->email)->first();

        if (!$old_balance) {
            $missing_old++;
            continue;
        }

        $wallet = $user->wallet;
        if (!$wallet) {
            $missing_wallet++;
            continue;
        }

        // Compare amounts (using float comparison with small epsilon for decimal precision)
        $old_amt = (float)$old_balance->amount;
        $new_amt = (float)$wallet->balance;
        $old_bon = (float)$old_balance->bonus;
        $new_bon = (float)$wallet->bonus;

        $balance_matches = abs($old_amt - $new_amt) < 0.001;
        $bonus_matches = abs($old_bon - $new_bon) < 0.001;

        if (!$balance_matches || !$bonus_matches) {
            $discrepancies[] = [
                'email' => $user->email,
                'old_bal' => $old_amt,
                'new_bal' => $new_amt,
                'old_bonus' => $old_bon,
                'new_bonus' => $new_bon
            ];
        } else {
            $matching++;
        }
    }
    echo "Processed $total_processed users so far...\n";
});

echo "\n================ AUDIT REPORT ================\n";
echo "Total Users Checked: $total_processed\n";
echo "Matching Balances:  $matching\n";
echo "Discrepancies:      " . count($discrepancies) . "\n";
echo "Missing in Old DB:  $missing_old (User exists in System but not in old_balance table)\n";
echo "Missing Wallet:     $missing_wallet (User exists but has no wallet record)\n";
echo "==============================================\n";

if (count($discrepancies) > 0) {
    echo "\nDETAIL OF DISCREPANCIES:\n";
    echo str_pad("EMAIL", 35) . " | " . str_pad("OLD BAL", 12) . " | " . str_pad("NEW BAL", 12) . " | " . str_pad("DIFF", 10) . "\n";
    echo str_repeat("-", 85) . "\n";

    foreach ($discrepancies as $d) {
        $diff = abs($d['old_bal'] - $d['new_bal']) + abs($d['old_bonus'] - $d['new_bonus']);
        echo str_pad($d['email'], 35) . " | " .
             str_pad(number_format($d['old_bal'], 2), 12) . " | " .
             str_pad(number_format($d['new_bal'], 2), 12) . " | " .
             str_pad(number_format($diff, 2), 10) . "\n";
    }
} else {
    echo "\n✅ ALL CHECKED BALANCES ARE ACCURATE!\n";
}
echo "==============================================\n";

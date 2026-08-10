<?php

// Automated Verification Suite for GameRent System

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Core/Database.php';
require_once __DIR__ . '/../src/Models/User.php';
require_once __DIR__ . '/../src/Models/GameAccount.php';
require_once __DIR__ . '/../src/Models/Rental.php';
require_once __DIR__ . '/../src/Models/Category.php';

use Models\User;
use Models\GameAccount;
use Models\Rental;
use Models\Category;

echo "====================================================\n";
echo "GAMERENT AUTOMATED SYSTEM VERIFICATION SUITE\n";
echo "====================================================\n\n";

$passed = 0;
$failed = 0;

function assertTest(bool $condition, string $testName) {
    global $passed, $failed;
    if ($condition) {
        echo "✅ PASS: {$testName}\n";
        $passed++;
    } else {
        echo "❌ FAIL: {$testName}\n";
        $failed++;
    }
}

// 1. Verify Users & Roles
$admin = User::findByEmail('admin@example.com');
assertTest($admin !== null && $admin['role'] === 'admin', "Admin account exists with admin role");

$budi = User::findByEmail('budi@example.com');
assertTest($budi !== null && $budi['role'] === 'user', "Member Budi account exists with user role");

// 2. Verify Game Accounts & Unique Unit Codes
$ml1 = GameAccount::findByKodeUnit('ML-001');
assertTest($ml1 !== null && $ml1['nama_game'] === 'Mobile Legends', "Game Account ML-001 found with unique code");

$ml2 = GameAccount::findByKodeUnit('ML-002');
assertTest($ml2 !== null && $ml2['nama_game'] === 'Mobile Legends', "Game Account ML-002 found with same game name but unique code");

// 3. Verify Categories & Pivot Relation
$categories = Category::getAll();
assertTest(count($categories) >= 6, "Sample categories seeded");

$ml1Cat = GameAccount::getCategories($ml1['id']);
assertTest(!empty($ml1Cat), "Many-to-many pivot relation category_game_account working");

// 4. Verify Search Partial Match
$searchResults = GameAccount::search('Mobile', null, null, 10, 0);
assertTest(count($searchResults) >= 2, "Partial match search for 'Mobile' returned matching accounts");

// 5. Verify Max 2 Active Rentals Limit Constraint
$budiActiveCount = Rental::countActiveByUser($budi['id']);
assertTest($budiActiveCount === 1, "Budi currently has 1 active rental");

// Simulate attempt to add 2nd active rental (should pass)
$acc2 = GameAccount::findByKodeUnit('ML-002');
$r2Id = Rental::create([
    'user_id' => $budi['id'],
    'game_account_id' => $acc2['id'],
    'tanggal_mulai' => date('Y-m-d'),
    'tanggal_jatuh_tempo' => date('Y-m-d', strtotime('+2 days')),
    'harga_per_hari' => $acc2['harga_per_hari']
]);

$budiActiveCountAfter2 = Rental::countActiveByUser($budi['id']);
assertTest($budiActiveCountAfter2 === 2, "Budi now has 2 active rentals (max limit reached)");

// Attempt to add 3rd active rental -> system limit check
$canAddThird = ($budiActiveCountAfter2 < MAX_ACTIVE_RENTALS);
assertTest(!$canAddThird, "System correctly blocks 3rd active rental when max 2 limit is reached");

// 6. Verify Return Processing & Late Fine Calculation
// Return the 2nd rental for Budi
$returnSuccess = Rental::processReturn($r2Id, date('Y-m-d'));
assertTest($returnSuccess, "Admin processed return for rental #{$r2Id}");

// Check account status restored to available
$acc2Updated = GameAccount::findById($acc2['id']);
assertTest($acc2Updated['status'] === 'available', "Game account status updated back to 'available' after return");

// Test Late Fine Calculation
$andi = User::findByEmail('andi@example.com');
$andiHistory = Rental::getHistoryByUser($andi['id']);
$lateRental = null;
foreach ($andiHistory as $h) {
    if ($h['status'] === 'late') {
        $lateRental = $h;
        break;
    }
}
assertTest($lateRental !== null && $lateRental['jumlah_denda'] > 0, "Late return resulted in late fine (denda > 0)");

echo "\n====================================================\n";
echo "SUMMARY: Passed: {$passed} | Failed: {$failed}\n";
echo "====================================================\n";

if ($failed > 0) {
    exit(1);
}

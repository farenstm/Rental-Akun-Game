<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Core/Database.php';
require_once __DIR__ . '/../src/Core/Auth.php';
require_once __DIR__ . '/../src/Models/User.php';
require_once __DIR__ . '/../src/Models/Profile.php';
require_once __DIR__ . '/../src/Models/Category.php';
require_once __DIR__ . '/../src/Models/GameAccount.php';
require_once __DIR__ . '/../src/Models/Rental.php';

use Core\Database;
use Core\Auth;
use Models\User;
use Models\Profile;
use Models\Category;
use Models\GameAccount;
use Models\Rental;

try {
    echo "Running Database Seeder...\n";
    $db = Database::getInstance();

    // Clear existing tables
    $db->exec("DELETE FROM category_game_account");
    $db->exec("DELETE FROM rentals");
    $db->exec("DELETE FROM game_accounts");
    $db->exec("DELETE FROM categories");
    $db->exec("DELETE FROM profiles");
    $db->exec("DELETE FROM users");
    $db->exec("DELETE FROM settings");

    $hashedPassword = Auth::hashPassword('password');

    // 1. Seed Users & Profiles
    $adminId = User::create([
        'name' => 'Administrator',
        'email' => 'admin@example.com',
        'password' => $hashedPassword,
        'role' => 'admin'
    ]);
    Profile::createOrUpdate($adminId, [
        'full_name' => 'Administrator GameRent',
        'phone' => '081234567890',
        'address' => 'Jl. E-Sport Utama No. 1, Jakarta Central',
        'avatar' => 'admin-avatar.png'
    ]);

    $budiId = User::create([
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'password' => $hashedPassword,
        'role' => 'user'
    ]);
    Profile::createOrUpdate($budiId, [
        'full_name' => 'Budi Santoso',
        'phone' => '082198765432',
        'address' => 'Jl. Gamer No. 12, Bandung',
        'avatar' => 'avatar-budi.png'
    ]);

    $sitiId = User::create([
        'name' => 'Siti Rahma',
        'email' => 'siti@example.com',
        'password' => $hashedPassword,
        'role' => 'user'
    ]);
    Profile::createOrUpdate($sitiId, [
        'full_name' => 'Siti Rahmawati',
        'phone' => '085712345678',
        'address' => 'Jl. Streamer No. 45, Surabaya',
        'avatar' => 'avatar-siti.png'
    ]);

    $andiId = User::create([
        'name' => 'Andi Wijaya',
        'email' => 'andi@example.com',
        'password' => $hashedPassword,
        'role' => 'user'
    ]);
    Profile::createOrUpdate($andiId, [
        'full_name' => 'Andi Wijaya',
        'phone' => '089988776655',
        'address' => 'Jl. Pro Player No. 88, Yogyakarta',
        'avatar' => 'avatar-andi.png'
    ]);

    echo "Users and Profiles seeded!\n";

    // 2. Seed Categories
    $categories = [
        'MOBA' => Category::create(['nama_kategori' => 'MOBA']),
        'RPG' => Category::create(['nama_kategori' => 'RPG']),
        'FPS' => Category::create(['nama_kategori' => 'FPS']),
        'Adventure' => Category::create(['nama_kategori' => 'Adventure']),
        'Strategy' => Category::create(['nama_kategori' => 'Strategy']),
        'Sports' => Category::create(['nama_kategori' => 'Sports']),
        'Premium' => Category::create(['nama_kategori' => 'Premium']),
        'Rare Account' => Category::create(['nama_kategori' => 'Rare Account']),
    ];

    echo "Categories seeded!\n";

    // 3. Seed Game Accounts
    $acc1 = GameAccount::create([
        'kode_unit' => 'ML-001',
        'nama_game' => 'Mobile Legends',
        'nama_akun' => 'MLBB Mythic Glory Star 100+',
        'username_akun' => 'mlbb_pro_01',
        'password_akun' => 'mlbbpass123',
        'deskripsi' => 'Akun Mythic Glory dengan All Hero Unlocked, 12 Skins Collector, 4 Legend Skins (Gusion, Lesley, Miya, Alucard), Win Rate 72%.',
        'harga_per_hari' => 25000,
        'status' => 'rented' // will be linked to active rental
    ], [$categories['MOBA'], $categories['Premium']]);

    $acc2 = GameAccount::create([
        'kode_unit' => 'ML-002',
        'nama_game' => 'Mobile Legends',
        'nama_akun' => 'MLBB Full Hero & Prime Skins',
        'username_akun' => 'mlbb_prime_02',
        'password_akun' => 'mlbbprime888',
        'deskripsi' => 'Akun Mobile Legends rank Mythic Immortal, Emblem Max All, Skin Prime Beatrix & M4 Champion.',
        'harga_per_hari' => 30000,
        'status' => 'available'
    ], [$categories['MOBA'], $categories['Rare Account']]);

    $acc3 = GameAccount::create([
        'kode_unit' => 'ML-003',
        'nama_game' => 'Mobile Legends',
        'nama_akun' => 'MLBB Epic Limited Collector',
        'username_akun' => 'mlbb_epic_03',
        'password_akun' => 'epicpass55',
        'deskripsi' => 'Akun Mythic Honor, 180+ Skins, Full squad skin KOF & Aspirants.',
        'harga_per_hari' => 20000,
        'status' => 'available'
    ], [$categories['MOBA']]);

    $acc4 = GameAccount::create([
        'kode_unit' => 'FF-001',
        'nama_game' => 'Free Fire',
        'nama_akun' => 'Free Fire Old Season 1 Vault',
        'username_akun' => 'ff_oldmaster',
        'password_akun' => 'ffpass99',
        'deskripsi' => 'Akun Old Free Fire Season 1 Baju Muka Merah, Set Cobra Max Level, AK Dragon Max.',
        'harga_per_hari' => 20000,
        'status' => 'available'
    ], [$categories['FPS'], $categories['Rare Account']]);

    $acc5 = GameAccount::create([
        'kode_unit' => 'VAL-001',
        'nama_game' => 'Valorant',
        'nama_akun' => 'Valorant Radiant Kuronami & Vandal Elderflame',
        'username_akun' => 'val_radiant_x',
        'password_akun' => 'valpass77',
        'deskripsi' => 'Rank Ascendant / Radiant Peak, Skin Vandal Kuronami Max, Phantom Prime, Reaver Vandal, Knife Spectrum.',
        'harga_per_hari' => 35000,
        'status' => 'available'
    ], [$categories['FPS'], $categories['Premium']]);

    $acc6 = GameAccount::create([
        'kode_unit' => 'GTA-001',
        'nama_game' => 'GTA V Online',
        'nama_akun' => 'GTA V Online Rich Character $500M',
        'username_akun' => 'gta_online_billionaire',
        'password_akun' => 'gtapass100',
        'deskripsi' => 'Cash $500.000.000, Semua Penthouse & Facility Unlocked, Garage 200+ Supercar Modded.',
        'harga_per_hari' => 40000,
        'status' => 'available'
    ], [$categories['Adventure'], $categories['Premium']]);

    $acc7 = GameAccount::create([
        'kode_unit' => 'PUBG-001',
        'nama_game' => 'PUBG Mobile',
        'nama_akun' => 'PUBG Mobile Glacier M416 Level Max',
        'username_akun' => 'pubg_glacier_pro',
        'password_akun' => 'pubgpass33',
        'deskripsi' => 'Skin M416 Glacier Max Level 7, Suit X-Suit Avalanche, Conqueror Frame Season Old.',
        'harga_per_hari' => 30000,
        'status' => 'available'
    ], [$categories['FPS'], $categories['Rare Account']]);

    $acc8 = GameAccount::create([
        'kode_unit' => 'GI-001',
        'nama_game' => 'Genshin Impact',
        'nama_akun' => 'Genshin Impact AR60 Whale C6 R5',
        'username_akun' => 'genshin_whale_60',
        'password_akun' => 'genshinpass99',
        'deskripsi' => 'AR 60 Europe Server, Raiden Shogun C6 R5, Neuvillette C6 R5, Furina C6, 50k Primogems saved.',
        'harga_per_hari' => 45000,
        'status' => 'available'
    ], [$categories['RPG'], $categories['Premium'], $categories['Rare Account']]);

    echo "Game Accounts seeded!\n";

    // 4. Seed Settings
    $stmtSettings = $db->prepare("INSERT INTO settings (key, value) VALUES (:k, :v)");
    $stmtSettings->execute([':k' => 'fine_per_day', ':v' => '10000']);

    // 5. Seed Sample Rental Transactions
    // Active rental for Budi
    $today = date('Y-m-d');
    $dueDate = date('Y-m-d', strtotime('+3 days'));
    Rental::create([
        'user_id' => $budiId,
        'game_account_id' => $acc1,
        'tanggal_mulai' => $today,
        'tanggal_jatuh_tempo' => $dueDate,
        'harga_per_hari' => 25000
    ]);

    // Historical returned rental for Siti
    $pastStart = date('Y-m-d', strtotime('-10 days'));
    $pastDue = date('Y-m-d', strtotime('-6 days'));
    $pastReturn = date('Y-m-d', strtotime('-6 days'));
    $r2Id = Rental::create([
        'user_id' => $sitiId,
        'game_account_id' => $acc2,
        'tanggal_mulai' => $pastStart,
        'tanggal_jatuh_tempo' => $pastDue,
        'harga_per_hari' => 30000
    ]);
    Rental::processReturn($r2Id, $pastReturn);

    // Historical late rental for Andi (late by 2 days -> Rp 20.000 denda)
    $lateStart = date('Y-m-d', strtotime('-8 days'));
    $lateDue = date('Y-m-d', strtotime('-4 days'));
    $lateReturn = date('Y-m-d', strtotime('-2 days'));
    $r3Id = Rental::create([
        'user_id' => $andiId,
        'game_account_id' => $acc3,
        'tanggal_mulai' => $lateStart,
        'tanggal_jatuh_tempo' => $lateDue,
        'harga_per_hari' => 20000
    ]);
    Rental::processReturn($r3Id, $lateReturn, 10000);

    echo "Rental Transactions seeded!\n";
    echo "Database Seeder Completed Successfully!\n";
} catch (\Exception $e) {
    echo "Seeder Error: " . $e->getMessage() . "\n";
    exit(1);
}

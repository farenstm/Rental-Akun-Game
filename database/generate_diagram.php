<?php

// Script to generate database-schema.png using GD library

$width = 960;
$height = 720;

$image = imagecreatetruecolor($width, $height);

// Colors
$bgColor = imagecolorallocate($image, 11, 14, 20); // Dark BG
$cardBg = imagecolorallocate($image, 20, 29, 44);   // Table BG
$cardBorder = imagecolorallocate($image, 0, 242, 254); // Cyan Border
$headerBg = imagecolorallocate($image, 30, 41, 59);  // Table Header
$textColor = imagecolorallocate($image, 248, 250, 252);
$mutedColor = imagecolorallocate($image, 148, 163, 184);
$accentColor = imagecolorallocate($image, 157, 78, 221); // Purple
$lineColor = imagecolorallocate($image, 0, 242, 254);

imagefill($image, 0, 0, $bgColor);

// Draw Title
imagestring($image, 5, 280, 20, "GameRent - Database ER Diagram Schema", $textColor);

// Helper function to draw table
function drawTable($img, $x, $y, $w, $title, $columns, $headerBg, $cardBg, $border, $text, $muted) {
    $rowH = 22;
    $h = 32 + count($columns) * $rowH;
    
    // Fill & Border
    imagefilledrectangle($img, $x, $y, $x + $w, $y + $h, $cardBg);
    imagerectangle($img, $x, $y, $x + $w, $y + $h, $border);
    
    // Header
    imagefilledrectangle($img, $x + 1, $y + 1, $x + $w - 1, $y + 28, $headerBg);
    imagestring($img, 4, $x + 10, $y + 6, $title, $text);
    
    // Columns
    $cy = $y + 34;
    foreach ($columns as $col) {
        imagestring($img, 2, $x + 10, $cy, $col[0], $text);
        imagestring($img, 2, $x + $w - 90, $cy, $col[1], $muted);
        $cy += $rowH;
    }
}

// 1. users
drawTable($image, 40, 70, 240, "users", [
    ["id (PK)", "INT"],
    ["name", "VARCHAR"],
    ["email (UNIQUE)", "VARCHAR"],
    ["password", "VARCHAR"],
    ["role", "VARCHAR"],
    ["created_at", "DATETIME"]
], $headerBg, $cardBg, $cardBorder, $textColor, $mutedColor);

// 2. profiles (1:1 with users)
drawTable($image, 40, 280, 240, "profiles", [
    ["id (PK)", "INT"],
    ["user_id (FK, 1:1)", "INT"],
    ["full_name", "VARCHAR"],
    ["phone", "VARCHAR"],
    ["address", "TEXT"],
    ["avatar", "VARCHAR"]
], $headerBg, $cardBg, $cardBorder, $textColor, $mutedColor);

// 3. game_accounts
drawTable($image, 360, 70, 260, "game_accounts", [
    ["id (PK)", "INT"],
    ["kode_unit (UNIQUE)", "VARCHAR"],
    ["nama_game", "VARCHAR"],
    ["nama_akun", "VARCHAR"],
    ["username_akun", "VARCHAR"],
    ["password_akun", "VARCHAR"],
    ["harga_per_hari", "DECIMAL"],
    ["status", "VARCHAR"],
    ["is_deleted", "INT"]
], $headerBg, $cardBg, $cardBorder, $textColor, $mutedColor);

// 4. categories
drawTable($image, 680, 70, 240, "categories", [
    ["id (PK)", "INT"],
    ["nama_kategori (UQ)", "VARCHAR"],
    ["slug", "VARCHAR"]
], $headerBg, $cardBg, $cardBorder, $textColor, $mutedColor);

// 5. category_game_account (N:M)
drawTable($image, 680, 240, 240, "category_game_account", [
    ["game_account_id (FK)", "INT"],
    ["category_id (FK)", "INT"]
], $headerBg, $cardBg, $cardBorder, $textColor, $mutedColor);

// 6. rentals (1:N users & game_accounts)
drawTable($image, 360, 360, 280, "rentals", [
    ["id (PK)", "INT"],
    ["user_id (FK)", "INT"],
    ["game_account_id (FK)", "INT"],
    ["tanggal_mulai", "DATE"],
    ["tanggal_jatuh_tempo", "DATE"],
    ["tanggal_pengembalian", "DATE"],
    ["durasi", "INT"],
    ["harga_per_hari", "DECIMAL"],
    ["total_harga", "DECIMAL"],
    ["jumlah_denda", "DECIMAL"],
    ["status", "VARCHAR"]
], $headerBg, $cardBg, $cardBorder, $textColor, $mutedColor);

// Draw Connecting Lines
// users -> profiles (1:1)
imageline($image, 160, 214, 160, 280, $lineColor);
// users -> rentals (1:N)
imageline($image, 280, 140, 320, 140, $lineColor);
imageline($image, 320, 140, 320, 420, $lineColor);
imageline($image, 320, 420, 360, 420, $lineColor);
// game_accounts -> rentals (1:N)
imageline($image, 490, 298, 490, 360, $lineColor);
// game_accounts -> category_game_account (1:N)
imageline($image, 620, 140, 650, 140, $lineColor);
imageline($image, 650, 140, 650, 270, $lineColor);
imageline($image, 650, 270, 680, 270, $lineColor);
// categories -> category_game_account (1:N)
imageline($image, 800, 160, 800, 240, $lineColor);

$docsDir = __DIR__ . '/../docs';
if (!is_dir($docsDir)) {
    mkdir($docsDir, 0777, true);
}

imagepng($image, $docsDir . '/database-schema.png');
imagedestroy($image);

echo "Database ER Diagram image saved to docs/database-schema.png!\n";

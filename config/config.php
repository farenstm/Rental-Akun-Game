<?php

// Configuration Settings for Sistem Rental Akun Game (GameRent)

define('APP_NAME', 'GameRent');
define('APP_TAGLINE', 'Sistem Rental Akun Game Professional');
define('BASE_URL', '/');
define('DB_PATH', __DIR__ . '/../database/database.sqlite');

// Rental Rule Configurations
define('MAX_ACTIVE_RENTALS', 2);
define('MAX_RENTAL_DAYS', 5);
define('DEFAULT_FINE_PER_DAY', 10000); // Rp 10.000 / day

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

<?php

// Configuration Settings for Sistem Rental Akun Game (GameRent)

define('APP_NAME', 'GameRent');
define('APP_TAGLINE', 'Sistem Rental Akun Game Professional');
define('BASE_URL', '/');
// PostgreSQL Neon DB Configurations
define('DB_HOST', 'ep-royal-flower-afrnhahm-pooler.c-2.us-west-2.aws.neon.tech');
define('DB_PORT', 5432);
define('DB_NAME', 'neondb');
define('DB_USER', 'neondb_owner');
define('DB_PASS', 'npg_KU6qTaZegXd4');
define('DB_SSLMODE', 'require');

// Rental Rule Configurations
define('MAX_ACTIVE_RENTALS', 2);
define('MAX_RENTAL_DAYS', 5);
define('DEFAULT_FINE_PER_DAY', 10000); // Rp 10.000 / day

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

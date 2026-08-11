<?php

define('APP_ROOT', dirname(__FILE__));

// Load environment variables from .env file if it exists
if (file_exists(APP_ROOT . '/.env')) {
    $lines = file(APP_ROOT . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        $parts = explode('=', $line, 2);
        if (count($parts) === 2) {
            $name = trim($parts[0]);
            $value = trim($parts[1]);
            $value = trim($value, '"\'');
            if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
                putenv(sprintf('%s=%s', $name, $value));
                $_ENV[$name] = $value;
                $_SERVER[$name] = $value;
            }
        }
    }
}

define('URL_ROOT', getenv('URL_ROOT') ?: '/'); // Set to full path if needed, e.g. '/your-subfolder/'
define('SITE_NAME', 'RR Acres');

// Public Contact Configuration
define('CONTACT_EMAIL', getenv('CONTACT_EMAIL') ?: 'info@rracres.in');
define('CONTACT_PHONE', getenv('CONTACT_PHONE') ?: '+91 99999 99999');
define('CONTACT_ADDRESS', getenv('CONTACT_ADDRESS') ?: 'Santhi Nagar, Eluru, Andhra Pradesh, India');


// Database Configuration
// Change 'DB_TYPE' to 'mysql' and fill details for Hostinger if you prefer MySQL
// You can also set environment variables DB_TYPE, DB_HOST, DB_USER, DB_PASS, DB_NAME.
define('DB_TYPE', getenv('DB_TYPE') ?: 'sqlite');

// SQLite config
define('DB_SQLITE_PATH', getenv('DB_SQLITE_PATH') ?: APP_ROOT . '/database/realestate.sqlite');

// MySQL config (for Hostinger)
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'realestate');

// Mock Auth - normally you'd use sessions
session_start();

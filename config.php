<?php

define('APP_ROOT', dirname(__FILE__));
define('URL_ROOT', getenv('URL_ROOT') ?: '/'); // Set to full path if needed, e.g. '/your-subfolder/'
define('SITE_NAME', 'RR Acres');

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

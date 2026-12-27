<?php
/**
 * Database configuration.
 *
 * Values can be overridden with environment variables (DB_HOST, DB_NAME,
 * DB_USER, DB_PASS, DB_CHARSET). The defaults below match a standard local
 * XAMPP install. Never commit real production credentials.
 */
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'hidden_spots');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', getenv('DB_CHARSET') ?: 'utf8mb4');

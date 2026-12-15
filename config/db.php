<?php
// Database connection (XAMPP defaults). Change here only.
define('DB_HOST', 'localhost');
define('DB_NAME', 'faruque_lab');
define('DB_USER', 'root');
define('DB_PASS', '');

// Base URL of the site (folder under htdocs)
define('BASE_URL', '/Faruque/');

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER, DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }
    return $pdo;
}

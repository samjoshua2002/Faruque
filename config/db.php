<?php
// Database + site URL settings come from .env (copy .env.example to .env and edit).
require_once __DIR__ . '/env.php';

define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_NAME', env('DB_NAME', 'faruque_lab'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', (string)env('DB_PASS', ''));

// Base URL of the site: '/Faruque/' under XAMPP (htdocs/Faruque), '/' on the server (/var/www/html).
// Worked out from where the project sits inside the web root; APP_BASE_URL in .env overrides it.
function detect_base_url(): string {
    $override = trim((string)env('APP_BASE_URL', ''));
    if ($override !== '') {
        return '/' . trim($override, '/') . ($override === '/' ? '' : '/');
    }
    $norm = fn($p) => rtrim(str_replace('\\', '/', (string)$p), '/');
    $docRoot = $norm(realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
    $project = $norm(realpath(dirname(__DIR__)));
    if ($docRoot !== '' && stripos($project . '/', $docRoot . '/') === 0) {
        $sub = trim(substr($project, strlen($docRoot)), '/');
        return $sub === '' ? '/' : '/' . $sub . '/';
    }
    return '/';
}
define('BASE_URL', detect_base_url());

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER, DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false, // real prepared statements
            ]
        );
    }
    return $pdo;
}

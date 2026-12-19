<?php
// Database + site URL settings come from .env (copy .env.example to .env and edit).
require_once __DIR__ . '/env.php';

define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_PORT', (int)env('DB_PORT', 3306));
define('DB_NAME', env('DB_NAME') ?? env('DB_DATABASE', 'faruque_lab'));
define('DB_USER', env('DB_USER') ?? env('DB_USERNAME', 'root'));
define('DB_PASS', (string)(env('DB_PASS') ?? env('DB_PASSWORD', '')));

// Where the live site is published. Used for the sitemap and search tags, and to pick the folder there.
define('LIVE_SITE_URL', 'https://home.iitm.ac.in/sfali/');

// Base URL of the site: '/sfali/' on the live server, '/Faruque/' under XAMPP. APP_BASE_URL in .env overrides it.
function detect_base_url(): string {
    $override = trim((string)env('APP_BASE_URL', ''));
    if ($override !== '') {
        return '/' . trim($override, '/') . ($override === '/' ? '' : '/');
    }
    if (strcasecmp((string)($_SERVER['HTTP_HOST'] ?? ''), (string)parse_url(LIVE_SITE_URL, PHP_URL_HOST)) === 0) {
        return (string)parse_url(LIVE_SITE_URL, PHP_URL_PATH);
    }
    $norm = fn($p) => rtrim(str_replace('\\', '/', (string)$p), '/');
    // From the running script's address (also right for user folders and Apache aliases)
    $file = $norm(realpath($_SERVER['SCRIPT_FILENAME'] ?? '') ?: '');
    $root = $norm(realpath(dirname(__DIR__))) . '/';
    $name = (string)($_SERVER['SCRIPT_NAME'] ?? '');
    if (stripos($file, $root) === 0) {
        $rel = '/' . substr($file, strlen($root));
        if (strcasecmp(substr($name, -strlen($rel)), $rel) === 0) return substr($name, 0, -strlen($rel)) . '/';
    }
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
            'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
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

<?php
// Runs first on every page: environment, error handling, output compression, secure sessions.
require_once __DIR__ . '/../config/db.php';

define('APP_DEBUG', (bool)env('APP_DEBUG', false));
define('LOG_DIR', dirname(__DIR__) . '/storage/logs');

// ---- Errors: never shown to visitors on the live site, always written to storage/logs/php-error.log
error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');
if (is_dir(LOG_DIR) || @mkdir(LOG_DIR, 0775, true)) ini_set('error_log', LOG_DIR . '/php-error.log');

// Any uncaught exception (e.g. database down) shows the branded 500 page instead of a raw error.
set_exception_handler(function (Throwable $ex) {
    error_log('Uncaught ' . get_class($ex) . ': ' . $ex->getMessage() . ' in ' . $ex->getFile() . ':' . $ex->getLine());
    while (ob_get_level() > 0) ob_end_clean();
    if (!headers_sent()) http_response_code(500);
    $debugMessage = APP_DEBUG ? $ex->getMessage() . "\n" . $ex->getFile() . ':' . $ex->getLine() : null;
    require __DIR__ . '/../errors/500.php';
    exit;
});
// Fatal errors (out of memory, syntax error in an include, ...) end up on the same page.
register_shutdown_function(function () {
    $err = error_get_last();
    if ($err && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        while (ob_get_level() > 0) ob_end_clean();
        if (!headers_sent()) http_response_code(500);
        $debugMessage = APP_DEBUG ? $err['message'] . "\n" . $err['file'] . ':' . $err['line'] : null;
        require __DIR__ . '/../errors/500.php';
    }
});

// ---- Response basics
if (!headers_sent()) {
    header_remove('X-Powered-By');
    // HTML is dynamic: browsers may keep a copy but must re-check with the server each time.
    header('Cache-Control: no-cache, must-revalidate');
}
// gzip HTML when the server isn't already compressing (mod_deflate / zlib.output_compression)
if (!ini_get('zlib.output_compression') && extension_loaded('zlib') && !headers_sent()
    && str_contains($_SERVER['HTTP_ACCEPT_ENCODING'] ?? '', 'gzip')) {
    ob_start('ob_gzhandler');
} else {
    ob_start();
}

// ---- Sessions: only started where needed (forms), with hardened cookies
function start_secure_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('VEHLSESS');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => BASE_URL,
        'secure'   => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

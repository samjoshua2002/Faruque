<?php
// Loads KEY=VALUE pairs from the project's .env file (never served: blocked in .htaccess, ignored by git).
// Real environment variables win over .env, so a host can override anything.

function load_env(string $file): void {
    if (!is_file($file)) return;
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) continue;
        [$k, $v] = array_map('trim', explode('=', $line, 2));
        if (strlen($v) >= 2 && ($v[0] === '"' || $v[0] === "'") && $v[-1] === $v[0]) $v = substr($v, 1, -1);
        if (getenv($k) === false) { putenv("$k=$v"); $_ENV[$k] = $v; }
    }
}

function env(string $key, $default = null) {
    $v = $_ENV[$key] ?? getenv($key);
    if ($v === false || $v === null) return $default;
    return match (strtolower((string)$v)) {
        'true' => true, 'false' => false, 'null' => null,
        default => $v,
    };
}

load_env(dirname(__DIR__) . '/.env');

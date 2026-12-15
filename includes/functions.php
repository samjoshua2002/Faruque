<?php
require_once __DIR__ . '/../config/db.php';

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function url(string $path = ''): string {
    if ($path !== '' && ($path[0] === '#' || preg_match('~^(https?:)?//|^mailto:~', $path))) return $path;
    return BASE_URL . ltrim($path, '/');
}

function settings(): array {
    static $s = null;
    if ($s === null) {
        $s = db()->query('SELECT `key`,`value` FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR);
    }
    return $s;
}
function setting(string $k, string $default = ''): string { return settings()[$k] ?? $default; }

function nav_links(string $where): array {
    $col = $where === 'footer' ? 'in_footer' : 'in_header';
    return db()->query("SELECT label,url FROM nav_links WHERE $col=1 ORDER BY sort_order,id")->fetchAll();
}

// Returns image URL if the file exists, otherwise null (templates show a placeholder).
function asset_if_exists(?string $rel): ?string {
    if (!$rel) return null;
    return is_file(__DIR__ . '/../' . $rel) ? url($rel) : null;
}

// Split stored text into paragraphs on blank lines.
function paragraphs(string $text): array {
    return array_values(array_filter(array_map('trim', preg_split('/\R\s*\R/', trim($text)))));
}

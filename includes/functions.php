<?php
require_once __DIR__ . '/bootstrap.php';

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

// A link the admin may store: http(s), mailto:, tel: or a page of this site. No other scheme.
function link_is_safe(string $url): bool {
    if ($url === '') return true;
    if (preg_match('/[\s<>"\'`]/', $url)) return false;
    if (preg_match('#^(https?://[^/\s]+|mailto:|tel:)#i', $url)) return true;
    if (str_starts_with($url, '//')) return false;
    return !preg_match('#^[a-z][a-z0-9+.\-]*:#i', $url);   // any other scheme
}

/*
| Light formatting typed in the admin (the toolbar inserts it):
|   **bold**   *italic*   [link text](https://… | pages/x.php | mailto:…)
| Everything is escaped first; only these three patterns become HTML, so the
| stored text can never inject markup. Links that fail link_is_safe stay plain text.
*/
const FORMAT_LINK_RE = '/\[([^\[\]\n]+)\]\(([^()\s]+)\)/u';

function format_inline_marks(string $escaped): string {
    $escaped = preg_replace('/\*\*(?=\S)(.+?)(?<=\S)\*\*(?!\*)/us', '<strong>$1</strong>', $escaped);   // ***x*** = bold + italic
    return preg_replace('/(?<![*\w])\*(?=\S)([^*\n]+?)(?<=\S)\*(?![*\w])/u', '<em>$1</em>', $escaped);
}

/** One block of formatted text (no <p>), safe to echo. */
function format_text(string $text): string {
    $links = [];
    // Pull links out first so * inside a URL is never read as italics
    $text = preg_replace_callback(FORMAT_LINK_RE, function ($m) use (&$links) {
        $href = $m[2];
        if (!link_is_safe($href)) return $m[0];
        $ext  = preg_match('#^https?://#i', $href);
        $html = '<a class="text-link" href="' . e(preg_match('#^(https?:|mailto:|tel:|\#)#i', $href) ? $href : url($href)) . '"'
              . ($ext ? ' target="_blank" rel="noopener"' : '') . '>' . format_inline_marks(e($m[1])) . '</a>';
        $links[] = $html;
        return "\x01" . (count($links) - 1) . "\x02";
    }, $text);
    $out = preg_replace('/\R/u', "<br>\n", format_inline_marks(e(trim($text))));   // Shift+Enter in the editor
    return preg_replace_callback('/\x01(\d+)\x02/', fn($m) => $links[(int)$m[1]], $out);
}

/** Formatted text split into <p> paragraphs on blank lines. */
function format_paragraphs(string $text): string {
    return implode("\n", array_map(fn($p) => '<p>' . format_text($p) . '</p>', paragraphs($text)));
}

<?php
/* Search engine helpers: absolute addresses, page descriptions and the list of public pages. */
require_once __DIR__ . '/functions.php';

// Public pages, in sitemap order. A new public page is added here (files that don't exist are skipped).
const SEO_PAGES = [
    '', 'pages/about.php', 'pages/research.php', 'pages/projects.php', 'pages/publications.php',
    'pages/facilities.php', 'pages/team.php', 'pages/teaching.php', 'pages/contact.php',
];

// https://your-domain — APP_SITE_URL in .env wins; otherwise taken from the request (host name validated).
function site_origin(): string {
    $set = trim((string)env('APP_SITE_URL', ''));
    if ($set !== '' && preg_match('#^https?://[a-z0-9.\-]+(:\d+)?#i', $set, $m)) return $m[0];
    $host = (string)($_SERVER['HTTP_HOST'] ?? '');
    if (!preg_match('/^[a-z0-9.\-]+(:\d+)?$/i', $host)) $host = 'localhost';
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    return ($https ? 'https://' : 'http://') . $host;
}

function absolute_url(string $path = ''): string { return site_origin() . BASE_URL . ltrim($path, '/'); }

// Path of the page being shown, e.g. 'pages/about.php' ('' for the home page); null if it isn't a public page.
function seo_current_page(): ?string {
    $file = str_replace('\\', '/', (string)realpath($_SERVER['SCRIPT_FILENAME'] ?? ''));
    $root = str_replace('\\', '/', (string)realpath(__DIR__ . '/..')) . '/';
    if (stripos($file, $root) !== 0) return null;
    $rel = substr($file, strlen($root));
    if ($rel === 'index.php') return '';
    return in_array($rel, SEO_PAGES, true) ? $rel : null;
}

// Plain one-line summary, cut at a word, for <meta name="description">.
function seo_summary(string $text, int $max = 158): string {
    $plain = html_entity_decode(strip_tags(format_text($text)), ENT_QUOTES, 'UTF-8');
    $plain = trim(preg_replace('/\s+/u', ' ', $plain));
    if (mb_strlen($plain) <= $max) return $plain;
    $cut = mb_substr($plain, 0, $max - 1);
    $space = mb_strrpos($cut, ' ');
    return rtrim($space ? mb_substr($cut, 0, $space) : $cut, ' ,.;:') . '…';
}

// Description for each page: taken from the text edited in the admin where there is some.
function seo_description(string $page): string {
    $lab = setting('site_name');
    $text = match ($page) {
        ''                       => setting('hero_text'),
        'pages/about.php'        => setting('aboutpage_bio'),
        'pages/research.php'     => setting('researchpage_intro'),
        'pages/projects.php'     => setting('projectspage_intro'),
        'pages/publications.php' => "Journal articles, conference papers and book chapters from the $lab, IIT Madras.",
        'pages/team.php'         => "Post-doctoral researchers, Ph.D. and M.S. scholars and alumni of the $lab, IIT Madras.",
        'pages/teaching.php'     => "Courses taught by Dr. Shaikh Faruque Ali at IIT Madras, with syllabus and course notes.",
        'pages/contact.php'      => "Contact the $lab, IIT Madras: office, address, map and enquiry form.",
        default                  => '',
    };
    return seo_summary($text !== '' ? $text : "$lab, IIT Madras.");
}

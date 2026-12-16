<?php
// Served as /sitemap.xml (see .htaccess).
require_once __DIR__ . '/includes/seo.php';

header('Content-Type: application/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach (SEO_PAGES as $page) {
    if ($page !== '' && !is_file(__DIR__ . '/' . $page)) continue;
    echo '  <url><loc>' . e(absolute_url($page)) . '</loc></url>' . "\n";
}
echo '</urlset>' . "\n";

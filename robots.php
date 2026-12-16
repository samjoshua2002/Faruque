<?php
// Served as /robots.txt (see .htaccess), so the sitemap address always matches the domain.
require_once __DIR__ . '/includes/seo.php';

header('Content-Type: text/plain; charset=UTF-8');
echo "User-agent: *\n";
echo 'Disallow: ' . BASE_URL . "admin/\n";
echo 'Disallow: ' . BASE_URL . "errors/\n";
echo "\nSitemap: " . absolute_url('sitemap.xml') . "\n";

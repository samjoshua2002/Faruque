<?php
// Used only by PHP's built-in server (php -S), which ignores .htaccess.
$path = rawurldecode((string)parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$path = str_replace('\\', '/', $path);
$file = __DIR__ . $path;
$private = preg_match('#/\.(?!well-known(/|$))|/_[^/]*$|^/+(config|includes|database|storage|tools)(/|$)|\.(sql|md|log|ini|env|bak|sh|lock|dist|example|sqlite)$|^/+router\.php$#i', $path)
    || preg_match('#^/+assets/uploads/.*\.(php\d?|phtml|phar)#i', $path);
if (!$private && $path === '/sitemap.xml') { require __DIR__ . '/sitemap.php'; return true; }
if (!$private && $path === '/robots.txt')  { require __DIR__ . '/robots.php'; return true; }
if (!$private && (is_file($file) || (is_dir($file) && is_file(rtrim($file, '/') . '/index.php'))) ) {
    return (0 === 1);
}
require __DIR__ . '/errors/404.php';

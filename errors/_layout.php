<?php
// Shared body for the 404 / 403 pages (site header + footer). Expects $code, $title, $message.
require_once __DIR__ . '/../includes/functions.php';
if (!headers_sent()) {
    http_response_code($code);
    header('X-Robots-Tag: noindex');
}
$pageTitle = $title . ' | ' . setting('site_name');
$pageCss   = ['assets/css/pages/errors.css'];
$showCta   = false;
require_once __DIR__ . '/../includes/header.php';
?>
<main class="err-page">
  <div class="container err-inner">
    <p class="err-code">Error <?= (int)$code ?></p>
    <h1><?= e($title) ?></h1>
    <p class="err-msg"><?= e($message) ?></p>
    <a class="err-home" href="<?= url() ?>">&larr; Back to home</a>
  </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

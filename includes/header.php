<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/seo.php';
$pageTitle = $pageTitle ?? setting('site_name');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?></title>
  <?php require __DIR__ . '/seo-tags.php'; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700;9..40,900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
  <?php foreach ($pageCss ?? [] as $css): ?>
  <link rel="stylesheet" href="<?= url($css) ?>?v=<?= filemtime(__DIR__ . '/../' . $css) ?>">
  <?php endforeach; ?>
  <?php foreach ($extraFonts ?? [] as $font): ?>
  <link href="<?= e($font) ?>" rel="stylesheet">
  <?php endforeach; ?>
</head>
<body>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?= url() ?>">
      <img src="<?= url('assets/images/logo.svg') ?>" alt="IIT Madras logo">
      <span class="brand-text"><?= e(setting('site_name')) ?></span>
    </a>
    <button class="nav-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="siteNav"><span class="bars" aria-hidden="true"><i></i><i></i><i></i></span></button>
    <div class="nav-overlay" data-nav-close></div>
    <nav class="main-nav" id="siteNav" aria-label="Main">
      <div class="nav-head">
        <a class="nav-brand" href="<?= url() ?>">
          <img src="<?= url("assets/images/logo.svg") ?>" alt="">
          <span><?= e(setting("site_name")) ?></span>
        </a>
        <button class="nav-close" type="button" data-nav-close aria-label="Close menu">&times;</button>
      </div>
      <?php $here = basename(parse_url($_SERVER["REQUEST_URI"] ?? "", PHP_URL_PATH) ?: ""); foreach (nav_links("header") as $i => $l):
          $isHere = $here !== "" && basename(parse_url($l["url"], PHP_URL_PATH) ?: "") === $here; ?>
        <a href="<?= e(url($l["url"])) ?>" style="--i:<?= $i ?>"<?= $isHere ? " class=\"is-active\" aria-current=\"page\"" : "" ?>><?= e($l["label"]) ?></a>
      <?php endforeach; ?>
      <div class="nav-foot">
        <p><b>Office:</b> <?= e(setting("contact_office")) ?></p>
        <p><b>Address:</b> <?= e(setting("contact_address")) ?></p>
      </div>
    </nav>
  </div>
</header>

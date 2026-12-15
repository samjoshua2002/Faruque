<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? setting('site_name');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?></title>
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
    <button class="nav-toggle" aria-label="Menu" aria-expanded="false" onclick="var o=document.body.classList.toggle('nav-open');this.innerHTML=o?'&#10005;':'&#9776;';this.setAttribute('aria-expanded',o)">&#9776;</button>
    <nav class="main-nav">
      <?php foreach (nav_links('header') as $l): ?>
        <a href="<?= e(url($l['url'])) ?>"><?= e($l['label']) ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
</header>

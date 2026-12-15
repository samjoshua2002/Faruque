<?php
// Inner-page banner (Figma: 1512x284, dark overlay, 42px white title). Set $bannerTitle before including.
$bannerImg = asset_if_exists($bannerImage ?? 'assets/images/banner.jpg');
?>
<section class="page-banner<?= !empty($bannerClass) ? ' ' . e($bannerClass) : '' ?>"<?= $bannerImg ? ' style="background-image:url(\'' . e($bannerImg) . '\')"' : '' ?>>
  <div class="container"><h1><?= e($bannerTitle ?? '') ?></h1></div>
</section>

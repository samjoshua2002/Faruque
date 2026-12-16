<?php
$pageTitle = 'Vibration Control and Energy Harvesting Lab | Dr. Shaikh Faruque Ali, IIT Madras';
require_once __DIR__ . '/includes/header.php';

$hero  = asset_if_exists(setting('hero_image', 'assets/images/hero.png'));
$tags  = array_filter(explode('|', setting('hero_tags')));
$photo = asset_if_exists(setting('about_image'));
$areas = db()->query('SELECT * FROM research_areas WHERE is_active=1 ORDER BY sort_order,id')->fetchAll();
?>
<section class="hero">
  <?php if ($hero): ?><img src="<?= e($hero) ?>" alt="Vibration Control &amp; Energy Harvesting Lab"><?php else: ?><div class="hero-fallback">Vibration Control &amp; Energy Harvesting Lab</div><?php endif; ?>
</section>

<section class="intro">
  <div class="intro-inner">
    <h1><?= e(setting('hero_heading')) ?></h1>
    <p><?= e(setting('hero_text')) ?></p>
    <div class="btn-row">
      <a class="btn btn-red" href="<?= url('pages/research.php') ?>">Explore Research</a>
      <a class="btn btn-grey" href="<?= url('pages/publications.php') ?>">View Publications</a>
    </div>
  </div>
  <ul class="tags">
    <?php foreach ($tags as $t): ?><li><span><?= e($t) ?></span></li><?php endforeach; ?>
  </ul>
</section>

<section class="about">
  <div class="container about-grid">
    <div class="about-photo">
      <?php if ($photo): ?><img src="<?= e($photo) ?>" alt="<?= e(setting('about_name')) ?>"><?php else: ?><div class="img-ph">Add assets/images/professor.png</div><?php endif; ?>
    </div>
    <div class="about-text">
      <h2>About <?= e(setting('about_name')) ?></h2>
      <p><?= format_text(setting('about_text')) ?></p>
      <a class="btn btn-grey" href="<?= url('pages/about.php') ?>">Learn More</a>
    </div>
  </div>
</section>

<section class="research">
  <div class="container">
    <h2 class="section-title">RESEARCH AREAS</h2>
    <div class="areas">
      <?php foreach ($areas as $a): $img = asset_if_exists($a['image']); ?>
        <a class="area" href="<?= e(url('pages/research.php')) ?>#area-<?= (int)$a['id'] ?>">
          <div class="area-img"><?php if ($img): ?><img src="<?= e($img) ?>" alt=""><?php endif; ?></div>
          <h3><?= e($a['title']) ?></h3>
          <p><?= e($a['description']) ?></p>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

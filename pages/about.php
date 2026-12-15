<?php
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'About | ' . setting('site_name');
$pageCss   = ['assets/css/pages/about.css'];
$showCta   = false; // not in the About design

$timeline = db()->query('SELECT * FROM about_timeline ORDER BY sort_order,id')->fetchAll();
$awards   = db()->query('SELECT * FROM about_awards ORDER BY sort_order,id')->fetchAll();
$specs    = db()->query('SELECT title FROM about_specializations ORDER BY sort_order,id')->fetchAll(PDO::FETCH_COLUMN);

// Bio: paragraphs split on blank lines; the lab name becomes a link to the lab site
$labName = 'Vibration Energy Harvesting and Control Lab';
$labLink = '<a href="' . e(setting('lab_url')) . '" target="_blank" rel="noopener">' . e($labName) . '</a>';
$paras   = preg_split('/\R\s*\R/', trim(setting('aboutpage_bio')));

require_once __DIR__ . '/../includes/header.php';
$bannerTitle = setting('site_name');
$bannerClass = 'is-lab';
require __DIR__ . '/../includes/page-banner.php';
?>
<section class="about-bio">
  <h2><?= e(setting('aboutpage_heading')) ?></h2>
  <p class="tagline"><?= e(setting('aboutpage_tagline')) ?></p>
  <div class="bio-text">
    <?php foreach ($paras as $p): ?>
      <p><?= str_replace(e($labName), $labLink, e(trim($p))) ?></p>
    <?php endforeach; ?>
  </div>
  <div class="bio-actions">
    <a class="btn btn-red btn-sm" href="<?= url('pages/teaching.php') ?>">View Teaching Portfolio</a>
    <a class="btn btn-grey btn-sm" href="<?= url('pages/publications.php') ?>">Publications</a>
  </div>
</section>

<section class="journey">
  <div class="container">
    <h2 class="about-title">Academic Journey</h2>
    <div class="journey-card">
      <?php foreach ($timeline as $t): ?>
        <div class="journey-row">
          <span class="year"><?= e($t['year_label']) ?></span>
          <div class="what">
            <p><?= e($t['title']) ?></p>
            <?php if ($t['subtitle']): ?><small><?= e($t['subtitle']) ?></small><?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="awards">
  <div class="container">
    <h2 class="about-title">Honors and Awards</h2>
    <div class="awards-grid">
      <?php foreach ($awards as $a): ?>
        <div class="award">
          <span class="year"><?= e($a['year_label']) ?></span>
          <p><?= e($a['title']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="specializations">
  <div class="container">
    <h2 class="about-title light">Areas of Specialization</h2>
    <ul class="spec-grid">
      <?php foreach ($specs as $s): ?><li><?= e($s) ?></li><?php endforeach; ?>
    </ul>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

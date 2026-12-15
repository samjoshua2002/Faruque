<?php
require_once __DIR__ . '/../includes/functions.php';

$pageTitle  = 'Research | ' . setting('site_name');
$pageCss    = ['assets/css/pages/research.css'];
$extraFonts = ['https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap']; // some headings use Lato in Figma
$showCta    = false;

$tags       = array_filter(explode('|', setting('researchpage_tags')));
$areas      = db()->query('SELECT * FROM research_areas WHERE is_active=1 ORDER BY sort_order,id')->fetchAll();
$facilities = db()->query('SELECT * FROM research_facilities ORDER BY sort_order,id')->fetchAll();
$overviewImg = asset_if_exists(setting('researchpage_overview_image'));

require_once __DIR__ . '/../includes/header.php';
$bannerTitle = 'Research';
$bannerClass = 'is-lato';
require __DIR__ . '/../includes/page-banner.php';
?>
<section class="research-intro">
  <h2><?= e(setting('researchpage_heading')) ?></h2>
  <p><?= e(setting('researchpage_intro')) ?></p>
  <ul class="r-chips">
    <?php foreach ($tags as $t): ?><li><span><?= e($t) ?></span></li><?php endforeach; ?>
  </ul>
</section>

<section class="container r-overview">
  <h2 class="r-title">Research Overview</h2>
  <div class="r-overview-body">
    <div class="r-overview-text">
      <h3><?= e(setting('researchpage_overview_heading')) ?></h3>
      <div class="r-paras">
        <?php foreach (paragraphs(setting('researchpage_overview_text')) as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
      </div>
    </div>
    <?php if ($overviewImg): ?><img class="r-overview-img" src="<?= e($overviewImg) ?>" alt="Research overview"><?php endif; ?>
  </div>
</section>

<section class="container r-areas">
  <h2 class="r-title lato">Research Areas</h2>
  <div class="r-area-list">
    <?php foreach ($areas as $a): $img = asset_if_exists($a['page_image'] ?: $a['image']); ?>
      <article class="r-area" id="area-<?= (int)$a['id'] ?>">
        <div class="r-area-img"><?php if ($img): ?><img src="<?= e($img) ?>" alt="<?= e($a['title']) ?>" loading="lazy"><?php endif; ?></div>
        <div class="r-area-text">
          <h3><?= e($a['title']) ?></h3>
          <?php foreach (paragraphs($a['page_description'] ?: $a['description']) as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="r-facilities">
  <div class="container">
    <h2 class="r-title lato light">Research Facilities</h2>
    <div class="r-fac-text">
      <h3><?= e(setting('researchpage_facilities_heading')) ?></h3>
      <p><?= e(setting('researchpage_facilities_text')) ?></p>
    </div>
    <div class="r-fac-grid">
      <?php foreach ($facilities as $f): $src = asset_if_exists($f['image']); if (!$src) continue; ?>
        <img src="<?= e($src) ?>" alt="<?= e($f['caption'] ?: 'Research facility') ?>" loading="lazy">
      <?php endforeach; ?>
    </div>
  </div>
</section>

<script>
// Home-page cards link to #area-N. Re-align once fonts/images are in, since they can shift the section after the browser's first jump.
(function () {
  var el = /^#area-\d+$/.test(location.hash) && document.getElementById(location.hash.slice(1));
  if (!el) return;
  var go = function () { el.scrollIntoView({ behavior: 'instant', block: 'start' }); };
  (document.fonts ? document.fonts.ready : Promise.resolve()).then(function () {
    if (document.readyState === 'complete') go(); else window.addEventListener('load', go);
  });
})();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

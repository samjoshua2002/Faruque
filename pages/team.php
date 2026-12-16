<?php
require_once __DIR__ . '/../includes/functions.php';

$pageTitle  = 'Research Groups | ' . setting('site_name');
$pageCss    = ['assets/css/pages/team.css'];
$extraFonts = ['https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap']; // profile popup uses Lato in Figma
$showCta    = false; // this page has no "Have something to discuss?" bar in the design

$members = [];
foreach (db()->query('SELECT * FROM team_members WHERE is_active=1 ORDER BY sort_order,id') as $m) {
    $members[$m['category']][] = $m;
}
$alumni = [];
foreach (db()->query('SELECT category,details FROM alumni ORDER BY sort_order,id') as $a) {
    $alumni[$a['category']][] = $a['details'];
}
$alumniGroups = [
    'postdoc' => 'Post-doctoral researchers',
    'phd'     => 'Ph.D. scholars',
    'ms'      => 'M. S. Scholars',
    'mtech'   => 'M. Tech Students',
    'dual'    => 'Dual Degree Students',
];
$tabs = ['postdoc' => 'Post-doctoral researchers', 'phd' => 'Ph.D. scholars', 'ms' => 'M.S. scholars', 'alumni' => 'Alumni'];

function member_photo(array $m): string {
    $src = asset_if_exists($m['photo']);
    if (!$src) return '<div class="member-photo is-empty"></div>';
    return '<div class="member-photo"><img src="' . e($src) . '" alt="' . e($m['name']) . '" loading="lazy" style="object-position:center ' . e($m['photo_position']) . '"></div>';
}

// "Learn More" button; team.js opens the profile pop-up from its data. The research problem is already escaped + formatted.
function learn_more(array $m): string {
    return '<button type="button" class="learn-more" data-member="' . e(json_encode([
        'name' => $m['name'], 'photo' => asset_if_exists($m['photo']), 'pos' => $m['photo_position'],
        'area' => $m['research_area'], 'problem' => $m['research_problem'] ? format_text($m['research_problem']) : '',
    ])) . '">Learn More</button>';
}

require_once __DIR__ . '/../includes/header.php';
$bannerTitle = 'Research Groups';
require __DIR__ . '/../includes/page-banner.php';
?>
<main class="team-page container">
  <nav class="team-tabs" aria-label="Sections">
    <?php $first = true; foreach ($tabs as $id => $label): ?>
      <a href="#<?= $id ?>" class="tab<?= $first ? ' active' : '' ?>"><?= e($label) ?></a>
    <?php $first = false; endforeach; ?>
  </nav>

  <?php if (!empty($members['postdoc'])): ?>
  <section id="postdoc" class="team-section">
    <h2 class="team-title">Post-doctoral Researchers</h2>
    <div class="member-grid single">
      <?php foreach ($members['postdoc'] as $m): ?>
        <article class="member postdoc">
          <?= member_photo($m) ?>
          <div class="member-text">
            <h3><?= e($m['name']) ?></h3>
            <?= learn_more($m) ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <?php if (!empty($members['phd'])): ?>
  <section id="phd" class="team-section">
    <h2 class="team-title">Ph.D. scholars</h2>
    <div class="member-grid">
      <?php foreach ($members['phd'] as $m): ?>
        <article class="member phd">
          <?= member_photo($m) ?>
          <div class="member-text">
            <h3><?= e($m['name']) ?></h3>
            <?= learn_more($m) ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <?php if (!empty($members['ms'])): ?>
  <section id="ms" class="team-section">
    <h2 class="team-title">M.S. scholars</h2>
    <div class="member-grid single">
      <?php foreach ($members['ms'] as $m): ?>
        <article class="member ms">
          <?= member_photo($m) ?>
          <div class="member-text">
            <h3><?= e($m['name']) ?></h3>
            <?php if ($m['research_area']): ?><p><b>Research area:</b> <?= e($m['research_area']) ?></p><?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <section id="alumni" class="team-section">
    <h2 class="team-title">Alumni</h2>
    <div class="alumni-list">
      <?php foreach ($alumniGroups as $key => $label): if (empty($alumni[$key])) continue; ?>
        <div class="alumni-group">
          <h3><?= e($label) ?></h3>
          <ol>
            <?php foreach ($alumni[$key] as $line): ?><li><?= e($line) ?></li><?php endforeach; ?>
          </ol>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</main>

<dialog class="member-modal" aria-labelledby="mm-name">
  <button type="button" class="mm-close" aria-label="Close">&times;</button>
  <div class="mm-photo"><img alt=""></div>
  <div class="mm-body" tabindex="-1" autofocus>
    <h3 id="mm-name"></h3>
    <div class="mm-details"></div>
  </div>
</dialog>
<script src="<?= url('assets/js/team.js') ?>?v=<?= filemtime(__DIR__ . '/../assets/js/team.js') ?>"></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

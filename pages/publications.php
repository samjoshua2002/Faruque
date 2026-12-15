<?php
require_once __DIR__ . '/../includes/functions.php';

$pageTitle  = 'Publications | ' . setting('site_name');
$pageCss    = ['assets/css/pages/publications.css'];
$extraFonts = ['https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400&display=swap']; // venue line uses Source Sans 3 in Figma
$showCta    = false;

$pubs    = db()->query('SELECT * FROM publications WHERE is_active=1 ORDER BY year IS NULL, year DESC, sort_order, id')->fetchAll();
$perPage = max(1, (int)(setting('publications_per_page') ?: 7));
$scholar = setting('publications_scholar_url');

require_once __DIR__ . '/../includes/header.php';
$bannerTitle = 'Publications';
require __DIR__ . '/../includes/page-banner.php';
?>
<div class="container pub-page">
  <h2 class="pub-title">Publications</h2>

  <div class="pub-list" id="pubList" data-step="<?= $perPage ?>">
    <?php foreach ($pubs as $i => $p): ?>
      <article class="pub"<?= $i >= $perPage ? ' hidden' : '' ?>>
        <?php if ($p['year']): ?><span class="pub-year"><?= (int)$p['year'] ?></span><?php endif; ?>
        <h3>
          <?php if ($p['url']): ?>
            <a href="<?= e($p['url']) ?>" target="_blank" rel="noopener"><?= e($p['title']) ?></a>
          <?php else: ?>
            <?= e($p['title']) ?>
          <?php endif; ?>
        </h3>
        <?php if ($p['authors']): ?><p class="pub-authors"><?= e($p['authors']) ?></p><?php endif; ?>
        <?php if ($p['venue']): ?><p class="pub-venue"><?= e($p['venue']) ?></p><?php endif; ?>
      </article>
    <?php endforeach; ?>
  </div>

  <?php if (count($pubs) > $perPage || $scholar): ?>
    <div class="pub-more">
      <a class="pub-more-btn" id="pubMore" href="<?= e($scholar ?: '#') ?>" target="_blank" rel="noopener">View More Publication</a>
    </div>
  <?php endif; ?>
</div>

<script>
// "View More Publication": reveal the next batch; once everything is shown, the button opens Google Scholar.
(function () {
  var btn = document.getElementById('pubMore'), list = document.getElementById('pubList');
  if (!btn || !list) return;
  var step = +list.dataset.step || 7, scholar = btn.getAttribute('href');
  function sync() {
    var left = list.querySelectorAll('.pub[hidden]').length;
    if (left) { btn.textContent = 'View More Publication'; btn.removeAttribute('target'); }
    else if (scholar && scholar !== '#') { btn.textContent = 'View All on Google Scholar'; btn.target = '_blank'; }
    else btn.parentNode.hidden = true;
  }
  btn.addEventListener('click', function (ev) {
    var hidden = list.querySelectorAll('.pub[hidden]');
    if (!hidden.length) return; // follow the Scholar link
    ev.preventDefault();
    for (var i = 0; i < Math.min(step, hidden.length); i++) hidden[i].hidden = false;
    sync();
  });
  sync();
})();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

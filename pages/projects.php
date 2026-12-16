<?php
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Projects and Funding | ' . setting('site_name');
$pageCss   = ['assets/css/pages/projects.css'];
$showCta   = false;

$categories = db()->query('SELECT * FROM project_categories ORDER BY sort_order,id')->fetchAll();
$rows = db()->query('SELECT * FROM projects WHERE is_active=1 ORDER BY sort_order,id')->fetchAll();
$byCat = [];
foreach ($rows as $r) $byCat[$r['category_id']][] = $r;

require_once __DIR__ . '/../includes/header.php';
$bannerTitle = 'Projects';
require __DIR__ . '/../includes/page-banner.php';
?>
<section class="proj-intro">
  <h2><?= e(setting('projectspage_heading')) ?></h2>
  <p><?= format_text(setting('projectspage_intro')) ?></p>
</section>

<div class="container proj-page">
  <?php foreach ($categories as $c): if (empty($byCat[$c['id']])) continue; $role = (bool)$c['show_role']; ?>
    <section class="proj-section">
      <h2 class="proj-label"><?= e($c['title']) ?></h2>
      <div class="proj-table-wrap">
        <table class="proj-table<?= $role ? '' : ' no-role' ?>">
          <colgroup>
            <col class="c-title"><col class="c-dur"><col class="c-sponsor"><?php if ($role): ?><col class="c-role"><?php endif; ?><col>
          </colgroup>
          <thead>
            <tr>
              <th scope="col"><?= e($c['title_label']) ?></th>
              <th scope="col">Duration</th>
              <th scope="col">Funding / Sponsor</th>
              <?php if ($role): ?><th scope="col">Role</th><?php endif; ?>
              <th scope="col">Amount</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($byCat[$c['id']] as $p): ?>
              <tr>
                <th scope="row"><?= e($p['title']) ?></th>
                <td data-label="Duration"><?= e($p['duration'] ?: '–') ?></td>
                <td data-label="Sponsor"><?= e($p['sponsor'] ?: '–') ?></td>
                <?php if ($role): ?><td data-label="Role"><?= e($p['role'] ?: '–') ?></td><?php endif; ?>
                <td data-label="Amount"><?= e($p['amount'] ?: '–') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php
// Activity log: sign-ins and every change made in the admin panel
require __DIR__ . '/../includes/admin/boot.php';

$per  = 30;
$page = max(1, (int)($_GET['p'] ?? 1));
$total = (int)db()->query('SELECT COUNT(*) FROM admin_activity')->fetchColumn();
$pages = max(1, (int)ceil($total / $per));
$page  = min($page, $pages);
$rows = db()->query('SELECT a.*, ad.username FROM admin_activity a LEFT JOIN admins ad ON ad.id = a.admin_id ORDER BY a.id DESC LIMIT ' . $per . ' OFFSET ' . (($page - 1) * $per))->fetchAll();
$fails = (int)db()->query('SELECT COUNT(*) FROM login_attempts WHERE success = 0 AND attempted_at > NOW() - INTERVAL 1 DAY')->fetchColumn();

admin_header('Activity log');
?>
<div class="page-head">
  <p class="page-intro">Sign-ins and every change made in the admin panel.</p>
</div>
<?php if ($fails > 0): ?>
  <div class="alert alert-warning"><?= icon('warning') ?><span><?= $fails ?> failed sign-in attempt<?= $fails === 1 ? '' : 's' ?> in the last 24 hours.</span></div>
<?php endif; ?>
<div class="card">
  <?php if (!$rows): ?>
    <div class="empty"><?= icon('history') ?><p>No activity yet.</p></div>
  <?php else: ?>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>What happened</th><th class="col-text">When</th><th class="col-text">IP address</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $a): ?>
            <tr>
              <td data-label="What"><span class="tl-dot tl-<?= h($a['action']) ?>"></span> <?= h(activity_sentence($a)) ?></td>
              <td data-label="When" title="<?= h($a['created_at']) ?>"><?= h(date('j M Y, g:i a', strtotime($a['created_at']))) ?></td>
              <td data-label="IP" class="muted"><?= h($a['ip_address'] ?? '—') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php pagination('activity.php', $page, $pages, []); ?>
  <?php endif; ?>
</div>
<?php
admin_footer();

<?php
// Enquiries from the Contact page form: list with All / Unread / Starred tabs and search
require __DIR__ . '/../includes/admin/boot.php';

$tab  = in_array($_GET['tab'] ?? '', ['unread', 'starred'], true) ? $_GET['tab'] : 'all';
$q    = search_term();
$per  = 20;
$page = max(1, (int)($_GET['p'] ?? 1));

$where = []; $args = [];
if ($tab === 'unread')  $where[] = 'is_read = 0';
if ($tab === 'starred') $where[] = 'is_starred = 1';
if ($q !== '') {
    $like = '%' . addcslashes($q, '%_\\') . '%';
    $where[] = '(full_name LIKE ? OR email LIKE ? OR phone LIKE ? OR message LIKE ?)';
    array_push($args, $like, $like, $like, $like);
}
$w = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$st = db()->prepare("SELECT COUNT(*) FROM contact_enquiries$w");
$st->execute($args);
$total = (int)$st->fetchColumn();
$pages = max(1, (int)ceil($total / $per));
$page  = min($page, $pages);
$st = db()->prepare("SELECT * FROM contact_enquiries$w ORDER BY created_at DESC, id DESC LIMIT $per OFFSET " . (($page - 1) * $per));
$st->execute($args);
$rows = $st->fetchAll();

$counts = db()->query('SELECT COUNT(*) all_n, SUM(is_read = 0) unread_n, SUM(is_starred = 1) starred_n FROM contact_enquiries')->fetch();
$baseQ  = array_filter(['tab' => $tab !== 'all' ? $tab : null, 'q' => $q !== '' ? search_param($q) : null]);

admin_header('Enquiries');
?>
<div class="page-head">
  <p class="page-intro">Every message sent from the Contact page form is saved here.</p>
  <div class="page-actions">
    <?php if ((int)$counts['all_n'] > 0): ?>
      <a class="btn btn-ghost" href="<?= h(admin_url('enquiries-export.php')) ?>"><?= icon('upload') ?>Export CSV</a>
    <?php endif; ?>
    <?php if ((int)$counts['unread_n'] > 0): ?>
      <form method="post" action="<?= h(admin_url('enquiries-read-all.php')) ?>">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-ghost"><?= icon('mark_email_read') ?>Mark all read</button>
      </form>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <div class="tabs">
    <?php foreach (['all' => ['All', $counts['all_n']], 'unread' => ['Unread', $counts['unread_n']], 'starred' => ['Starred', $counts['starred_n']]] as $k => [$lbl, $n]): ?>
      <a class="tab<?= $tab === $k ? ' active' : '' ?>" href="<?= h(admin_url('enquiries.php', $k === 'all' ? [] : ['tab' => $k])) ?>"><?= h($lbl) ?> <span class="tab-n"><?= (int)$n ?></span></a>
    <?php endforeach; ?>
  </div>

  <form class="toolbar" method="get" action="<?= h(admin_url('enquiries.php')) ?>" data-search-form>
    <?php if ($tab !== 'all'): ?><input type="hidden" name="tab" value="<?= h($tab) ?>"><?php endif; ?>
    <div class="search">
      <?= icon('search') ?>
      <input type="search" class="input" placeholder="Search name, email, phone or message…" value="<?= h($q) ?>" data-search-input aria-label="Search enquiries">
      <input type="hidden" name="q" value="<?= h($q !== '' ? search_param($q) : '') ?>" data-search-value>
    </div>
    <span class="toolbar-count"><?= $total ?> <?= $total === 1 ? 'enquiry' : 'enquiries' ?></span>
  </form>

  <?php if (!$rows): ?>
    <div class="empty"><?= icon($q !== '' ? 'search' : 'drafts') ?><p><?= $q !== '' ? 'No enquiries match your search.' : ($tab === 'all' ? 'No enquiries yet. Messages sent from the Contact page will appear here.' : 'Nothing in this tab.') ?></p></div>
  <?php else: ?>
    <ul class="inbox">
      <?php foreach ($rows as $r): ?>
        <li class="<?= $r['is_read'] ? '' : 'unread' ?>">
          <form method="post" action="<?= h(admin_url('enquiry-status.php')) ?>" class="star-form">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <input type="hidden" name="do" value="<?= $r['is_starred'] ? 'unstar' : 'star' ?>">
            <input type="hidden" name="back" value="list">
            <button type="submit" class="star<?= $r['is_starred'] ? ' on' : '' ?>" aria-label="<?= $r['is_starred'] ? 'Remove star' : 'Star' ?>" title="<?= $r['is_starred'] ? 'Remove star' : 'Star' ?>"><?= icon('star') ?></button>
          </form>
          <a class="inbox-row" href="<?= h(admin_url('enquiry.php', ['id' => $r['id']])) ?>">
            <span class="dd-avatar"><?= h(mb_strtoupper(mb_substr($r['full_name'], 0, 1))) ?></span>
            <span class="inbox-who">
              <strong><?= h($r['full_name']) ?></strong>
              <small><?= h($r['email']) ?></small>
            </span>
            <span class="inbox-msg"><?= h(mb_strimwidth(preg_replace('/\s+/', ' ', $r['message']), 0, 140, '…')) ?></span>
            <span class="inbox-date" title="<?= h(date('j M Y, g:i a', strtotime($r['created_at']))) ?>"><?= h(time_ago($r['created_at'])) ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php pagination('enquiries.php', $page, $pages, $baseQ); ?>
  <?php endif; ?>
</div>
<?php
admin_footer();

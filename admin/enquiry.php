<?php
// One enquiry: full message, sender details, private note. Opening it marks it as read.
require __DIR__ . '/../includes/admin/boot.php';

$id = (int)($_GET['id'] ?? 0);
$st = db()->prepare('SELECT * FROM contact_enquiries WHERE id = ?');
$st->execute([$id]);
$e = $st->fetch();
if (!$e) { flash('error', 'That enquiry no longer exists.'); redirect('enquiries.php'); }

if (!$e['is_read']) {
    db()->prepare('UPDATE contact_enquiries SET is_read = 1 WHERE id = ?')->execute([$id]);
    $e['is_read'] = 1;
}
$prev = db()->prepare('SELECT id FROM contact_enquiries WHERE created_at > ? OR (created_at = ? AND id > ?) ORDER BY created_at, id LIMIT 1');
$prev->execute([$e['created_at'], $e['created_at'], $id]);
$prevId = $prev->fetchColumn();
$next = db()->prepare('SELECT id FROM contact_enquiries WHERE created_at < ? OR (created_at = ? AND id < ?) ORDER BY created_at DESC, id DESC LIMIT 1');
$next->execute([$e['created_at'], $e['created_at'], $id]);
$nextId = $next->fetchColumn();

$subject = 'Re: Your enquiry to ' . setting('site_name');
$tel = preg_replace('/[^\d+]/', '', $e['phone']);

admin_header('Enquiry from ' . $e['full_name'], ['crumbs' => ['Enquiries' => admin_url('enquiries.php')], 'desc' => 'A message sent from the Contact page form.']);
?>
<div class="page-head">
  <div class="page-actions">
    <a class="btn btn-ghost" href="<?= h(admin_url('enquiries.php')) ?>"><?= icon('arrow_back') ?>All enquiries</a>
  </div>
  <div class="page-actions">
    <?php if ($prevId): ?><a class="icon-btn" href="<?= h(admin_url('enquiry.php', ['id' => $prevId])) ?>" title="Newer" aria-label="Newer enquiry">‹</a><?php endif; ?>
    <?php if ($nextId): ?><a class="icon-btn" href="<?= h(admin_url('enquiry.php', ['id' => $nextId])) ?>" title="Older" aria-label="Older enquiry">›</a><?php endif; ?>
  </div>
</div>

<div class="enq-grid">
  <article class="card enq-main">
    <header class="enq-head">
      <span class="dd-avatar lg"><?= h(mb_strtoupper(mb_substr($e['full_name'], 0, 1))) ?></span>
      <div>
        <h2><?= h($e['full_name']) ?></h2>
        <p class="muted"><?= h(date('l, j F Y \a\t g:i a', strtotime($e['created_at']))) ?> · <?= h(time_ago($e['created_at'])) ?></p>
      </div>
    </header>
    <div class="enq-message"><?= nl2br(h($e['message'])) ?></div>
    <div class="enq-actions">
      <a class="btn btn-primary" href="mailto:<?= h(rawurlencode($e['email'])) ?>?subject=<?= h(rawurlencode($subject)) ?>"><?= icon('mail') ?>Reply by email</a>
      <?php if ($tel !== ''): ?><a class="btn btn-ghost" href="tel:<?= h($tel) ?>"><?= icon('call') ?>Call</a><?php endif; ?>
      <form method="post" action="<?= h(admin_url('enquiry-status.php')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$id ?>">
        <input type="hidden" name="do" value="<?= $e['is_starred'] ? 'unstar' : 'star' ?>">
        <button type="submit" class="btn btn-ghost<?= $e['is_starred'] ? ' starred' : '' ?>"><?= icon('star') ?><?= $e['is_starred'] ? 'Starred' : 'Star' ?></button>
      </form>
      <form method="post" action="<?= h(admin_url('enquiry-status.php')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$id ?>">
        <input type="hidden" name="do" value="unread">
        <button type="submit" class="btn btn-ghost"><?= icon('mark_email_unread') ?>Mark unread</button>
      </form>
      <button type="button" class="btn btn-ghost danger" data-delete="<?= h(admin_url('enquiry-delete.php')) ?>" data-id="<?= (int)$id ?>" data-name="the enquiry from <?= h($e['full_name']) ?>"><?= icon('delete') ?>Delete</button>
    </div>
  </article>

  <aside class="enq-side">
    <section class="card">
      <h3 class="side-title">Contact details</h3>
      <dl class="details">
        <dt>Email</dt><dd><a href="mailto:<?= h(rawurlencode($e['email'])) ?>"><?= h($e['email']) ?></a></dd>
        <dt>Phone</dt><dd><?= $tel !== '' ? '<a href="tel:' . h($tel) . '">' . h($e['phone']) . '</a>' : h($e['phone']) ?></dd>
        <dt>Received</dt><dd><?= h(date('j M Y, g:i a', strtotime($e['created_at']))) ?></dd>
        <dt>Sent from</dt><dd class="small"><?= h($e['referrer'] ?: '—') ?></dd>
        <dt>IP address</dt><dd class="small"><?= h($e['ip_address'] ?: '—') ?></dd>
        <dt>Browser</dt><dd class="small"><?= h($e['user_agent'] ?: '—') ?></dd>
      </dl>
    </section>

    <form class="card" method="post" action="<?= h(admin_url('enquiry-status.php')) ?>" data-chunk-form>
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int)$id ?>">
      <input type="hidden" name="do" value="note">
      <h3 class="side-title">Private note</h3>
      <textarea class="input" data-chunk="admin_note" rows="4" maxlength="2000" placeholder="Only admins see this, e.g. “Replied on 12 Jan”."><?= h($e['admin_note'] ?? '') ?></textarea>
      <button type="submit" class="btn btn-ghost btn-sm note-save"><?= icon('save') ?>Save note</button>
    </form>
  </aside>
</div>
<?php
admin_footer();

<?php
// Dashboard: counts, latest enquiries, quick actions, recent activity
require __DIR__ . '/../includes/admin/boot.php';

$db = db();
$count = fn(string $sql) => (int)$db->query($sql)->fetchColumn();

$stats = [
    ['Unread enquiries', unread_enquiries(), 'inbox', 'enquiries.php', $count('SELECT COUNT(*) FROM contact_enquiries') . ' total', 'red'],
    ['Publications', $count('SELECT COUNT(*) FROM publications WHERE is_active = 1'), 'menu_book', 'publications.php', $count('SELECT COUNT(*) FROM publications WHERE is_active = 0') . ' hidden', 'green'],
    ['Team members', $count('SELECT COUNT(*) FROM team_members WHERE is_active = 1'), 'groups', 'team.php', $count('SELECT COUNT(*) FROM alumni') . ' alumni', 'green'],
    ['Projects', $count('SELECT COUNT(*) FROM projects WHERE is_active = 1'), 'work', 'projects.php', $count('SELECT COUNT(*) FROM project_categories') . ' categories', 'green'],
    ['Courses', $count('SELECT COUNT(*) FROM courses WHERE is_active = 1'), 'school', 'courses.php', 'on the Teaching page', 'green'],
    ['Research areas', $count('SELECT COUNT(*) FROM research_areas WHERE is_active = 1'), 'science', 'research-areas.php', $count('SELECT COUNT(*) FROM research_facilities') . ' facility photos', 'green'],
];
$enquiries = $db->query('SELECT id, full_name, email, message, is_read, created_at FROM contact_enquiries ORDER BY created_at DESC LIMIT 6')->fetchAll();
$activity  = $db->query('SELECT a.action, a.details, a.created_at, ad.username FROM admin_activity a LEFT JOIN admins ad ON ad.id = a.admin_id ORDER BY a.id DESC LIMIT 8')->fetchAll();
$admin     = current_admin();
$hour      = (int)date('G');
$greeting  = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

admin_header('Dashboard');
?>
<section class="welcome">
  <div>
    <h2><?= h($greeting) ?>, <?= h($admin['display_name'] !== '' ? $admin['display_name'] : $admin['username']) ?></h2>
    <p>Here's what's happening on the lab website.</p>
  </div>
  <a class="btn btn-light" href="<?= h(url()) ?>" target="_blank" rel="noopener"><?= icon('open_in_new') ?>Open website</a>
</section>

<section class="stats">
  <?php foreach ($stats as [$label, $value, $ico, $href, $sub, $tone]): ?>
    <a class="stat stat-<?= h($tone) ?>" href="<?= h(admin_url($href)) ?>">
      <span class="stat-ico"><?= icon($ico) ?></span>
      <span class="stat-body">
        <span class="stat-label"><?= h($label) ?></span>
        <strong class="stat-value"><?= (int)$value ?></strong>
        <small><?= h($sub) ?></small>
      </span>
    </a>
  <?php endforeach; ?>
</section>

<div class="dash-grid">
  <section class="card">
    <div class="card-head">
      <h2>Latest enquiries</h2>
      <a class="link" href="<?= h(admin_url('enquiries.php')) ?>">View all</a>
    </div>
    <?php if (!$enquiries): ?>
      <div class="empty small"><?= icon('drafts') ?><p>No enquiries yet. Messages sent from the Contact page appear here.</p></div>
    <?php else: ?>
      <ul class="mini-list">
        <?php foreach ($enquiries as $q): ?>
          <li class="<?= $q['is_read'] ? '' : 'unread' ?>">
            <a href="<?= h(admin_url('enquiry.php', ['id' => $q['id']])) ?>">
              <span class="dd-avatar"><?= h(mb_strtoupper(mb_substr($q['full_name'], 0, 1))) ?></span>
              <span class="mini-body">
                <strong><?= h($q['full_name']) ?></strong>
                <span><?= h(mb_strimwidth(preg_replace('/\s+/', ' ', $q['message']), 0, 90, '…')) ?></span>
              </span>
              <small><?= h(time_ago($q['created_at'])) ?></small>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>

  <section class="card">
    <div class="card-head"><h2>Quick actions</h2></div>
    <div class="quick">
      <a href="<?= h(admin_url('publications-edit.php')) ?>"><?= icon('menu_book') ?>Add publication</a>
      <a href="<?= h(admin_url('team-edit.php')) ?>"><?= icon('groups') ?>Add team member</a>
      <a href="<?= h(admin_url('projects-edit.php')) ?>"><?= icon('work') ?>Add project</a>
      <a href="<?= h(admin_url('courses-edit.php')) ?>"><?= icon('school') ?>Add course</a>
      <a href="<?= h(admin_url('home-hero.php')) ?>"><?= icon('home') ?>Edit home page</a>
      <a href="<?= h(admin_url('contact-page.php')) ?>"><?= icon('call') ?>Contact details</a>
    </div>

    <div class="card-head card-head-sub">
      <h2>Recent activity</h2>
      <a class="link" href="<?= h(admin_url('activity.php')) ?>">View all</a>
    </div>
    <?php if (!$activity): ?>
      <p class="muted pad">Nothing yet.</p>
    <?php else: ?>
      <ul class="timeline">
        <?php foreach ($activity as $a): ?>
          <li><span class="tl-dot tl-<?= h($a['action']) ?>"></span><span><?= h(activity_sentence($a)) ?></span><small><?= h(time_ago($a['created_at'])) ?></small></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
</div>
<?php
admin_footer();

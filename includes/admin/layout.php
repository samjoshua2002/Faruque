<?php
/*
| Admin page frame: sidebar + top bar.  admin_header('Title', ['crumbs' => [...]]) ... admin_footer();
| The sidebar groups mirror the website's own menu.
*/

function admin_menu(): array {
    return [
        ['page' => 'index.php', 'label' => 'Dashboard', 'icon' => 'space_dashboard'],
        ['page' => 'enquiries.php', 'label' => 'Enquiries', 'icon' => 'inbox', 'badge' => 'enquiries', 'also' => ['enquiry.php']],
        ['heading' => 'Website'],
        ['group' => 'home', 'label' => 'Home', 'icon' => 'home', 'items' => [
            'home-hero.php'  => 'Hero & introduction',
            'home-about.php' => 'About preview',
        ]],
        ['group' => 'about', 'label' => 'About', 'icon' => 'person', 'items' => [
            'about-page.php'      => 'Page text',
            'timeline.php'        => 'Timeline',
            'awards.php'          => 'Awards & honours',
            'specializations.php' => 'Specializations',
        ]],
        ['group' => 'research', 'label' => 'Research', 'icon' => 'science', 'items' => [
            'research-page.php'  => 'Page text',
            'research-areas.php' => 'Research areas',
            'facilities.php'     => 'Facility photos',
        ]],
        ['group' => 'projects', 'label' => 'Project and Funding', 'icon' => 'work', 'items' => [
            'projects-page.php'      => 'Page text',
            'projects.php'           => 'Projects',
            'project-categories.php' => 'Categories',
        ]],
        ['group' => 'publications', 'label' => 'Publications', 'icon' => 'menu_book', 'items' => [
            'publications.php'          => 'All publications',
            'publications-settings.php' => 'Page settings',
        ]],
        ['group' => 'team', 'label' => 'Research Team', 'icon' => 'groups', 'items' => [
            'team.php'   => 'Members',
            'alumni.php' => 'Alumni',
        ]],
        ['group' => 'teaching', 'label' => 'Teaching', 'icon' => 'school', 'items' => [
            'courses.php' => 'Courses',
        ]],
        ['group' => 'contact', 'label' => 'Contact', 'icon' => 'call', 'items' => [
            'contact-page.php' => 'Contact details & form',
        ]],
        ['heading' => 'Site'],
        ['group' => 'site', 'label' => 'Site settings', 'icon' => 'tune', 'items' => [
            'site-settings.php' => 'General',
            'navigation.php'    => 'Menu links',
            'useful-links.php'  => 'Footer useful links',
        ]],
        ['page' => 'activity.php', 'label' => 'Activity log', 'icon' => 'history'],
    ];
}

/** Icons used anywhere in the admin (Google Fonts only ships these glyphs). */
const ADMIN_ICONS = ['add', 'arrow_back', 'arrow_downward', 'arrow_upward', 'bolt', 'call', 'check_circle', 'chevron_right', 'close', 'delete', 'drafts', 'drag_indicator', 'edit',
    'error', 'expand_more', 'format_bold', 'format_italic', 'groups', 'history', 'home', 'image', 'inbox', 'info', 'key', 'left_panel_close',
    'link', 'lock', 'logout', 'mail', 'manage_accounts', 'mark_email_read', 'mark_email_unread', 'menu', 'menu_book',
    'notifications', 'open_in_new', 'person', 'public', 'save', 'school', 'science', 'search', 'space_dashboard',
    'star', 'tune', 'upload', 'visibility', 'visibility_off', 'warning', 'work', 'download', 'login', 'link_off', 'content_copy', 'event', 'badge', 'check'];

function icon(string $name, string $class = ''): string {
    return '<span class="ms' . ($class ? ' ' . $class : '') . '" aria-hidden="true">' . $name . '</span>';
}

/** File name that decides which menu item is active (edit/delete pages count as their list). */
function admin_active_page(): string {
    $self = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
    return $GLOBALS['navActive'] ?? preg_replace('/-(edit|delete)\.php$/', '.php', $self);
}

/** Everything the sidebar search can find: menu pages, "Add ..." pages, account pages. Words in "kw" are extra things people might type. */
function admin_search_index(): array {
    $kw = [
        'enquiries.php' => 'messages contact form inbox mail reply', 'activity.php' => 'history log changes sign in audit',
        'account.php' => 'profile name username display', 'account-password.php' => 'password security sign in credentials',
        'navigation.php' => 'menu header footer links nav quick links', 'useful-links.php' => 'footer links',
        'site-settings.php' => 'name logo email general', 'team.php' => 'students scholars phd ms postdoc people',
        'alumni.php' => 'former students graduates', 'publications.php' => 'papers journals articles',
        'publications-settings.php' => 'scholar google view more', 'courses.php' => 'teaching syllabus notes',
        'projects.php' => 'funding grants sponsored', 'timeline.php' => 'education career', 'awards.php' => 'honours prizes',
        'home-hero.php' => 'banner heading tags', 'facilities.php' => 'lab photos gallery images',
    ];
    $out = [];
    foreach (admin_menu() as $it) {
        if (isset($it['heading'])) continue;
        if (isset($it['items'])) {
            foreach ($it['items'] as $page => $label) $out[] = ['n' => $label, 'p' => $it['label'], 'u' => admin_url($page), 'i' => $it['icon'], 'k' => $kw[$page] ?? ''];
        } else {
            $out[] = ['n' => $it['label'], 'p' => '', 'u' => admin_url($it['page']), 'i' => $it['icon'], 'k' => $kw[$it['page']] ?? ''];
        }
    }
    foreach (admin_modules() as $m) {
        $out[] = ['n' => 'Add ' . $m['singular'], 'p' => menu_group_label($m['group']) . ' › ' . $m['title'], 'u' => admin_url($m['page'] . '-edit.php'), 'i' => 'add', 'k' => 'new create'];
    }
    $out[] = ['n' => 'Account settings', 'p' => 'Account', 'u' => admin_url('account.php'), 'i' => 'manage_accounts', 'k' => $kw['account.php']];
    $out[] = ['n' => 'Change password', 'p' => 'Account', 'u' => admin_url('account-password.php'), 'i' => 'key', 'k' => $kw['account-password.php']];
    $out[] = ['n' => 'Activity log', 'p' => 'Site', 'u' => admin_url('activity.php'), 'i' => 'history', 'k' => $kw['activity.php']];
    return $out;
}

function admin_head(string $title): void {
    $icons = ADMIN_ICONS; sort($icons);
    $css = 'assets/css/admin.css';
    ?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= h($title) ?> · Admin · <?= h(setting('site_name')) ?></title>
  <link rel="icon" href="<?= h(url('assets/images/logo.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..24,400,0..1,0&icon_names=<?= implode(',', $icons) ?>&display=block" rel="stylesheet">
  <link rel="stylesheet" href="<?= h(url($css)) ?>?v=<?= filemtime(dirname(__DIR__, 2) . '/' . $css) ?>">
  <script src="<?= h(url('assets/js/admin.js')) ?>?v=<?= filemtime(dirname(__DIR__, 2) . '/assets/js/admin.js') ?>" defer></script>
</head>
<?php
}

function admin_header(string $title, array $opt = []): void {
    $admin   = current_admin();
    $active  = admin_active_page();
    $unread  = unread_enquiries();
    $crumbs  = $opt['crumbs'] ?? [];
    $latest  = db()->query('SELECT id, full_name, message, created_at FROM contact_enquiries WHERE is_read = 0 ORDER BY created_at DESC LIMIT 5')->fetchAll();
    $name    = $admin['display_name'] !== '' ? $admin['display_name'] : $admin['username'];
    admin_head($title);
    ?>
<body class="adm">
<script src="<?= h(url('assets/js/admin-sidebar-state.js')) ?>?v=<?= filemtime(dirname(__DIR__, 2) . '/assets/js/admin-sidebar-state.js') ?>"></script>
<div class="adm-shell">
  <aside class="sb" id="sidebar" aria-label="Admin menu">
    <div class="sb-brand">
      <img src="<?= h(url('assets/images/logo.svg')) ?>" alt="">
      <div class="sb-brand-text">
        <strong>VCEH Lab</strong>
        <span>Admin panel</span>
      </div>
      <button type="button" class="sb-collapse" id="sbCollapse" aria-label="Collapse menu" data-tip="Collapse menu"><?= icon('left_panel_close') ?></button>
    </div>

    <div class="sb-search">
      <label class="sb-search-box">
        <?= icon('search') ?>
        <input type="search" id="sbSearch" placeholder="Search menu" autocomplete="off" aria-label="Search the admin menu">
        <kbd aria-hidden="true">/</kbd>
      </label>
    </div>

    <script type="application/json" id="sbIndex"><?= json_encode(admin_search_index(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?></script>
    <div class="sb-results" id="sbResults" role="listbox" aria-label="Search results" hidden></div>

    <nav class="sb-nav">
      <?php foreach (admin_menu() as $item): ?>
        <?php if (isset($item['heading'])): ?>
          <div class="sb-heading"><span><?= h($item['heading']) ?></span></div>
        <?php elseif (isset($item['items'])):
            $open = isset($item['items'][$active]); ?>
          <div class="sb-group<?= $open ? ' open has-active' : '' ?>">
            <button type="button" class="sb-link sb-toggle" aria-expanded="<?= $open ? 'true' : 'false' ?>" data-tip="<?= h($item['label']) ?>">
              <?= icon($item['icon'], 'sb-ico') ?>
              <span class="sb-text"><?= h($item['label']) ?></span>
              <?= icon('expand_more', 'sb-caret') ?>
            </button>
            <div class="sb-sub">
              <div class="sb-sub-in">
                <?php foreach ($item['items'] as $page => $label): ?>
                  <a href="<?= h(admin_url($page)) ?>" class="<?= $page === $active ? 'active' : '' ?>"<?= $page === $active ? ' aria-current="page"' : '' ?>><?= h($label) ?></a>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        <?php else:
            $isActive = $item['page'] === $active || in_array($active, $item['also'] ?? [], true); ?>
          <a href="<?= h(admin_url($item['page'])) ?>" class="sb-link<?= $isActive ? ' active' : '' ?>" data-tip="<?= h($item['label']) ?>"<?= $isActive ? ' aria-current="page"' : '' ?>>
            <?= icon($item['icon'], 'sb-ico') ?>
            <span class="sb-text"><?= h($item['label']) ?></span>
            <?php if (($item['badge'] ?? '') === 'enquiries' && $unread > 0): ?><span class="sb-badge"><?= $unread > 99 ? '99+' : $unread ?></span><?php endif; ?>
          </a>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>

    <div class="sb-foot">
      <a class="sb-link" href="<?= h(url()) ?>" target="_blank" rel="noopener" data-tip="View website">
        <?= icon('public', 'sb-ico') ?><span class="sb-text">View website</span>
      </a>
      <form method="post" action="<?= h(admin_url('logout.php')) ?>">
        <?= csrf_field() ?>
        <button type="submit" class="sb-link" data-tip="Log out"><?= icon('logout', 'sb-ico') ?><span class="sb-text">Log out</span></button>
      </form>
    </div>
  </aside>
  <div class="sb-scrim" data-close-sidebar></div>

  <div class="main">
    <header class="topbar">
      <button type="button" class="tb-btn sb-open" id="sbOpen" aria-label="Open menu"><?= icon('menu') ?></button>
      <div class="tb-title">
        <h1><?= h($opt['heading'] ?? $title) ?></h1>
        <?php if (!empty($opt['desc'])): ?><p class="tb-desc"><?= h($opt['desc']) ?></p><?php endif; ?>
      </div>

      <div class="tb-actions">
        <div class="dd" data-dd>
          <button type="button" class="tb-btn tb-bell" aria-label="Notifications" aria-haspopup="true" aria-expanded="false" data-dd-btn>
            <?= icon('notifications') ?>
            <?php if ($unread > 0): ?><span class="dot"><?= $unread > 9 ? '9+' : $unread ?></span><?php endif; ?>
          </button>
          <div class="dd-menu dd-notify" role="menu">
            <div class="dd-head">
              <strong>Notifications</strong>
              <?php if ($unread > 0): ?>
                <form method="post" action="<?= h(admin_url('enquiries-read-all.php')) ?>">
                  <?= csrf_field() ?>
                  <button type="submit" class="link-btn">Mark all read</button>
                </form>
              <?php endif; ?>
            </div>
            <?php if (!$latest): ?>
              <div class="dd-empty"><?= icon('drafts') ?><span>No new enquiries</span></div>
            <?php else: foreach ($latest as $n): ?>
              <a class="dd-note" href="<?= h(admin_url('enquiry.php', ['id' => $n['id']])) ?>">
                <span class="dd-avatar"><?= h(mb_strtoupper(mb_substr($n['full_name'], 0, 1))) ?></span>
                <span class="dd-note-body">
                  <strong><?= h($n['full_name']) ?></strong>
                  <span><?= h(mb_strimwidth(preg_replace('/\s+/', ' ', $n['message']), 0, 70, '…')) ?></span>
                  <small><?= h(time_ago($n['created_at'])) ?></small>
                </span>
              </a>
            <?php endforeach; endif; ?>
            <a class="dd-foot" href="<?= h(admin_url('enquiries.php')) ?>">View all enquiries</a>
          </div>
        </div>

        <div class="dd" data-dd>
          <button type="button" class="tb-user" aria-haspopup="true" aria-expanded="false" data-dd-btn>
            <span class="avatar"><?= h(mb_strtoupper(mb_substr($name, 0, 1))) ?></span>
            <span class="tb-user-name"><?= h($name) ?></span>
            <?= icon('expand_more') ?>
          </button>
          <div class="dd-menu" role="menu">
            <div class="dd-who">
              <strong><?= h($name) ?></strong>
              <small>Last login <?= h(time_ago($_SESSION['admin_prev_login'] ?? null)) ?></small>
            </div>
            <a href="<?= h(admin_url('account.php')) ?>"><?= icon('manage_accounts') ?>Account settings</a>
            <a href="<?= h(admin_url('account-password.php')) ?>"><?= icon('key') ?>Change password</a>
            <a href="<?= h(admin_url('activity.php')) ?>"><?= icon('history') ?>Activity log</a>
            <form method="post" action="<?= h(admin_url('logout.php')) ?>">
              <?= csrf_field() ?>
              <button type="submit"><?= icon('logout') ?>Log out</button>
            </form>
          </div>
        </div>
      </div>
    </header>

    <main class="content">
      <?php $hasCrumbs = $active !== 'index.php'; ?>
      <?php if ($hasCrumbs || !empty($opt['actions'])): ?>
      <div class="ph">
        <?php if ($hasCrumbs): ?>
        <nav class="crumbs" aria-label="Breadcrumb">
          <a class="crumb crumb-home" href="<?= h(admin_url('index.php')) ?>" aria-label="Dashboard"><?= icon('space_dashboard') ?></a>
          <?= icon('chevron_right') ?>
          <?php foreach ($crumbs as $label => $href): ?>
            <?php if ($label === ($opt['crumb_title'] ?? $title)) continue; ?>
            <?php if ($href): ?><a class="crumb" href="<?= h($href) ?>"><?= h($label) ?></a><?php else: ?><span class="crumb"><?= h($label) ?></span><?php endif; ?>
            <?= icon('chevron_right') ?>
          <?php endforeach; ?>
          <span class="crumb crumb-cur" aria-current="page"><?= h($opt['crumb_title'] ?? $title) ?></span>
        </nav>
        <?php endif; ?>
        <?php if (!empty($opt['actions'])): ?><div class="page-actions"><?= $opt['actions'] ?></div><?php endif; ?>
      </div>
      <?php endif; ?>
      <?php foreach (take_flashes() as [$type, $msg]): ?>
        <div class="alert alert-<?= h($type) ?>" role="status">
          <?= icon($type === 'success' ? 'check_circle' : ($type === 'error' ? 'error' : 'info')) ?>
          <span><?= h($msg) ?></span>
          <button type="button" class="alert-x" aria-label="Dismiss" data-dismiss><?= icon('close') ?></button>
        </div>
      <?php endforeach; ?>
<?php
}

function admin_footer(): void {
    ?>
    </main>
  </div>
</div>

<!-- Delete confirmation (filled by admin.js) -->
<div class="modal" id="confirmModal" role="dialog" aria-modal="true" aria-labelledby="confirmTitle" hidden>
  <div class="modal-card">
    <div class="modal-ico"><?= icon('delete') ?></div>
    <h2 id="confirmTitle">Delete this item?</h2>
    <p id="confirmText"></p>
    <p class="modal-warn" id="confirmWarn" hidden></p>
    <form method="post" id="confirmForm">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="confirmId">
      <div class="modal-actions">
        <button type="button" class="btn btn-ghost" data-close-modal>Cancel</button>
        <button type="submit" class="btn btn-danger">Yes, delete</button>
      </div>
    </form>
  </div>
</div>

<!-- Unsaved changes (admin.js shows it when leaving a changed form through a link or button) -->
<div class="modal" id="leaveModal" role="dialog" aria-modal="true" aria-labelledby="leaveTitle" hidden>
  <div class="modal-card">
    <div class="modal-ico modal-ico-warn"><?= icon('warning') ?></div>
    <h2 id="leaveTitle">Leave without saving?</h2>
    <p>You changed this page but haven’t saved it. If you leave now, your changes will be lost.</p>
    <div class="modal-actions">
      <button type="button" class="btn btn-ghost danger" data-leave-go>Leave without saving</button>
      <button type="button" class="btn btn-primary" data-leave-stay>Stay and save</button>
    </div>
  </div>
</div>
</body>
</html>
<?php
}

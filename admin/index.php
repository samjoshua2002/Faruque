<?php
// Dashboard: what needs attention, the inbox, a map of the website's content, recent changes
require __DIR__ . '/../includes/admin/boot.php';

$db = db();
$count = fn(string $sql) => (int)$db->query($sql)->fetchColumn();

/* ---- Content map: one row per part of the website. "Hidden" = saved but switched off, so visitors do not see it ---- */
$shown  = fn(string $t) => $count("SELECT COUNT(*) FROM $t WHERE is_active = 1");
$hidden = fn(string $t) => $count("SELECT COUNT(*) FROM $t WHERE is_active = 0");
$alumniN = $count('SELECT COUNT(*) FROM alumni');
$content = [
    // name, on website, hidden, what it is, icon, list page, add page, button
    ['Publications',   $shown('publications'),   $hidden('publications'),   'Papers on the Publications page',                     'menu_book', 'publications.php',   'publications-edit.php',   'Add'],
    ['Research team',  $shown('team_members'),   $hidden('team_members'),   'People on the Research Team page (alumni: ' . $alumniN . ', listed separately)', 'groups', 'team.php', 'team-edit.php', 'Add'],
    ['Projects',       $shown('projects'),       $hidden('projects'),       'Projects and funding, in ' . $count('SELECT COUNT(*) FROM project_categories') . ' groups',     'work',      'projects.php',       'projects-edit.php',       'Add'],
    ['Courses',        $shown('courses'),        $hidden('courses'),        'Courses on the Teaching page',                       'school',    'courses.php',        'courses-edit.php',        'Add'],
    ['Research areas', $shown('research_areas'), $hidden('research_areas'), 'Cards on the home and Research pages',               'science',   'research-areas.php', 'research-areas-edit.php', 'Add'],
    ['Home page',      null, null, 'Banner, introduction and About the professor text', 'home', 'home-hero.php',    'home-hero.php',    'Edit'],
    ['Contact page',   null, null, 'Office, email, address, map and form texts',        'call', 'contact-page.php', 'contact-page.php', 'Edit'],
];
$pubHidden = (int)$content[0][2];

/* ---- Needs attention: only real, fixable things ---- */
$unread = unread_enquiries();
$brokenLinks = 0; $pages = nav_site_pages();
foreach (nav_all_rows() as $r) if (nav_kind((string)$r['url']) === 'page' && !isset($pages[nav_url_key((string)$r['url'])])) $brokenLinks++;
$noDetails = $count("SELECT COUNT(*) FROM team_members WHERE is_active = 1 AND (research_problem IS NULL OR research_problem = '')");

$enquiries = $db->query('SELECT id, full_name, email, message, is_read, created_at FROM contact_enquiries ORDER BY created_at DESC LIMIT 5')->fetchAll();
$enqTotal  = $count('SELECT COUNT(*) FROM contact_enquiries');
$activity  = $db->query('SELECT a.action, a.details, a.created_at, ad.username FROM admin_activity a LEFT JOIN admins ad ON ad.id = a.admin_id ORDER BY a.id DESC LIMIT 8')->fetchAll();
/* Recent changes as a day-grouped timeline: [icon, tone, verb, what] per entry */
$actMany = count(array_unique(array_column($activity, 'username'))) > 1;
$actView = function (array $a): array {
    $d = (string)$a['details'];
    if ($a['action'] === 'enquiry') {
        if (str_starts_with($d, 'exported')) return ['download', 'neutral', 'Exported', trim(substr($d, 8))];
        if (str_starts_with($d, 'deleted'))  return ['delete', 'bad', 'Deleted', trim(substr($d, 7))];
        if (preg_match('/^(\S+)\s+(.*)$/', $d, $m)) return ['mail', 'neutral', ucfirst($m[1]), $m[2]];
    }
    return match ($a['action']) {
        'created'  => ['add', 'ok', 'Added', $d],
        'updated'  => ['edit', 'ok', 'Updated', $d],
        'deleted'  => ['delete', 'bad', 'Deleted', $d],
        'login'    => ['login', 'neutral', 'Signed in', ''],
        'logout'   => ['logout', 'neutral', 'Signed out', ''],
        'password' => ['key', 'neutral', 'Changed', 'the password'],
        'account'  => ['manage_accounts', 'neutral', 'Updated', 'the account' . ($d !== '' ? ' (' . $d . ')' : '')],
        default    => ['history', 'neutral', '', $d],
    };
};
$actDay = function (string $ts): string {
    $d = date('Y-m-d', strtotime($ts));
    return $d === date('Y-m-d') ? 'Today' : ($d === date('Y-m-d', strtotime('-1 day')) ? 'Yesterday' : date('D j M', strtotime($ts)));
};
$admin     = current_admin();
$hour      = (int)date('G');
$greeting  = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');


/* ---- Numbers behind the charts ---- */
$days = function (string $sql): array {          // last 30 days, oldest first, zeros filled in
    $raw = db()->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
    $out = [];
    for ($i = 29; $i >= 0; $i--) $out[] = (int)($raw[date('Y-m-d', strtotime("-$i day"))] ?? 0);
    return $out;
};
$enqDays = $days('SELECT DATE(created_at), COUNT(*) FROM contact_enquiries WHERE created_at >= CURDATE() - INTERVAL 29 DAY GROUP BY DATE(created_at)');
$actDays = $days('SELECT DATE(created_at), COUNT(*) FROM admin_activity WHERE created_at >= CURDATE() - INTERVAL 29 DAY GROUP BY DATE(created_at)');
$dayLabels = [];
for ($i = 29; $i >= 0; $i--) $dayLabels[] = date('j M', strtotime("-$i day"));
$enq30 = array_sum($enqDays); $act30 = array_sum($actDays);
/* Activity heatmap: last 26 weeks, Monday-aligned, up to today */
$heatStart = strtotime('monday this week') - 25 * 7 * 86400;
$heatDays  = (int)floor((strtotime('today') - $heatStart) / 86400) + 1;
$hq = fn(string $t) => $db->query("SELECT DATE(created_at), COUNT(*) FROM $t WHERE created_at >= '" . date('Y-m-d', $heatStart) . "' GROUP BY DATE(created_at)")->fetchAll(PDO::FETCH_KEY_PAIR);
$hEd = $hq('admin_activity'); $hEn = $hq('contact_enquiries');
$heat = ['start' => date('Y-m-d', $heatStart), 'edits' => [], 'enq' => []];
for ($i = 0; $i < $heatDays; $i++) {
    $d = date('Y-m-d', $heatStart + $i * 86400);
    $heat['edits'][] = (int)($hEd[$d] ?? 0);
    $heat['enq'][]   = (int)($hEn[$d] ?? 0);
}

$byYear = $db->query('SELECT year, COUNT(*) FROM publications WHERE is_active = 1 AND year IS NOT NULL GROUP BY year')->fetchAll(PDO::FETCH_KEY_PAIR);
$lastY  = max((int)date('Y'), $byYear ? (int)max(array_keys($byYear)) : 0);
$firstY = $byYear ? min((int)min(array_keys($byYear)), $lastY - 4) : $lastY - 4;
$pubYears = []; $pubVals = [];
for ($y = $firstY; $y <= $lastY; $y++) { $pubYears[] = (string)$y; $pubVals[] = (int)($byYear[$y] ?? 0); }
$pubTotal = (int)$content[0][1];
$pubHiddenByYear = []; $pubDetail = [];
$venueBy = []; $hidBy = [];
foreach ($db->query('SELECT year, venue, is_active FROM publications WHERE year IS NOT NULL')->fetchAll() as $r) {
    $y = (int)$r['year'];
    if (!$r['is_active']) { $hidBy[$y] = ($hidBy[$y] ?? 0) + 1; continue; }
    $v = trim(preg_replace('/[\s,]+\d.*$/u', '', (string)$r['venue']), " ,.;");
    if ($v === '') $v = 'Journal not recorded';
    $venueBy[$y][$v] = ($venueBy[$y][$v] ?? 0) + 1;
}
foreach ($pubYears as $i => $yy) {
    $y = (int)$yy; $v = $venueBy[$y] ?? []; arsort($v);
    $pubHiddenByYear[$i] = (int)($hidBy[$y] ?? 0);
    $pubDetail[] = ['y' => $yy, 'n' => $pubVals[$i], 'off' => $pubHiddenByYear[$i], 'v' => array_map(fn($k, $n) => [$k, $n], array_slice(array_keys($v), 0, 4), array_slice(array_values($v), 0, 4))];
}
$yearsWithData = count(array_filter($pubVals));
$pubAvg  = $yearsWithData ? number_format(array_sum($pubVals) / $yearsWithData, 1) : '0';
$bestI   = $pubVals ? array_search(max($pubVals), $pubVals) : 0;
$pubBest = $pubVals ? $pubYears[$bestI] . ' (' . $pubVals[$bestI] . ')' : '–';
$pubNoYear = $count('SELECT COUNT(*) FROM publications WHERE is_active = 1 AND year IS NULL');
$pubSum = array_sum($pubVals);
$pubThisYear = (int)($byYear[$lastY] ?? 0);

$roles = ['postdoc' => 'Post-doctoral', 'phd' => 'Ph.D.', 'ms' => 'M.S.'];
$roleN = $db->query("SELECT category, COUNT(*) FROM team_members WHERE is_active = 1 GROUP BY category")->fetchAll(PDO::FETCH_KEY_PAIR);
$teamRows = [];
foreach ($roles as $k => $lbl) if (!empty($roleN[$k])) $teamRows[] = [$lbl, (int)$roleN[$k]];
$teamTotal = array_sum(array_column($teamRows, 1));
$people = $db->query("SELECT name, category FROM team_members WHERE is_active = 1 ORDER BY sort_order, id")->fetchAll();
$projRows = [];
foreach ($db->query('SELECT c.title, COUNT(p.id) FROM project_categories c LEFT JOIN projects p ON p.category_id = c.id AND p.is_active = 1 GROUP BY c.id ORDER BY c.sort_order, c.id')->fetchAll(PDO::FETCH_NUM) as [$t, $n]) $projRows[] = [$t, (int)$n];
$projTotal = array_sum(array_column($projRows, 1));

$recentPubs = $db->query('SELECT id, title, venue, year, is_active FROM publications ORDER BY id DESC LIMIT 14')->fetchAll();
$hiddenPubs = $db->query('SELECT id, title, venue, year, is_active FROM publications WHERE is_active = 0 ORDER BY id DESC LIMIT 14')->fetchAll();

/* ---- Status tiles: one glance at what is fine and what is not ---- */
$tiles = [
    ['mail', 'Unread enquiries', (string)$unread, $unread ? 'warn' : 'ok', $unread ? 'Reply needed' : 'All read', 'enquiries.php'],
    ['link', 'Menu links', $brokenLinks ? $brokenLinks . ' broken' : 'All working', $brokenLinks ? 'bad' : 'ok', $brokenLinks ? 'Fix links' : 'Good', 'navigation.php'],
    ['visibility_off', 'Hidden publications', (string)$pubHidden, $pubHidden ? 'warn' : 'ok', $pubHidden ? 'Not on website' : 'None hidden', 'publications.php'],
    ['person', 'Team without details', (string)$noDetails, $noDetails ? 'warn' : 'ok', $noDetails ? 'Pop-up is empty' : 'All filled in', 'team.php'],
];

$dash = [
    'pubs' => ['years' => $pubDetail, 'total' => $pubTotal, 'inRange' => $pubSum],
    'act'  => ['labels' => $dayLabels, 'enq' => $enqDays, 'edits' => $actDays],
    'team' => $teamRows, 'proj' => $projRows,
    'roles' => array_values($roles),
    'heat' => $heat,
    'people' => array_map(fn($p) => ['n' => $p['name'], 'r' => array_search($p['category'], array_keys($roles))], $people),
];

/* ---- Reference-style dashboard: KPIs with a comparison, the publishing flow, website health ---- */
$prevDays = function (string $t): int {          // the 30 days before the last 30
    return (int)db()->query("SELECT COUNT(*) FROM $t WHERE created_at >= CURDATE() - INTERVAL 59 DAY AND created_at < CURDATE() - INTERVAL 29 DAY")->fetchColumn();
};
$enqPrev = $prevDays('contact_enquiries'); $actPrev = $prevDays('admin_activity');
$pubPrevYear = (int)($byYear[$lastY - 1] ?? 0);
$delta = function (int $now, int $was): array {   // [text, tone]
    if ($was === 0) return [$now ? 'new' : '0', $now ? 'up' : 'flat'];
    $p = (int)round(($now - $was) / $was * 100);
    return [($p > 0 ? '+' : '') . $p . '%', $p > 0 ? 'up' : ($p < 0 ? 'down' : 'flat')];
};
$kpis = [
    ['Publications in ' . $lastY, $pubThisYear, 'papers', $delta($pubThisYear, $pubPrevYear), 'vs ' . $pubPrevYear . ' in ' . ($lastY - 1), array_slice($pubVals, -10), 'publications.php'],
    ['Edits, last 30 days', $act30, 'saved', $delta($act30, $actPrev), 'vs ' . $actPrev . ' the month before', $actDays, 'activity.php'],
    ['Enquiries, last 30 days', $enq30, 'received', $delta($enq30, $enqPrev), 'vs ' . $enqPrev . ' the month before', $enqDays, 'enquiries.php'],
    ['People on the team', $teamTotal, 'members', [$alumniN . ' alumni', 'flat'], 'listed separately', null, 'team.php'],
];
$saved   = $count('SELECT COUNT(*) FROM publications');
$fVis    = $pubTotal;
$fVenue  = $count("SELECT COUNT(*) FROM publications WHERE is_active = 1 AND venue IS NOT NULL AND venue <> ''");
$fYear   = $count("SELECT COUNT(*) FROM publications WHERE is_active = 1 AND venue IS NOT NULL AND venue <> '' AND year IS NOT NULL");
$fLink   = $count("SELECT COUNT(*) FROM publications WHERE is_active = 1 AND venue IS NOT NULL AND venue <> '' AND year IS NOT NULL AND url IS NOT NULL AND url <> ''");
$flow = [['Saved', $saved], ['On website', $fVis], ['Has journal', $fVenue], ['Has year', $fYear], ['Has link', $fLink]];
$dupN = count(pub_duplicate_titles());
$health = [
    // name, detail, value, ok?, link
    ['Unread enquiries', 'Messages from the Contact page', $unread, $unread === 0, 'enquiries.php', 'mail'],
    ['Broken menu links', 'Menu entries pointing to a missing page', $brokenLinks, $brokenLinks === 0, 'navigation.php', 'link_off'],
    ['Possible duplicates', 'Publications with the same title', $dupN, $dupN === 0, 'publications.php?x_check=dup', 'content_copy'],
    ['Without a year', 'Listed last on the Publications page', $pubNoYear, $pubNoYear === 0, 'publications.php?x_status=1&x_check=noyear', 'event'],
    ['Team without details', 'Their Learn More pop-up is empty', $noDetails, $noDetails === 0, 'team.php', 'badge'],
    ['Hidden publications', 'Switched off on purpose? Worth a look now and then', $pubHidden, null, 'publications.php?x_status=0', 'visibility_off'],
];
$healthBad = count(array_filter($health, fn($r) => $r[3] === false));
$healthChecks = count(array_filter($health, fn($r) => $r[3] !== null));
usort($health, fn($a, $b) => [($a[3] === false ? 0 : ($a[3] === null ? 1 : 2)), -$a[2]] <=> [($b[3] === false ? 0 : ($b[3] === null ? 1 : 2)), -$b[2]]);
/* Funnels for staff: how far each kind of item gets towards "complete", and where to fix the rest.
   Each stage: [label, count, where to fix the ones that drop out here]. */
$has = fn($v) => trim((string)$v) !== '';
/* Walk rows through the checks in order; whoever fails a check drops out there. */
$funnel = function (array $rows, string $first, array $checks, string $edit, string $nameKey) {
    $st = [[$first, count($rows), null, []]];
    foreach ($checks as [$label, $ok, $fix, $list]) {
        $out = array_values(array_filter($rows, fn($r) => !$ok($r)));
        $rows = array_values(array_filter($rows, $ok));
        $st[] = [$label, count($rows), $list, array_map(fn($r) => [mb_strimwidth((string)$r[$nameKey], 0, 60, '…'), admin_url($edit, ['id' => $r['id']]), $fix], array_slice($out, 0, 4))];
    }
    return $st;
};
$teamF = db()->query('SELECT id, name, photo, research_area, research_problem FROM team_members WHERE is_active = 1 ORDER BY sort_order')->fetchAll();
$projF = db()->query('SELECT id, title, duration, sponsor, amount FROM projects WHERE is_active = 1 ORDER BY sort_order')->fetchAll();
$pubF  = db()->query('SELECT id, title, venue, year, url FROM publications WHERE is_active = 1 ORDER BY sort_order')->fetchAll();
$enqF  = db()->query('SELECT id, full_name, is_read, admin_note FROM contact_enquiries ORDER BY created_at DESC')->fetchAll();
$funnels = [
    'team' => ['Team', 'From on the team to a full Learn More pop-up', 'Complete means a photo, a research area and a research summary.',
        $funnel($teamF, 'On the team', [
            ['Photo', fn($r) => $has($r['photo']) && is_file(__DIR__ . '/../' . ltrim((string)$r['photo'], '/')), 'add a photo', admin_url('team.php')],
            ['Area', fn($r) => $has($r['research_area']), 'add a research area', admin_url('team.php')],
            ['Summary', fn($r) => $has($r['research_problem']), 'add a research summary', admin_url('team.php')],
        ], 'team-edit.php', 'name')],
    'proj' => ['Projects', 'From on the website to fully described', 'Complete means a duration, a sponsor and an amount.',
        $funnel($projF, 'On website', [
            ['Duration', fn($r) => $has($r['duration']), 'add the duration', admin_url('projects.php')],
            ['Sponsor', fn($r) => $has($r['sponsor']), 'add the sponsor', admin_url('projects.php')],
            ['Amount', fn($r) => $has($r['amount']), 'add the amount', admin_url('projects.php')],
        ], 'projects-edit.php', 'title')],
    'pubs' => ['Publications', 'From on the website to fully cited', 'Complete means a journal, a year and a link. Hidden ones are left out.',
        $funnel($pubF, 'On website', [
            ['Journal', fn($r) => $has($r['venue']), 'add the journal', admin_url('publications.php', ['x_status' => '1', 'x_check' => 'novenue'])],
            ['Year', fn($r) => $has($r['year']), 'add the year', admin_url('publications.php', ['x_status' => '1', 'x_check' => 'noyear'])],
            ['Link', fn($r) => $has($r['url']), 'add a link', admin_url('publications.php', ['x_status' => '1', 'x_check' => 'nolink'])],
        ], 'publications-edit.php', 'title')],
    'enq' => ['Enquiries', 'From received to followed up', 'Followed up means it was opened and a note was added to it.',
        $funnel($enqF, 'Received', [
            ['Opened', fn($r) => (int)$r['is_read'] === 1, 'open and read it', admin_url('enquiries.php', ['tab' => 'unread'])],
            ['Noted', fn($r) => $has($r['admin_note']), 'add a follow-up note', admin_url('enquiries.php')],
        ], 'enquiry.php', 'full_name')],
];
$fPct = function (array $st): int { return $st[0][1] ? (int)round(end($st)[1] / $st[0][1] * 100) : 100; };
$dash['funnels'] = array_map(fn($fn) => ['title' => $fn[0], 'sub' => $fn[1], 'foot' => $fn[2], 'pct' => $fPct($fn[3]),
    'st' => $fn[3]], $funnels);
$dash['pubs']['avg'] = $yearsWithData ? round(array_sum($pubVals) / $yearsWithData, 1) : 0;
$pubRow = function (array $p, bool $badge = true): string {
    $meta = trim(($p['venue'] ?? '') . ($p['year'] ? ' · ' . $p['year'] : ''), ' ·');
    return '<li><a class="pl-t" href="' . h(admin_url('publications-edit.php', ['id' => $p['id']])) . '"><strong>' . h((string)$p['title']) . '</strong><small>' . h($meta !== '' ? $meta : 'No journal or year yet') . '</small></a>'
        . ($badge ? '<span class="bdg ' . ($p['is_active'] ? 'bdg-ok' : 'bdg-off') . '">' . ($p['is_active'] ? 'On website' : 'Hidden') . '</span>' : '') . '</li>';
};
$swatches = fn(int $n) => $n; // legend swatch classes c0..c4 carry the colours (read by dashboard.js)

admin_header('Dashboard', [
    'heading' => $greeting . ', ' . ($admin['display_name'] !== '' ? $admin['display_name'] : $admin['username']),
    'desc'    => date('l, j F') . ' · here is how the website looks today',
]);
?>
<section class="kp-row" aria-label="Key numbers">
  <?php foreach ($kpis as $i => [$label, $val, $unit, [$dTxt, $dTone], $vs, $series, $href]): ?>
    <a class="kp<?= $i === 1 ? ' kp-dark kp-mid' : '' ?>" href="<?= h(admin_url($href)) ?>">
      <span class="kp-top"><span class="kp-l"><?= h($label) ?></span><span class="chg chg-<?= h($dTone) ?>"><?php if ($dTone !== 'flat'): ?><span class="ms" aria-hidden="true"><?= $dTone === 'up' ? 'arrow_upward' : 'arrow_downward' ?></span><?php endif; ?><?= h($dTxt) ?></span></span>
      <span class="kp-n"><strong><?= (int)$val ?></strong><small><?= h($unit) ?></small></span>
      <span class="kp-vs"><?= h($vs) ?></span>
      <?php if ($series): ?><svg class="kp-spark" data-spark="<?= h(implode(',', $series)) ?>" aria-hidden="true"></svg><?php endif; ?>
    </a>
  <?php endforeach; ?>
</section>

<script type="application/json" id="dash-data"><?= json_encode($dash, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?></script>

<div class="sec-h"><h2>Publications</h2><span><?= $lastY ?> compared with the lab's yearly average</span></div>
<div class="dg dg-2-1">
  <section class="card dc" data-tabs id="pub-card">
    <div class="dc-top">
      <div>
        <h3 class="dc-title">Publications per year</h3>
        <div class="dc-big"><strong><?= $pubTotal ?></strong>
          <?php [$pd, $pt] = $delta($pubThisYear, $pubPrevYear); ?><span class="chg chg-<?= h($pt) ?>"><?php if ($pt !== 'flat'): ?><span class="ms" aria-hidden="true"><?= $pt === 'up' ? 'arrow_upward' : 'arrow_downward' ?></span><?php endif; ?><?= h($pd) ?></span>
          <span class="muted-s"><?= $pubThisYear ?> in <?= $lastY ?> vs <?= $pubPrevYear ?> in <?= $lastY - 1 ?></span>
        </div>
      </div>
      <div class="dc-right">
        <span class="lk"><i class="lk-solid"></i>Per year</span><span class="lk"><i class="lk-dash"></i>Average</span>
        <div class="tabs" role="tablist" aria-label="Years shown">
          <button type="button" role="tab" aria-selected="false" data-range="5">5Y</button>
          <button type="button" role="tab" class="is-on" aria-selected="true" data-range="10">10Y</button>
          <button type="button" role="tab" aria-selected="false" data-range="0">All</button>
        </div>
      </div>
    </div>
    <div class="lc" id="pub-line" role="img" aria-label="Publications per year with the yearly average"></div>
    <div class="yt-box" id="pub-table" aria-label="Publications per year as a table"></div>
  </section>

  <section class="card dc" id="flow-card">
    <div class="dc-top">
      <div><h3 class="dc-title">What is left to fill in</h3><p class="muted-s dc-sub" id="flow-sub"><?= h($funnels['team'][1]) ?></p></div>
      <span class="chg chg-up" id="flow-pct"><?= $fPct($funnels['team'][3]) ?>% complete</span>
    </div>
    <div class="tabs tabs-sm flow-tabs" role="tablist" aria-label="Which content">
      <?php $fi = 0; foreach ($funnels as $k => $fn): ?>
        <button type="button" role="tab" class="<?= $fi ? '' : 'is-on' ?>" aria-selected="<?= $fi++ ? 'false' : 'true' ?>" data-funnel="<?= h($k) ?>"><?= h($fn[0]) ?></button>
      <?php endforeach; ?>
    </div>
    <div class="flow" id="flow" role="img" aria-label="<?= h(implode(', ', array_map(fn($x) => $x[0] . ' ' . $x[1], $funnels['team'][3]))) ?>"></div>
    <ul class="flow-todo" id="flow-todo" aria-label="Items to fill in"></ul>
    <p class="dc-foot" id="flow-foot"><?= h($funnels['team'][2]) ?></p>
  </section>
</div>

<div class="sec-h"><h2>Activity &amp; health</h2><span><?= (int)$teamTotal ?> people · <?= (int)$projTotal ?> projects · <?= $healthBad ? $healthBad . ' things to look at' : 'all good' ?></span></div>
<div class="dg dg-3e">
  <section class="card dc" data-tabs id="wk-card">
    <div class="dc-top">
      <div><h3 class="dc-title">Edits by weekday</h3><div class="dc-big"><strong data-wk-total>0</strong><span class="muted-s">in 26 weeks</span></div></div>
      <div class="tabs" role="tablist" aria-label="What to count">
        <button type="button" role="tab" class="is-on" aria-selected="true" data-wk="edits">Edits</button>
        <button type="button" role="tab" aria-selected="false" data-wk="enq">Enquiries</button>
      </div>
    </div>
    <div class="wk" id="wk"></div>
    <p class="dc-foot" id="wk-note"></p>
  </section>

  <section class="card dc heat-card" id="heat">
    <div class="dc-top">
      <div><h3 class="dc-title">Activity</h3><p class="muted-s dc-sub">Last 26 weeks</p></div>
      <div class="tabs" role="tablist" aria-label="View">
        <button type="button" role="tab" class="is-on" aria-selected="true" data-view="grid">Grid</button>
        <button type="button" role="tab" aria-selected="false" data-view="3d">3D</button>
      </div>
    </div>
    <ul class="heat-mini">
      <li><strong data-h="total">0</strong><small>edits</small></li>
      <li><strong data-h="busy">0</strong><small>busiest day <span data-h="busyd"></span></small></li>
      <li><strong data-h="long">0</strong><small>day streak</small></li>
    </ul>
    <div class="heat-stage" id="heat-stage" role="img" aria-label="Daily edits over the last 26 weeks"></div>
    <div class="heat-foot">
      <span class="heat-read" data-h="read">Mon – Sun, top to bottom</span>
      <span class="heat-key" aria-hidden="true">Less <i class="hk0"></i><i class="hk1"></i><i class="hk2"></i><i class="hk3"></i><i class="hk4"></i> More</span>
    </div>
  </section>

  <section class="card dc hx">
    <?php $pass = $healthChecks - $healthBad; $circ = 2 * M_PI * 15; ?>
    <h3 class="dc-title">Website health</h3>
    <div class="hx-head">
      <svg class="hx-ring" viewBox="0 0 40 40" aria-hidden="true">
        <circle cx="20" cy="20" r="15" class="hx-ring-bg"/>
        <circle cx="20" cy="20" r="15" class="hx-ring-fg" stroke-dasharray="<?= round($circ * ($healthChecks ? $pass / $healthChecks : 1), 2) ?> <?= round($circ, 2) ?>"/>
      </svg>
      <div>
        <strong><?= $healthBad ? ($healthBad === 1 ? '1 thing to fix' : $healthBad . ' things to fix') : 'All good' ?></strong>
        <span><?= $pass ?> of <?= $healthChecks ?> checks pass</span>
      </div>
    </div>
    <ul class="hx-list">
      <?php foreach ($health as [$n, $d, $v, $ok, $href, $ico]): $cls = $ok === false ? 'is-bad' : ($ok === null ? 'is-info' : 'is-ok'); ?>
        <li class="<?= $cls ?>">
          <a href="<?= h(admin_url($href)) ?>" title="<?= h($d) ?>">
            <span class="hx-t"><?= h($n) ?></span>
            <?php if ($ok === false): ?><span class="hx-badge"><?= (int)$v ?></span>
            <?php elseif ($ok === null): ?><span class="hx-val"><?= (int)$v ?></span>
            <?php else: ?><span class="hx-val">None</span><?php endif; ?>
            <?= icon('chevron_right', 'hx-go') ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
</div>

<div class="sec-h"><h2>Latest</h2><span>New publications, messages and changes</span></div>
<div class="dg dg-latest">
  <section class="card dc" data-tabs>
    <div class="dc-top">
      <h3 class="dc-title">Publications</h3>
      <div class="tabs" role="tablist" aria-label="Which publications">
        <button type="button" role="tab" class="is-on" aria-selected="true" data-panel="recent">Latest added</button>
        <button type="button" role="tab" aria-selected="false" data-panel="hidden">Hidden<?= $pubHidden ? ' (' . $pubHidden . ')' : '' ?></button>
      </div>
    </div>
    <?php /* the list fills the card's height; rows that do not fit are hidden by dashboard.js, which also updates the count */ ?>
    <div class="pl-fit" data-pane="recent" data-total="<?= (int)$saved ?>">
      <ul class="pl"><?php foreach ($recentPubs as $p) echo $pubRow($p); ?></ul>
    </div>
    <div class="pl-fit" data-pane="hidden" data-total="<?= (int)$pubHidden ?>" hidden>
      <?php if ($hiddenPubs): ?>
        <ul class="pl"><?php foreach ($hiddenPubs as $p) echo $pubRow($p, false); ?></ul>
      <?php else: ?><p class="dc-foot">Nothing is hidden. Every saved publication is on the website.</p><?php endif; ?>
    </div>
    <div class="pl-foot">
      <a class="dc-all" href="<?= h(admin_url('publications.php')) ?>">Manage all publications <?= icon('chevron_right') ?></a>
      <span class="pl-count" aria-live="polite"></span>
    </div>
  </section>

  <div class="dg-stack">
  <section class="card dc">
    <div class="dc-top">
      <h3 class="dc-title">Enquiries<?php if ($unread): ?> <span class="dx-count"><?= (int)$unread ?> unread</span><?php endif; ?></h3>
      <a class="link" href="<?= h(admin_url('enquiries.php')) ?>">View all<?= $enqTotal > count($enquiries) ? ' ' . $enqTotal : '' ?></a>
    </div>
    <?php if (!$enquiries): ?>
      <div class="empty small"><?= icon('drafts') ?><p>No enquiries yet. Messages sent from the Contact page appear here.</p></div>
    <?php else: ?>
      <ul class="dx-inbox dx-inbox-s">
        <?php foreach ($enquiries as $q): ?>
          <li class="<?= $q['is_read'] ? '' : 'is-unread' ?>">
            <a href="<?= h(admin_url('enquiry.php', ['id' => $q['id']])) ?>">
              <span class="dx-dot" aria-hidden="true"></span>
              <span class="dx-who"><strong><?= h($q['full_name']) ?></strong><small><?= h($q['email']) ?></small></span>
              <time><?= h(time_ago($q['created_at'])) ?></time>
              <span class="dx-msg"><?= h(mb_strimwidth(preg_replace('/\s+/', ' ', $q['message']), 0, 110, '…')) ?></span>
              <?php if (!$q['is_read']): ?><span class="sr-only">Unread</span><?php endif; ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>

  <section class="card dc">
    <div class="dc-top">
      <h3 class="dc-title">Recent changes</h3>
      <a class="link" href="<?= h(admin_url('activity.php')) ?>">View all</a>
    </div>
    <?php if (!$activity): ?>
      <p class="muted pad">Nothing yet. Changes made in this panel are listed here.</p>
    <?php else: ?>
      <ol class="rc">
        <?php $lastDay = null; foreach ($activity as $a): [$ico, $tone, $verb, $what] = $actView($a); $day = $actDay($a['created_at']); ?>
          <?php if ($day !== $lastDay): $lastDay = $day; ?><li class="rc-day"><?= h($day) ?></li><?php endif; ?>
          <li class="rc-i rc-<?= h($tone) ?>">
            <span class="rc-ico"><?= icon($ico) ?></span>
            <span class="rc-t"><?php if ($verb !== ''): ?><b><?= h($verb) ?></b> <?php endif; ?><?= h($what) ?><?php if ($actMany && $a['username']): ?><small> by <?= h($a['username']) ?></small><?php endif; ?></span>
            <time datetime="<?= h(date('c', strtotime($a['created_at']))) ?>" title="<?= h(time_ago($a['created_at'])) ?>"><?= h(date('H:i', strtotime($a['created_at']))) ?></time>
          </li>
        <?php endforeach; ?>
      </ol>
    <?php endif; ?>
  </section>
  </div>
</div>

<div class="sec-h"><h2>Website content</h2><span>What visitors can see, section by section</span></div>
<div class="dg">
  <section class="card">
    <p class="dx-legend"><b>On the website</b> means visitors can see it. <b>Hidden</b> means it is saved here but switched off, so visitors cannot see it. Switch items on or off with “Show on website” when you edit them.</p>
    <div class="dx-table-wrap">
    <table class="dx-table">
      <thead><tr><th scope="col">Section</th><th scope="col" class="num">On the website</th><th scope="col" class="num">Hidden</th><th scope="col"><span class="sr-only">Action</span></th></tr></thead>
      <tbody>
      <?php foreach ($content as [$name, $on, $off, $desc, $ico, $list, $add, $verb]): ?>
        <tr>
          <td>
            <a class="dx-c-main" href="<?= h(admin_url($list)) ?>">
              <?= icon($ico) ?>
              <span class="dx-c-text"><strong><?= h($name) ?></strong><small><?= h($desc) ?></small></span>
            </a>
          </td>
          <?php if ($on === null): ?>
            <td colspan="2" class="dx-always">Always shown</td>
          <?php else: ?>
            <td class="num dx-n"><?= (int)$on ?></td>
            <td class="num dx-h<?= $off ? ' has' : '' ?>"><?= $off ? '<a href="' . h(admin_url($list)) . '" title="See which ones are hidden">' . (int)$off . '</a>' : '<span aria-label="none">0</span>' ?></td>
          <?php endif; ?>
          <td class="act"><a class="btn btn-ghost btn-sm" href="<?= h(admin_url($add)) ?>" aria-label="<?= h($verb . ' ' . strtolower($name)) ?>"><?= icon($verb === 'Add' ? 'add' : 'edit') ?><?= h($verb) ?></a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </section>
</div>
<script src="<?= h(url('assets/js/dashboard.js')) ?>?v=<?= filemtime(__DIR__ . '/../assets/js/dashboard.js') ?>" defer></script>
<?php
admin_footer();

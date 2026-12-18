<?php
/*
| Menu Links: helpers for the page picker, the suggestion badges and the delete protection.
| The pages offered are the real files in pages/, so a new page shows up here by itself.
*/

/** Real pages of the site: ['pages/about.php' => 'About', ...] (only files that exist). */
function nav_site_pages(): array {
    static $pages = null;
    if ($pages !== null) return $pages;
    $names = ['team' => 'Research Team', 'projects' => 'Project and Funding'];   // the wording used in the menu
    $pages = [];
    foreach (glob(dirname(__DIR__, 2) . '/pages/*.php') ?: [] as $file) {
        $base = basename($file, '.php');
        if ($base[0] === '_') continue;
        $pages['pages/' . $base . '.php'] = $names[$base] ?? ucwords(str_replace(['-', '_'], ' ', $base));
    }
    asort($pages);
    return $pages;
}

/** 'page' for a page of this site, 'external' for http(s)/mailto/tel, '' when empty. */
function nav_kind(string $url): string {
    if ($url === '') return '';
    return preg_match('#^(https?://|mailto:|tel:)#i', $url) ? 'external' : 'page';
}

function nav_url_key(string $url): string {
    return strtolower(ltrim((string)strtok($url, '?#'), '/'));
}

function nav_all_rows(): array {
    static $rows = null;
    return $rows ??= db()->query('SELECT id, label, url, in_header, in_footer FROM nav_links ORDER BY sort_order, id')->fetchAll();
}

/** Why this link cannot be deleted, or null. The last link to a page stays; hide it with the switches instead. */
function nav_protect(array $row): ?string {
    if (nav_kind((string)$row['url']) !== 'page') return null;
    $key = nav_url_key((string)$row['url']);
    if (!isset(nav_site_pages()[$key])) return null;           // a broken link can always be removed
    foreach (nav_all_rows() as $r) {
        if ((int)$r['id'] !== (int)$row['id'] && nav_url_key((string)$r['url']) === $key) return null;
    }
    return 'This is the only link to this page. Turn off "Top menu" and "Footer" to hide it instead.';
}

/** Suggestion badges for one row: [[css class, text, tooltip], ...] */
function nav_badges(array $row): array {
    $out   = [];
    $url   = (string)$row['url'];
    $kind  = nav_kind($url);
    $key   = nav_url_key($url);
    $pages = nav_site_pages();

    if ($kind === 'page' && !isset($pages[$key])) {
        $out[] = ['pill-red', 'Page not found', 'No page exists at this address, so visitors see the 404 page. Fix the link or hide it.'];
    }
    if ($kind === 'external') $out[] = ['pill-soft', 'External link', 'Opens another website.'];

    if (!(int)$row['in_header'] && !(int)$row['in_footer']) {
        $out[] = ['pill-amber', 'Hidden everywhere', 'Not shown in the top menu or the footer.'];
    }
    if ($kind === 'page') {
        foreach (nav_all_rows() as $r) {
            if ((int)$r['id'] === (int)$row['id'] || nav_url_key((string)$r['url']) !== $key) continue;
            $clash = ((int)$row['in_header'] && (int)$r['in_header']) ? 'top menu' : (((int)$row['in_footer'] && (int)$r['in_footer']) ? 'footer' : '');
            if ($clash) { $out[] = ['pill-amber', 'Repeated in ' . $clash, 'Also listed as “' . $r['label'] . '” in the ' . $clash . '.']; break; }
        }
    }
    return $out;
}

/** Empty frames; admin.js fills them from the table so they follow dragging and the Yes/No switches. */
function nav_preview(): void {
    echo '<div class="mpv" data-menu-preview aria-label="Preview of the menus on the website">'
       . '<div class="mpv-row"><span class="mpv-tag">Top menu</span><nav class="mpv-top" data-mpv="top"></nav></div>'
       . '<div class="mpv-row"><span class="mpv-tag">Footer</span><nav class="mpv-foot" data-mpv="foot"></nav></div>'
       . '</div>';
}

/** Bar above the list: pages that exist but have no link yet, each with a one-click add. */
function nav_suggestions(): void {
    $linked = [];
    foreach (nav_all_rows() as $r) $linked[nav_url_key((string)$r['url'])] = true;
    $missing = array_diff_key(nav_site_pages(), $linked);
    if (!$missing) return;
    echo '<div class="suggest"><span class="suggest-title">' . icon('info') . 'Pages not in the menu yet</span>';
    foreach ($missing as $path => $label) {
        echo '<a class="suggest-chip" href="' . h(admin_url('navigation-edit.php', ['page' => $path])) . '">' . icon('add') . h($label) . '</a>';
    }
    echo '</div>';
}

/** The picker: the site's pages plus "another address". The real value lives in the (chunked) text input. */
function nav_render_picker(string $name, array $f, string $value, string $id): void {
    $selfId = (int)($f['self'] ?? 0);
    $pages  = nav_site_pages();
    $isPage = nav_kind($value) === 'page' && isset($pages[nav_url_key($value)]);
    ?>
    <div class="pagepick" data-pagepick>
      <select class="input" id="<?= h($id) ?>_pick" data-pagepick-select aria-label="Page">
        <option value="">— Choose a page —</option>
        <optgroup label="Pages of this site">
          <?php foreach ($pages as $path => $label): ?>
            <?php $used = nav_used_by($path, $selfId); ?>
            <option value="<?= h($path) ?>" data-label="<?= h($label) ?>" <?= $isPage && nav_url_key($value) === $path ? 'selected' : '' ?> <?= $used ? 'disabled' : '' ?>><?= h($label) ?> — <?= h($path) ?><?= $used ? ' (already in the menu)' : '' ?></option>
          <?php endforeach; ?>
        </optgroup>
        <option value="__custom" <?= $value !== '' && !$isPage ? 'selected' : '' ?>>Another address (a link to another website)…</option>
      </select>
      <input type="text" id="<?= h($id) ?>" class="input" data-chunk="<?= h($name) ?>" value="<?= h($value) ?>"
             inputmode="url" spellcheck="false" maxlength="<?= (int)($f['max'] ?? 255) ?>" placeholder="https://" aria-label="Link address"
             <?= $value !== '' && !$isPage ? '' : 'hidden' ?> <?= !empty($f['required']) ? 'required' : '' ?>>
      <?php if (nav_kind($value) === 'page' && !$isPage): ?>
        <div class="pagepick-warn"><?= icon('warning') ?>No page exists at “<?= h($value) ?>” yet, so visitors see the 404 page. Choose a real page above, or switch this link off in the top menu and footer until the page is built.</div>
      <?php endif; ?>
    </div>
    <?php
}

/** "Add" from a suggestion chip: ?page=pages/x.php pre-fills the form. */
function nav_prefill(): array {
    $p = nav_url_key((string)($_GET['page'] ?? ''));
    $pages = nav_site_pages();
    return isset($pages[$p]) ? ['url' => $p, 'label' => $pages[$p], 'in_header' => 1, 'in_footer' => 1] : [];
}

/** Name of the other menu entry that already links to this page, or null. */
function nav_used_by(string $url, int $selfId = 0): ?string {
    foreach (nav_all_rows() as $r) {
        if ((int)$r['id'] !== $selfId && nav_url_key((string)$r['url']) === nav_url_key($url)) return (string)$r['label'];
    }
    return null;
}

/** Server-side check: a real page of this site, or a full web address. $keep = the value already saved (left alone). */
function nav_check_url(string $v, string $keep = '', int $self = 0): ?string {
    if ($v === '' || $v === $keep) return null;
    if (nav_kind($v) === 'page' && ($other = nav_used_by($v, $self))) return '“' . $other . '” already uses this page. Edit that entry and tick Top menu or Footer there.';
    if (nav_kind($v) === 'external') return preg_match('#^(https://[^/\s]+|mailto:|tel:)#i', $v) ? null : 'Use a full https:// address.';
    return isset(nav_site_pages()[$v]) ? null : 'Choose a page from the list, or pick “Another address” for a website link.';
}

<?php
/*
| List / edit / delete pages for the modules in modules.php.
| Table and column names only ever come from modules.php, never from the request.
*/

function crud_row(array $m, int $id): ?array {
    $st = db()->prepare("SELECT * FROM `{$m['table']}` WHERE id = ?");
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function crud_item_label(array $m, array $row): string {
    $v = trim((string)($row[$m['label_field']] ?? ''));
    return $v === '' ? ucfirst($m['singular']) . ' #' . $row['id'] : mb_strimwidth($v, 0, 80, '…');
}

/* ======================= LIST ======================= */

function crud_list(string $key): void {
    $m       = admin_module($key);
    $fields  = $m['fields'];
    $q       = search_term();
    $filterF = $m['filter'] ?? null;
    $filterV = $filterF ? (string)($_GET['f'] ?? '') : '';
    $sortable = $m['sortable'] ?? true;
    $perPage = $sortable ? 1000 : ($m['per_page'] ?? 50);   // drag & drop needs the whole list on one page
    $page    = max(1, (int)($_GET['p'] ?? 1));

    $where = []; $args = [];
    if ($q !== '') {
        $like = '%' . addcslashes($q, '%_\\') . '%';
        $where[] = '(' . implode(' OR ', array_map(fn($c) => "`$c` LIKE ?", $m['search'])) . ')';
        foreach ($m['search'] as $_) $args[] = $like;
    }
    $filterOpts = $filterF ? field_select_options($fields[$filterF]) : [];
    if ($filterF && $filterV !== '' && array_key_exists($filterV, $filterOpts)) {
        $where[] = "`$filterF` = ?"; $args[] = $filterV;
    } else { $filterV = ''; }
    // Extra filters from the module ('facets'): each value is checked against its own option list; SQL only comes from modules.php
    $facetOpts = []; $facetV = [];
    foreach ($m['facets'] ?? [] as $k => $fc) {
        $facetOpts[$k] = isset($fc['options_sql']) ? db()->query($fc['options_sql'])->fetchAll(PDO::FETCH_KEY_PAIR) : $fc['options'];
        $v = (string)($_GET['x_' . $k] ?? '');
        if ($v === '' || !array_key_exists($v, $facetOpts[$k])) continue;
        $facetV[$k] = $v;
        if (isset($fc['where_map'])) $where[] = $fc['where_map'][$v];
        else { $where[] = $fc['where']; $args[] = $v; }
    }
    $filtered = $q !== '' || $filterV !== '' || $facetV;
    $sqlWhere = $where ? ' WHERE ' . implode(' AND ', $where) : '';

    $st = db()->prepare("SELECT COUNT(*) FROM `{$m['table']}`$sqlWhere");
    $st->execute($args);
    $total = (int)$st->fetchColumn();
    $pages = max(1, (int)ceil($total / $perPage));
    $page  = min($page, $pages);

    $st = db()->prepare("SELECT * FROM `{$m['table']}`$sqlWhere ORDER BY {$m['order']} LIMIT " . (int)$perPage . ' OFFSET ' . (int)(($page - 1) * $perPage));
    $st->execute($args);
    $rows = $st->fetchAll();

    $counts = [];
    if (isset($m['count'])) {
        $counts = db()->query("SELECT `{$m['count']['fk']}`, COUNT(*) FROM `{$m['count']['table']}` GROUP BY `{$m['count']['fk']}`")->fetchAll(PDO::FETCH_KEY_PAIR);
    }
    $selectLabels = [];
    foreach ($m['columns'] as $col => $_) {
        if (($fields[$col]['type'] ?? '') === 'select') $selectLabels[$col] = field_select_options($fields[$col]);
    }
    $all = (int)db()->query("SELECT COUNT(*) FROM `{$m['table']}`")->fetchColumn();
    $baseQ = array_filter(['q' => $q !== '' ? search_param($q) : null, 'f' => $filterV ?: null]);
    foreach ($facetV as $k => $v) $baseQ['x_' . $k] = $v;
    $canDrag = $sortable && $q === '' && $total > 1;

    // Rows split into groups (team category, course level, ...); one group when the module has no filter
    $groups = [];
    foreach ($rows as $r) {
        $g = $filterF ? (string)$r[$filterF] : '';
        $groups[$g][] = $r;
    }
    if ($filterF) unset($m['columns'][$filterF]);   // the group headings already say it
    $filterAll = 'All ' . preg_replace(['/y$/', '/(?<!s)$/'], ['ies', 's'], strtolower($filterF ? $fields[$filterF]['label'] : ''), 1);

    ob_start();
    if ($m['site'] !== ''): ?>
      <a class="btn btn-ghost" href="<?= h(url($m['site'])) ?>" target="_blank" rel="noopener"><?= icon('open_in_new') ?>View on site</a>
    <?php endif; ?>
    <a class="btn btn-primary" href="<?= h(admin_url($m['page'] . '-edit.php')) ?>"><?= icon('add') ?>Add <?= h($m['singular']) ?></a>
    <?php
    $actions = ob_get_clean();
    admin_header($m['title'], ['crumbs' => [ucfirst(menu_group_label($m['group'])) => null], 'desc' => $m['intro'], 'actions' => $actions]);
    ?>

    <div class="card">
      <form class="toolbar" method="get" action="<?= h(admin_url($m['page'] . '.php')) ?>" data-search-form>
        <div class="search">
          <?= icon('search') ?>
          <input type="search" class="input" placeholder="Search <?= h(strtolower($m['title'])) ?>…" value="<?= h($q) ?>" data-search-input aria-label="Search">
          <input type="hidden" name="q" value="<?= h($q !== '' ? search_param($q) : '') ?>" data-search-value>
        </div>
        <?php if ($filterF): ?>
          <select name="f" class="input input-auto" data-autosubmit aria-label="Filter">
            <option value=""><?= h($filterAll) ?></option>
            <?php foreach ($filterOpts as $k => $lbl): ?>
              <option value="<?= h($k) ?>" <?= (string)$k === $filterV ? 'selected' : '' ?>><?= h($lbl) ?></option>
            <?php endforeach; ?>
          </select>
        <?php endif; ?>
        <?php foreach ($m['facets'] ?? [] as $k => $fc): ?>
          <select name="x_<?= h($k) ?>" class="input input-auto" data-autosubmit aria-label="<?= h($fc['label']) ?>">
            <option value=""><?= h($fc['all']) ?></option>
            <?php foreach ($facetOpts[$k] as $ov => $ol): ?>
              <option value="<?= h($ov) ?>" <?= isset($facetV[$k]) && (string)$facetV[$k] === (string)$ov ? 'selected' : '' ?>><?= h($ol) ?></option>
            <?php endforeach; ?>
          </select>
        <?php endforeach; ?>
        <?php if ($filtered): ?><a class="link toolbar-clear" href="<?= h(admin_url($m['page'] . '.php')) ?>">Clear filters</a><?php endif; ?>
        <span class="toolbar-count"><?= $total === $all ? $all . ' total' : $total . ' of ' . $all ?></span>
      </form>
      <?php if (!empty($m['preview']) && $q === '') ($m['preview'])(); ?>   <?php /* a search shows only some rows, so the preview would be incomplete */ ?>
      <?php if (!empty($m['suggest'])) ($m['suggest'])(); ?>
      <?php if ($canDrag): ?>
        <div class="drag-hint"><?= icon('drag_indicator') ?>Drag rows by the handle to change the order on the website<?= $filterF ? ' (within each ' . h(strtolower($fields[$filterF]['label'])) . ')' : '' ?>. It saves automatically.</div>
      <?php elseif ($sortable && $q !== ''): ?>
        <div class="drag-hint muted-hint"><?= icon('info') ?>Clear the search to change the order by dragging.</div>
      <?php endif; ?>

      <?php if (!$rows): ?>
        <div class="empty">
          <?php $allGood = $filtered && ($_GET['x_check'] ?? '') !== '' && trim((string)($_GET['q'] ?? '')) === ''; ?>
          <?= icon($allGood ? 'check_circle' : ($filtered ? 'search' : 'inbox')) ?>
          <p><?= $allGood ? 'All done. Nothing needs fixing for this check.' : ($filtered ? 'Nothing matches. Try a different word or clear the filters.' : 'Nothing here yet.') ?></p>
          <?php if (!$filtered): ?><a class="btn btn-primary btn-sm" href="<?= h(admin_url($m['page'] . '-edit.php')) ?>"><?= icon('add') ?>Add the first <?= h($m['singular']) ?></a><?php endif; ?>
        </div>
      <?php else: ?>
        <div class="table-wrap">
          <table class="table<?= $canDrag ? ' is-sortable' : '' ?>">
            <thead>
              <tr>
                <?php if ($canDrag): ?><th class="col-drag"><span class="sr-only">Order</span></th><?php endif; ?>
                <?php foreach ($m['columns'] as $col => $label): ?><th class="col-<?= h(crud_col_class($col, $fields)) ?>"><?= h($label) ?></th><?php endforeach; ?>
                <th class="col-actions"><span class="sr-only">Actions</span></th>
              </tr>
            </thead>
            <?php foreach ($groups as $g => $groupRows): ?>
            <tbody <?= $canDrag ? 'data-sortable="' . h(admin_url($m['page'] . '-reorder.php')) . '" data-group="' . h($g) . '"' : '' ?>>
            <?php if ($filterF && !$filterV): ?>
              <tr class="group-row"><th colspan="<?= count($m['columns']) + ($canDrag ? 2 : 1) ?>"><?= h($filterOpts[$g] ?? $g) ?> <span class="group-n"><?= count($groupRows) ?></span></th></tr>
            <?php endif; ?>
            <?php foreach ($groupRows as $r): $editUrl = admin_url($m['page'] . '-edit.php', ['id' => $r['id']]); ?>
              <tr data-id="<?= (int)$r['id'] ?>">
                <?php if ($canDrag): ?>
                  <td class="col-drag"><button type="button" class="drag-handle" data-handle aria-label="Move <?= h(crud_item_label($m, $r)) ?>. Use the arrow keys to move up or down." title="Drag to reorder"><?= icon('drag_indicator') ?></button></td>
                <?php endif; ?>
                <?php foreach ($m['columns'] as $col => $label): ?>
                  <td class="col-<?= h(crud_col_class($col, $fields)) ?>" data-label="<?= h($label) ?>">
                    <?php crud_cell($col, $r, $fields, $selectLabels, $counts, $editUrl, $col === $m['label_field']);
                          if ($col === $m['label_field'] && !empty($m['badges'])) crud_badges(($m['badges'])($r)); ?>
                  </td>
                <?php endforeach; ?>
                <td class="col-actions">
                  <a class="icon-btn" href="<?= h($editUrl) ?>" title="Edit" aria-label="Edit"><?= icon('edit') ?></a>
                  <?php if ($why = crud_protected($m, $r)): ?>
                    <span class="icon-btn is-locked" title="<?= h($why) ?>" aria-label="<?= h($why) ?>" role="img"><?= icon('lock') ?></span>
                  <?php else: ?>
                  <button type="button" class="icon-btn danger" title="Delete" aria-label="Delete"
                    data-delete="<?= h(admin_url($m['page'] . '-delete.php')) ?>" data-id="<?= (int)$r['id'] ?>"
                    data-name="<?= h(crud_item_label($m, $r)) ?>" data-warn="<?= h($m['delete_warning'] ?? '') ?>"><?= icon('delete') ?></button>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
            <?php endforeach; ?>
          </table>
        </div>
        <?php pagination($m['page'] . '.php', $page, $pages, $baseQ); ?>
      <?php endif; ?>
    </div>
    <?php
    admin_footer();
}

/** Reason a row may not be deleted (module hook 'protect'), or null. */
function crud_protected(array $m, array $row): ?string {
    return !empty($m['protect']) ? ($m['protect'])($row) : null;
}

/** Small suggestion badges under a row's title: [[css class, text, tooltip], ...] */
function crud_badges(array $badges): void {
    if (!$badges) return;
    echo '<div class="badges">';
    foreach ($badges as [$cls, $text, $tip]) echo '<span class="pill pill-sm ' . h($cls) . '" title="' . h($tip) . '">' . h($text) . '</span>';
    echo '</div>';
}

function crud_col_class(string $col, array $fields): string {
    $t = $col === '_count' ? 'count' : ($fields[$col]['type'] ?? 'text');
    return in_array($t, ['image', 'toggle', 'number', 'count'], true) ? $t : ($col === 'year' ? 'number' : 'text');
}

function crud_cell(string $col, array $r, array $fields, array $selectLabels, array $counts, string $editUrl, bool $isLabel): void {
    if ($col === '_count') { echo (int)($counts[$r['id']] ?? 0); return; }
    $f = $fields[$col] ?? ['type' => 'text'];
    $v = $r[$col] ?? null;
    switch ($f['type']) {
        case 'image':
            $src = $v ? asset_if_exists($v) : null;
            echo $src ? '<img class="thumb" src="' . h($src) . '" alt="" loading="lazy">' : '<span class="thumb thumb-empty">' . icon('image') . '</span>';
            return;
        case 'toggle':
            if ($col === 'is_active') echo (int)$v ? '<span class="pill pill-green">Visible</span>' : '<span class="pill pill-grey">Hidden</span>';
            else echo (int)$v ? '<span class="pill pill-green">Yes</span>' : '<span class="pill pill-grey">No</span>';
            return;
        case 'select':
            echo '<span class="pill pill-soft">' . h($selectLabels[$col][$v] ?? $v) . '</span>';
            return;
        case 'sitepage':
        case 'url':
            if (!$v) { echo '<span class="muted">—</span>'; return; }
            echo '<a class="link-cell" href="' . h(url($v)) . '" target="_blank" rel="noopener noreferrer">' . h(mb_strimwidth($v, 0, 40, '…')) . '</a>';
            return;
    }
    $text = trim(preg_replace('/\s+/u', ' ', (string)$v));
    if ($text === '') { echo '<span class="muted">—</span>'; return; }
    $short = mb_strimwidth($text, 0, $isLabel ? 110 : 70, '…');
    echo $isLabel ? '<a class="cell-title" href="' . h($editUrl) . '">' . h($short) . '</a>' : h($short);
}

function pagination(string $page, int $current, int $pages, array $query): void {
    if ($pages <= 1) return;
    $link = fn($p) => admin_url($page, $query + ['p' => $p]);
    echo '<nav class="pager" aria-label="Pages">';
    echo $current > 1 ? '<a href="' . h($link($current - 1)) . '">‹ Prev</a>' : '<span class="off">‹ Prev</span>';
    $shown = [];
    for ($i = 1; $i <= $pages; $i++) {
        if ($i === 1 || $i === $pages || abs($i - $current) <= 1) $shown[] = $i;
    }
    $prev = 0;
    foreach ($shown as $i) {
        if ($i - $prev > 1) echo '<span class="gap">…</span>';
        echo $i === $current ? '<span class="cur" aria-current="page">' . $i . '</span>' : '<a href="' . h($link($i)) . '">' . $i . '</a>';
        $prev = $i;
    }
    echo $current < $pages ? '<a href="' . h($link($current + 1)) . '">Next ›</a>' : '<span class="off">Next ›</span>';
    echo '</nav>';
}

function menu_group_label(string $group): string {
    foreach (admin_menu() as $item) if (($item['group'] ?? '') === $group) return $item['label'];
    return $group;
}

/* ======================= CREATE / EDIT ======================= */

function crud_edit(string $key): void {
    $m      = admin_module($key);
    $fields = $m['fields'];
    $id     = (int)($_GET['id'] ?? 0);
    $row    = $id ? crud_row($m, $id) : null;
    if ($id && !$row) { flash('error', 'That ' . $m['singular'] . ' no longer exists.'); redirect($m['page'] . '.php'); }

    $values = $row ?? [];
    $errors = [];
    if (!$row && !empty($m['prefill']) && $_SERVER['REQUEST_METHOD'] !== 'POST') $values = ($m['prefill'])();
    foreach ($fields as $n => $f) if ($f['type'] === 'sitepage') { $fields[$n]['keep'] = (string)($row[$n] ?? ''); $fields[$n]['self'] = $id; }   // an existing value is left alone

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!csrf_ok()) {
            $errors['_form'] = 'Your session expired. Please submit the form again.';
        }
        [$values, $errors2] = read_fields($fields);
        $errors += $errors2;
        $new = []; $old = [];
        if (!$errors) {
            [$imgValues, $imgErrors, $new, $old] = read_images($fields, $row ?? []);
            $errors += $imgErrors;
            $values += $imgValues;
        }
        foreach ($fields as $n => $f) if ($f['type'] === 'image' && !array_key_exists($n, $values)) $values[$n] = $row[$n] ?? null;

        if (!$errors) {
            // Order is never typed in: new entries (or ones moved to another group) go to the end
            $groupF = $m['filter'] ?? null;
            if (!$row || ($groupF && (string)$row[$groupF] !== (string)$values[$groupF])) {
                $st = db()->prepare("SELECT COALESCE(MAX(sort_order), 0) + 1 FROM `{$m['table']}`" . ($groupF ? " WHERE `$groupF` = ?" : ''));
                $st->execute($groupF ? [$values[$groupF]] : []);
                $values['sort_order'] = (int)$st->fetchColumn();
            }
            $cols = array_keys($values);
            try {
                if ($row) {
                    $set = implode(', ', array_map(fn($c) => "`$c` = ?", $cols));
                    db()->prepare("UPDATE `{$m['table']}` SET $set WHERE id = ?")->execute([...array_values($values), $id]);
                } else {
                    $ph = implode(', ', array_fill(0, count($cols), '?'));
                    db()->prepare("INSERT INTO `{$m['table']}` (`" . implode('`, `', $cols) . "`) VALUES ($ph)")->execute(array_values($values));
                    $id = (int)db()->lastInsertId();
                }
            } catch (PDOException $e) {
                error_log('Admin save ' . $m['table'] . ': ' . $e->getMessage());
                foreach ($new as $p) delete_upload($p);
                $errors['_form'] = 'Could not save. Please try again.';
            }
            if (!$errors) {
                foreach ($old as $p) delete_upload($p);
                $label = crud_item_label($m, $values + ['id' => $id]);
                log_activity($row ? 'updated' : 'created', $m['title'] . ': ' . $label);
                flash('success', ucfirst($m['singular']) . ($row ? ' updated.' : ' added.'));
                if (isset($_POST['save_new'])) redirect($m['page'] . '-edit.php');
                redirect($m['page'] . '.php');
            }
        } else {
            foreach ($new as $p) delete_upload($p);
        }
        if ($errors && !isset($errors['_form'])) $errors['_form'] = 'Please fix the highlighted fields.';
    }

    $title = $row ? 'Edit ' . $m['singular'] : 'Add ' . $m['singular'];
    admin_header($title, ['crumbs' => [menu_group_label($m['group']) => null, $m['title'] => admin_url($m['page'] . '.php')],
        'desc' => $row ? 'Change the details below, then save.' : 'Fill in the details below, then save. You can switch it off later without deleting it.']);
    crud_form_markup($m, $fields, $values, $errors, $row);
    admin_footer();
}

function crud_form_markup(array $m, array $fields, array $values, array $errors, ?array $row): void {
    $hasImage = (bool)array_filter($fields, fn($f) => $f['type'] === 'image');
    ?>
    <?php if (!empty($errors['_form'])): ?>
      <div class="alert alert-error"><?= icon('error') ?><span><?= h($errors['_form']) ?></span></div>
    <?php endif; ?>

    <form class="card form-card" method="post" <?= $hasImage ? 'enctype="multipart/form-data"' : '' ?> data-chunk-form novalidate>
      <?= csrf_field() ?>
      <div class="form-grid">
        <?php foreach ($fields as $name => $f) render_field($name, $f, $values[$name] ?? null, $errors[$name] ?? null); ?>
      </div>
      <div class="form-foot">
        <div class="form-foot-left">
          <?php if ($row && ($why = crud_protected($m, $row))): ?>
            <span class="form-lock"><?= icon('lock') ?><?= h($why) ?></span>
          <?php elseif ($row): ?>
            <button type="button" class="btn btn-ghost danger" data-delete="<?= h(admin_url($m['page'] . '-delete.php')) ?>" data-id="<?= (int)$row['id'] ?>"
              data-name="<?= h(crud_item_label($m, $row)) ?>" data-warn="<?= h($m['delete_warning'] ?? '') ?>"><?= icon('delete') ?>Delete</button>
          <?php endif; ?>
        </div>
        <a class="btn btn-ghost" href="<?= h(admin_url($m['page'] . '.php')) ?>">Cancel</a>
        <?php if (!$row): ?><button type="submit" name="save_new" value="1" class="btn btn-ghost">Save &amp; add another</button><?php endif; ?>
        <button type="submit" class="btn btn-primary"><?= icon('save') ?><?= $row ? 'Save changes' : 'Add ' . h($m['singular']) ?></button>
      </div>
    </form>
    <?php
}

/* ======================= REORDER (drag & drop) ======================= */

/**
 * POST csrf + ids[] (one group, top to bottom). Writes sort_order 1..n. Answers JSON.
 * Every id must exist and belong to the same group, otherwise nothing changes.
 */
function crud_reorder(string $key): void {
    $m = admin_module($key);
    $reply = function (int $code, array $body) {
        while (ob_get_level() > 0) ob_end_clean();
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($body);
        exit;
    };
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') $reply(405, ['ok' => false, 'message' => 'POST only.']);
    if (!csrf_ok()) $reply(403, ['ok' => false, 'message' => 'Your session expired. Reload the page and try again.']);
    if (($m['sortable'] ?? true) === false) $reply(400, ['ok' => false, 'message' => 'This list cannot be reordered.']);

    $ids = array_values(array_unique(array_map('intval', (array)($_POST['ids'] ?? []))));
    if (!$ids || count($ids) > 1000 || in_array(0, $ids, true)) $reply(400, ['ok' => false, 'message' => 'Nothing to save.']);

    $groupF = $m['filter'] ?? null;
    $in = implode(',', array_fill(0, count($ids), '?'));
    $st = db()->prepare("SELECT id" . ($groupF ? ", `$groupF` AS g" : '') . " FROM `{$m['table']}` WHERE id IN ($in)");
    $st->execute($ids);
    $found = $st->fetchAll();
    if (count($found) !== count($ids) || ($groupF && count(array_unique(array_column($found, 'g'))) !== 1)) {
        $reply(409, ['ok' => false, 'message' => 'The list changed. Reload the page and try again.']);
    }

    db()->beginTransaction();
    $upd = db()->prepare("UPDATE `{$m['table']}` SET sort_order = ? WHERE id = ?");
    foreach ($ids as $i => $id) $upd->execute([$i + 1, $id]);
    db()->commit();
    log_activity('updated', $m['title'] . ': order changed');
    $reply(200, ['ok' => true, 'message' => 'Order saved.']);
}

/* ======================= DELETE ======================= */

function crud_delete(string $key): void {
    $m = admin_module($key);
    require_post_csrf($m['page'] . '.php');
    $row = crud_row($m, (int)($_POST['id'] ?? 0));
    if (!$row) { flash('error', 'That ' . $m['singular'] . ' was already deleted.'); redirect($m['page'] . '.php'); }

    if ($why = crud_protected($m, $row)) { flash('error', $why); redirect($m['page'] . '.php'); }

    // images of this row (and of rows removed with it) are deleted after the database change
    $files = [];
    foreach ($m['fields'] as $n => $f) if ($f['type'] === 'image' && !empty($row[$n])) $files[] = $row[$n];

    db()->prepare("DELETE FROM `{$m['table']}` WHERE id = ?")->execute([$row['id']]);
    foreach ($files as $p) {
        // keep a file another row still points at
        $inUse = false;
        foreach ($m['fields'] as $n => $f) {
            if ($f['type'] !== 'image') continue;
            $st = db()->prepare("SELECT COUNT(*) FROM `{$m['table']}` WHERE `$n` = ?");
            $st->execute([$p]);
            if ($st->fetchColumn() > 0) $inUse = true;
        }
        if (!$inUse) delete_upload($p);
    }
    log_activity('deleted', $m['title'] . ': ' . crud_item_label($m, $row));
    flash('success', ucfirst($m['singular']) . ' deleted.');
    redirect($m['page'] . '.php');
}

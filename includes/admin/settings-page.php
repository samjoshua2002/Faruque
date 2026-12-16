<?php
/*
| One-form pages that edit rows of the `settings` table (page headings, texts, images).
| Extra field type: 'tags' — one per line in the form, stored joined with "|".
*/

function settings_page(string $title, string $group, array $fields, array $opt = []): void {
    $stored = settings();
    $values = [];
    foreach ($fields as $k => $f) {
        $v = $stored[$k] ?? ($f['default'] ?? '');
        $values[$k] = ($f['type'] === 'tags') ? str_replace('|', "\n", $v) : $v;
    }
    $formFields = array_map(fn($f) => $f['type'] === 'tags'
        ? ['type' => 'textarea', 'rows' => $f['rows'] ?? 4] + $f + ['help' => 'One per line.']
        : $f, $fields);
    $errors = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!csrf_ok()) $errors['_form'] = 'Your session expired. Please submit the form again.';
        [$posted, $fieldErrors] = read_fields($formFields);
        $errors += $fieldErrors;
        $new = []; $old = [];
        if (!$errors) {
            [$imgValues, $imgErrors, $new, $old] = read_images($formFields, $stored);
            $errors += $imgErrors;
            $posted += $imgValues;
        }
        $values = $posted + $values;

        if (!$errors) {
            db()->beginTransaction();
            try {
                foreach ($fields as $k => $f) {
                    if (!array_key_exists($k, $posted)) continue;      // image left unchanged
                    $v = (string)($posted[$k] ?? '');
                    if ($f['type'] === 'tags') {
                        $v = implode('|', array_values(array_filter(array_map(fn($t) => trim(str_replace('|', '', $t)), explode("\n", $v)), 'strlen')));
                    }
                    if ($f['type'] === 'image' && $v === '' && isset($f['fallback'])) $v = $f['fallback'];
                    save_setting($k, $v);
                }
                db()->commit();
            } catch (Throwable $e) {
                db()->rollBack();
                error_log('Settings save: ' . $e->getMessage());
                foreach ($new as $p) delete_upload($p);
                $errors['_form'] = 'Could not save. Please try again.';
            }
            if (!$errors) {
                foreach ($old as $p) delete_upload($p);
                log_activity('updated', $title);
                flash('success', 'Changes saved.');
                redirect(basename($_SERVER['SCRIPT_NAME']));
            }
        } else {
            foreach ($new as $p) delete_upload($p);
        }
        if (!isset($errors['_form'])) $errors['_form'] = 'Please fix the highlighted fields.';
    }

    admin_header($title, ['crumbs' => [$opt['crumb'] ?? menu_group_label($group) => null]]);
    $hasImage = (bool)array_filter($fields, fn($f) => $f['type'] === 'image');
    ?>
    <div class="page-head">
      <p class="page-intro"><?= h($opt['intro'] ?? '') ?></p>
      <?php if (!empty($opt['site'])): ?>
        <div class="page-actions"><a class="btn btn-ghost" href="<?= h(url($opt['site'])) ?>" target="_blank" rel="noopener"><?= icon('open_in_new') ?>View on site</a></div>
      <?php endif; ?>
    </div>

    <?php if (!empty($errors['_form'])): ?>
      <div class="alert alert-error"><?= icon('error') ?><span><?= h($errors['_form']) ?></span></div>
    <?php endif; ?>

    <form class="card form-card" method="post" <?= $hasImage ? 'enctype="multipart/form-data"' : '' ?> data-chunk-form novalidate>
      <?= csrf_field() ?>
      <?php foreach ($opt['sections'] ?? ['' => array_keys($fields)] as $section => $keys): ?>
        <?php if ($section !== ''): ?><h2 class="form-section"><?= h($section) ?></h2><?php endif; ?>
        <div class="form-grid">
          <?php foreach ($keys as $k) render_field($k, $formFields[$k], $values[$k] ?? '', $errors[$k] ?? null); ?>
        </div>
      <?php endforeach; ?>
      <div class="form-foot">
        <div class="form-foot-left"></div>
        <button type="submit" class="btn btn-primary"><?= icon('save') ?>Save changes</button>
      </div>
    </form>
    <?php
    admin_footer();
}

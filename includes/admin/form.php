<?php
/*
| Form fields. Text-like fields carry data-chunk="<name>" and NO name attribute:
| admin.js turns their value into chunked Base64 on submit (WAF policy), so the
| raw text is never posted.
*/

function field_select_options(array $f): array {
    if (isset($f['options'])) return $f['options'];
    if (isset($f['options_sql'])) return db()->query($f['options_sql'])->fetchAll(PDO::FETCH_KEY_PAIR);
    return [];
}

function render_field(string $name, array $f, $value, ?string $error = null): void {
    $id    = 'f_' . $name;
    $type  = $f['type'];
    $req   = !empty($f['required']);
    $width = $f['width'] ?? 'full';
    $value = $value ?? ($f['default'] ?? '');
    ?>
    <div class="field field-<?= h($width) ?><?= $error ? ' has-error' : '' ?>" data-field="<?= h($name) ?>">
      <?php if ($type === 'toggle'): ?>
        <label class="switch">
          <input type="checkbox" name="<?= h($name) ?>" value="1" <?= (int)$value === 1 ? 'checked' : '' ?>>
          <span class="switch-ui" aria-hidden="true"></span>
          <span class="switch-label"><?= h($f['label']) ?></span>
        </label>
      <?php else: ?>
        <label class="label" id="<?= h($id) ?>_lbl" for="<?= h($id) ?>"><?= h($f['label']) ?><?= $req ? ' <span class="req" aria-hidden="true">*</span>' : '' ?></label>

        <?php if ($type === 'textarea' && !empty($f['format'])): ?>
          <?php /* What-you-see editor. admin.js keeps the hidden textarea (the posted, chunked value)
                   in the stored form: **bold**, *italic*, [text](url) — the admin never sees those marks. */ ?>
          <div class="fmt" data-fmt data-base="<?= h(BASE_URL) ?>">
            <div class="fmt-bar" role="toolbar" aria-label="Formatting">
              <button type="button" class="fmt-btn" data-fmt-cmd="bold" title="Bold (Ctrl+B)" aria-label="Bold"><?= icon('format_bold') ?></button>
              <button type="button" class="fmt-btn" data-fmt-cmd="italic" title="Italic (Ctrl+I)" aria-label="Italic"><?= icon('format_italic') ?></button>
              <button type="button" class="fmt-btn" data-fmt-cmd="link" title="Add or edit a link (Ctrl+K)" aria-label="Link"><?= icon('link') ?></button>
              <span class="fmt-hint">Select words, then press a button · Paste a web address on selected words to link them</span>
            </div>
            <div class="fmt-link" data-fmt-linkbox hidden>
              <input type="text" class="input" data-fmt-ltext placeholder="Text to show" aria-label="Link text" maxlength="300">
              <input type="text" class="input" data-fmt-lurl placeholder="Paste the web address, e.g. www.iitm.ac.in" aria-label="Link address" inputmode="url" spellcheck="false" maxlength="500">
              <div class="fmt-link-actions">
                <button type="button" class="btn btn-primary btn-sm" data-fmt-insert>Save link</button>
                <button type="button" class="btn btn-ghost btn-sm danger" data-fmt-unlink hidden>Remove link</button>
                <button type="button" class="btn btn-ghost btn-sm" data-fmt-cancel>Cancel</button>
              </div>
              <div class="fmt-link-err" data-fmt-lerr hidden></div>
            </div>
            <div class="fmt-editor" contenteditable="true" role="textbox" aria-multiline="true" aria-labelledby="<?= h($id) ?>_lbl" data-fmt-editor
                 style="min-height:<?= max(3, (int)($f['rows'] ?? 4)) * 26 ?>px"></div>
            <textarea id="<?= h($id) ?>" class="input fmt-source" data-chunk="<?= h($name) ?>" hidden
              <?= isset($f['max']) ? 'maxlength="' . (int)$f['max'] . '" data-count' : '' ?> <?= $req ? 'required' : '' ?>><?= h($value) ?></textarea>
          </div>
          <?php $f['help'] = 'Press Enter for a new paragraph.'; ?>

        <?php elseif ($type === 'textarea'): ?>
          <textarea id="<?= h($id) ?>" class="input" data-chunk="<?= h($name) ?>" rows="<?= (int)($f['rows'] ?? 4) ?>"
            <?= isset($f['max']) ? 'maxlength="' . (int)$f['max'] . '" data-count' : '' ?>
            <?= isset($f['placeholder']) ? 'placeholder="' . h($f['placeholder']) . '"' : '' ?> <?= $req ? 'required' : '' ?>><?= h($value) ?></textarea>

        <?php elseif ($type === 'select'): ?>
          <select id="<?= h($id) ?>" name="<?= h($name) ?>" class="input" <?= $req ? 'required' : '' ?>>
            <?php if (!$req || (string)$value === ''): ?><option value="">— Select —</option><?php endif; ?>
            <?php foreach (field_select_options($f) as $k => $lbl): ?>
              <option value="<?= h($k) ?>" <?= (string)$k === (string)$value ? 'selected' : '' ?>><?= h($lbl) ?></option>
            <?php endforeach; ?>
          </select>

        <?php elseif ($type === 'sitepage'): nav_render_picker($name, $f, (string)$value, $id); ?>

        <?php elseif ($type === 'number'): ?>
          <input type="number" id="<?= h($id) ?>" name="<?= h($name) ?>" class="input" value="<?= h($value) ?>"
            <?= isset($f['min']) ? 'min="' . (int)$f['min'] . '"' : 'min="0"' ?> <?= isset($f['max_value']) ? 'max="' . (int)$f['max_value'] . '"' : '' ?> <?= $req ? 'required' : '' ?>>

        <?php elseif ($type === 'image'):
            $src = $value ? asset_if_exists($value) : null; ?>
          <div class="img-field">
            <div class="img-preview<?= $src ? '' : ' empty' ?>" data-preview>
              <?php if ($src): ?><img src="<?= h($src) ?>" alt=""><?php else: ?><?= icon('image') ?><?php endif; ?>
            </div>
            <div class="img-controls">
              <label class="btn btn-ghost btn-sm file-btn">
                <?= icon('upload') ?><span><?= $src ? 'Replace image' : 'Choose image' ?></span>
                <input type="file" name="<?= h($name) ?>" accept="image/jpeg,image/png,image/webp" data-image-input <?= $req && !$src ? 'required' : '' ?>>
              </label>
              <span class="file-name" data-file-name>JPG, PNG or WEBP · up to 5 MB</span>
              <?php if ($src && !$req): ?>
                <label class="check"><input type="checkbox" name="remove_<?= h($name) ?>" value="1"> Remove image</label>
              <?php endif; ?>
            </div>
          </div>

        <?php else: /* text, url, email */ ?>
          <input type="text" id="<?= h($id) ?>" class="input" data-chunk="<?= h($name) ?>" value="<?= h($value) ?>"
            <?= $type === 'url' ? 'inputmode="url" spellcheck="false"' : '' ?> <?= $type === 'email' ? 'inputmode="email" spellcheck="false"' : '' ?>
            <?= isset($f['max']) ? 'maxlength="' . (int)$f['max'] . '"' : '' ?>
            <?= isset($f['placeholder']) ? 'placeholder="' . h($f['placeholder']) . '"' : '' ?> <?= $req ? 'required' : '' ?>>
        <?php endif; ?>

        <?php if ($error): ?><div class="field-error"><?= icon('error') ?><?= h($error) ?></div><?php endif; ?>
        <?php if (!empty($f['help'])): ?><div class="help"><?= h($f['help']) ?></div><?php endif; ?>
      <?php endif; ?>
    </div>
    <?php
}

/**
 * Reads and validates posted values for $fields. Images are NOT handled here.
 * Returns [$values, $errors].
 */
function read_fields(array $fields): array {
    $values = []; $errors = [];
    foreach ($fields as $name => $f) {
        $label = $f['label'];
        switch ($f['type']) {
            case 'image':
                continue 2;
            case 'toggle':
                $values[$name] = isset($_POST[$name]) ? 1 : 0;
                continue 2;
            case 'select':
                $v = (string)($_POST[$name] ?? '');
                $opts = field_select_options($f);
                if ($v !== '' && !array_key_exists($v, $opts)) { $errors[$name] = 'Please choose a valid option.'; }
                elseif ($v === '' && !empty($f['required'])) { $errors[$name] = $label . ' is required.'; }
                $values[$name] = $v === '' ? null : $v;
                continue 2;
            case 'number':
                $v = trim((string)($_POST[$name] ?? ''));
                if ($v === '') { $values[$name] = null; if (!empty($f['required'])) $errors[$name] = $label . ' is required.'; continue 2; }
                if (!preg_match('/^-?\d{1,9}$/', $v)) { $errors[$name] = $label . ' must be a whole number.'; $values[$name] = $v; continue 2; }
                $n = (int)$v;
                if (isset($f['min']) && $n < $f['min'] || isset($f['max_value']) && $n > $f['max_value']) {
                    $errors[$name] = $label . ' must be between ' . ($f['min'] ?? 0) . ' and ' . ($f['max_value'] ?? '∞') . '.';
                }
                $values[$name] = $n;
                continue 2;
            default:   // text, textarea, url, email
                $v = chunk_text($name);
                if ($f['type'] !== 'textarea') $v = preg_replace('/\s+/u', ' ', $v);
                $values[$name] = $v;
                if ($v === '') { if (!empty($f['required'])) $errors[$name] = $label . ' is required.'; continue 2; }
                if (isset($f['max']) && mb_strlen($v) > $f['max']) $errors[$name] = $label . ' must be ' . $f['max'] . ' characters or fewer.';
                elseif (!empty($f['format']) && ($bad = unsafe_format_links($v))) $errors[$name] = 'This link is not allowed: ' . $bad[0] . ' — use a full https:// address, mailto:, or a page of this site.';
                elseif ($f['type'] === 'url' && !link_is_safe($v)) $errors[$name] = 'Enter a page of this site (pages/about.php) or a full https:// link.';
                elseif ($f['type'] === 'sitepage' && ($bad = nav_check_url($v, (string)($f['keep'] ?? ''), (int)($f['self'] ?? 0)))) $errors[$name] = $bad;
                elseif ($f['type'] === 'email' && !filter_var($v, FILTER_VALIDATE_EMAIL)) $errors[$name] = 'Enter a valid email address.';
        }
    }
    return [$values, $errors];
}

/** Handles image fields: uploads new files, honours "remove". Returns [$values, $errors, $newFiles, $oldFilesToDelete]. */
function read_images(array $fields, array $current = []): array {
    $values = []; $errors = []; $new = []; $old = [];
    foreach ($fields as $name => $f) {
        if ($f['type'] !== 'image') continue;
        $up = upload_image($name, $f['dir'] ?? 'misc', $f['max_width'] ?? 1600);
        if (!$up['ok']) { $errors[$name] = $up['error']; continue; }
        if ($up['path']) {
            $values[$name] = $up['path']; $new[] = $up['path'];
            if (!empty($current[$name])) $old[] = $current[$name];
        } elseif (!empty($_POST['remove_' . $name]) && empty($f['required'])) {
            $values[$name] = null;
            if (!empty($current[$name])) $old[] = $current[$name];
        } elseif (!empty($f['required']) && empty($current[$name])) {
            $errors[$name] = $f['label'] . ' is required.';
        }
    }
    return [$values, $errors, $new, $old];
}

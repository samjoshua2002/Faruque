<?php
// Account: display name + username (username change needs the current password)
require __DIR__ . '/../includes/admin/boot.php';

$admin  = current_admin();
$values = ['display_name' => $admin['display_name'], 'username' => $admin['username']];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['display_name'] = mb_substr(preg_replace('/\s+/u', ' ', chunk_text('display_name')), 0, 100);
    $values['username']     = chunk_text('username');
    $password               = (string)chunk_raw('current_password');

    if (!csrf_ok()) $errors['_form'] = 'Your session expired. Please try again.';
    elseif (!preg_match('/^[A-Za-z0-9._-]{3,60}$/', $values['username'])) $errors['username'] = '3–60 characters: letters, numbers, dot, dash or underscore.';
    elseif ($values['username'] !== $admin['username']) {
        if (!password_verify($password, $admin['password_hash'])) $errors['current_password'] = 'Enter your current password to change the username.';
        else {
            $st = db()->prepare('SELECT COUNT(*) FROM admins WHERE username = ? AND id <> ?');
            $st->execute([$values['username'], $admin['id']]);
            if ($st->fetchColumn() > 0) $errors['username'] = 'That username is already taken.';
        }
    }

    if (!$errors) {
        db()->prepare('UPDATE admins SET display_name = ?, username = ? WHERE id = ?')->execute([$values['display_name'], $values['username'], $admin['id']]);
        log_activity('account', $values['username'] !== $admin['username'] ? 'username changed' : 'name changed');
        flash('success', 'Account updated.' . ($values['username'] !== $admin['username'] ? ' Sign in with "' . $values['username'] . '" next time.' : ''));
        redirect('account.php');
    }
}

admin_header('Account settings', ['crumbs' => ['Account' => null], 'desc' => 'Your name and the details shown in this admin panel.']);
?>
<div class="narrow">
  <?php if (!empty($errors['_form'])): ?><div class="alert alert-error"><?= icon('error') ?><span><?= h($errors['_form']) ?></span></div><?php endif; ?>

  <div class="card account-card">
    <span class="avatar xl"><?= h(mb_strtoupper(mb_substr($values['display_name'] ?: $values['username'], 0, 1))) ?></span>
    <div>
      <strong><?= h($admin['display_name'] ?: $admin['username']) ?></strong>
      <small>Signed in as <?= h($admin['username']) ?> · last password change <?= h(time_ago($admin['password_changed_at'])) ?></small>
    </div>
    <a class="btn btn-ghost btn-sm" href="<?= h(admin_url('account-password.php')) ?>"><?= icon('key') ?>Change password</a>
  </div>

  <form class="card form-card" method="post" data-chunk-form novalidate>
    <?= csrf_field() ?>
    <div class="form-grid">
      <?php
      render_field('display_name', ['type' => 'text', 'label' => 'Display name', 'max' => 100, 'placeholder' => 'e.g. Prof. Faruque Ali', 'help' => 'Shown in the top bar and the activity log.'], $values['display_name'], $errors['display_name'] ?? null);
      render_field('username', ['type' => 'text', 'label' => 'Username', 'required' => true, 'max' => 60], $values['username'], $errors['username'] ?? null);
      ?>
      <div class="field<?= isset($errors['current_password']) ? ' has-error' : '' ?>">
        <label class="label" for="f_current_password">Current password <span class="muted">(only to change the username)</span></label>
        <div class="input-icon">
          <?= icon('lock') ?>
          <input type="password" id="f_current_password" class="input" data-chunk="current_password" data-secret autocomplete="current-password" maxlength="72">
          <button type="button" class="eye" data-eye aria-label="Show password"><?= icon('visibility') ?></button>
        </div>
        <?php if (isset($errors['current_password'])): ?><div class="field-error"><?= icon('error') ?><?= h($errors['current_password']) ?></div><?php endif; ?>
      </div>
    </div>
    <div class="form-foot">
      <div class="form-foot-left"></div>
      <button type="submit" class="btn btn-primary"><?= icon('save') ?>Save changes</button>
    </div>
  </form>
</div>
<?php
admin_footer();

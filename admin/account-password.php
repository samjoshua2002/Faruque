<?php
/*
| Change password. Also the only page available until a first-time / reset password is replaced.
| All three passwords arrive as chunked Base64 (never trimmed).
*/
require __DIR__ . '/../includes/admin/boot.php';

$admin  = current_admin();
$forced = (int)$admin['must_change_password'] === 1;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = (string)chunk_raw('current_password');
    $new     = (string)chunk_raw('new_password');
    $confirm = (string)chunk_raw('confirm_password');

    if (!csrf_ok())                                          $errors['_form'] = 'Your session expired. Please try again.';
    elseif (!password_verify($current, $admin['password_hash'])) $errors['current_password'] = 'Current password is incorrect.';
    elseif (strlen($new) < 10)                               $errors['new_password'] = 'Use at least 10 characters.';
    elseif (strlen($new) > 72)                               $errors['new_password'] = 'Use 72 characters or fewer.';
    elseif (!preg_match('/[A-Za-z]/', $new) || !preg_match('/\d/', $new)) $errors['new_password'] = 'Include at least one letter and one number.';
    elseif (strcasecmp($new, $admin['username']) === 0 || stripos($new, $admin['username']) !== false) $errors['new_password'] = 'Don\'t include your username in the password.';
    elseif (password_verify($new, $admin['password_hash']))  $errors['new_password'] = 'Choose a password different from the current one.';
    elseif ($new !== $confirm)                               $errors['confirm_password'] = 'The two new passwords don\'t match.';

    if (!$errors) {
        db()->prepare('UPDATE admins SET password_hash = ?, must_change_password = 0, password_changed_at = NOW() WHERE id = ?')
            ->execute([password_hash($new, PASSWORD_DEFAULT), $admin['id']]);
        session_regenerate_id(true);
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
        log_activity('password', 'Password changed');
        flash('success', 'Password changed.');
        redirect($forced ? 'index.php' : 'account.php');
    }
}

admin_header($forced ? 'Set a new password' : 'Change password', ['crumbs' => $forced ? [] : ['Account' => admin_url('account.php')], 'desc' => $forced ? 'Choose a new password before you continue.' : 'Use a long password that you do not use anywhere else.']);
$pw = function (string $name, string $label, string $auto, ?string $help = null) use ($errors) { ?>
  <div class="field<?= isset($errors[$name]) ? ' has-error' : '' ?>">
    <label class="label" for="f_<?= $name ?>"><?= h($label) ?></label>
    <div class="input-icon">
      <?= icon('lock') ?>
      <input type="password" id="f_<?= $name ?>" class="input" data-chunk="<?= $name ?>" data-secret autocomplete="<?= $auto ?>" required maxlength="72"<?= $name !== 'current_password' ? ' minlength="10"' : '' ?><?= $name === 'new_password' ? ' data-strength' : '' ?>>
      <button type="button" class="eye" data-eye aria-label="Show password"><?= icon('visibility') ?></button>
    </div>
    <?php if ($name === 'new_password'): ?><div class="strength" data-strength-bar><span></span></div><?php endif; ?>
    <?php if (isset($errors[$name])): ?><div class="field-error"><?= icon('error') ?><?= h($errors[$name]) ?></div><?php endif; ?>
    <?php if ($help): ?><div class="help"><?= h($help) ?></div><?php endif; ?>
  </div>
<?php };
?>
<div class="narrow">
  <?php if ($forced): ?>
    <div class="alert alert-warning"><?= icon('warning') ?><span>For security, choose your own password before using the admin panel. Use the temporary password you were given as the current password.</span></div>
  <?php endif; ?>
  <?php if (!empty($errors['_form'])): ?><div class="alert alert-error"><?= icon('error') ?><span><?= h($errors['_form']) ?></span></div><?php endif; ?>

  <form class="card form-card" method="post" data-chunk-form novalidate>
    <?= csrf_field() ?>
    <input type="text" class="sr-only" value="<?= h($admin['username']) ?>" autocomplete="username" tabindex="-1" aria-hidden="true" readonly>
    <?php $pw('current_password', 'Current password', 'current-password'); ?>
    <?php $pw('new_password', 'New password', 'new-password', 'At least 10 characters, with a letter and a number. A short sentence is easy to remember.'); ?>
    <?php $pw('confirm_password', 'Confirm new password', 'new-password'); ?>
    <div class="form-foot">
      <div class="form-foot-left"></div>
      <?php if (!$forced): ?><a class="btn btn-ghost" href="<?= h(admin_url('account.php')) ?>">Cancel</a><?php endif; ?>
      <button type="submit" class="btn btn-primary"><?= icon('key') ?>Update password</button>
    </div>
  </form>
</div>
<?php
admin_footer();

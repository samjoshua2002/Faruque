<?php
/*
| Admin sign-in.
| - Username and password arrive as chunked Base64 (WAF policy), never as plain fields.
| - 5 failed attempts from one IP (or 10 for one username) in 15 minutes locks sign-in for 15 minutes.
| - Same message for "no such user" and "wrong password"; a dummy hash keeps the timing equal.
*/
$adminPublic = true;
require __DIR__ . '/../includes/admin/boot.php';

const LOCK_MINUTES = 15;
const MAX_PER_IP   = 5;
const MAX_PER_USER = 10;

if (current_admin()) redirect('index.php');

$ip = client_ip();
$error = '';
$username = '';

function failed_attempts(string $col, string $value): int {
    $st = db()->prepare("SELECT COUNT(*) FROM login_attempts WHERE $col = ? AND success = 0 AND attempted_at > NOW() - INTERVAL " . LOCK_MINUTES . ' MINUTE');
    $st->execute([$value]);
    return (int)$st->fetchColumn();
}

$locked = failed_attempts('ip_address', $ip) >= MAX_PER_IP;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mb_substr(chunk_text('username'), 0, 60);
    $password = (string)chunk_raw('password');

    if (!csrf_ok()) {
        $error = 'Your session expired. Please sign in again.';
    } elseif ($locked || ($username !== '' && failed_attempts('username', $username) >= MAX_PER_USER)) {
        $locked = true;
        $error = 'Too many failed attempts. Please wait ' . LOCK_MINUTES . ' minutes and try again.';
    } elseif ($username === '' || $password === '') {
        $error = 'Enter your username and password.';
    } else {
        $st = db()->prepare('SELECT * FROM admins WHERE username = ? LIMIT 1');
        $st->execute([$username]);
        $user = $st->fetch();
        // Unknown username: still spend the same time hashing, so timing doesn't reveal valid usernames
        $hash = $user['password_hash'] ?? password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);
        $ok   = password_verify($password, $hash) && $user && (int)$user['is_active'] === 1;

        db()->prepare('INSERT INTO login_attempts (ip_address, username, success) VALUES (?, ?, ?)')->execute([$ip, $username, $ok ? 1 : 0]);

        if ($ok) {
            session_regenerate_id(true);
            $_SESSION = [
                'admin_id'         => (int)$user['id'],
                'admin_seen'       => time(),
                'admin_ua'         => hash('sha256', (string)($_SERVER['HTTP_USER_AGENT'] ?? '')),
                'admin_prev_login' => $user['last_login_at'],
                'admin_csrf'       => bin2hex(random_bytes(32)),
            ];
            if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                db()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
            }
            db()->prepare('UPDATE admins SET last_login_at = NOW(), last_login_ip = ? WHERE id = ?')->execute([$ip, $user['id']]);
            db()->exec('DELETE FROM login_attempts WHERE attempted_at < NOW() - INTERVAL 30 DAY');
            log_activity('login', 'Signed in');
            redirect((int)$user['must_change_password'] === 1 ? 'account-password.php' : 'index.php');
        }
        $left = MAX_PER_IP - failed_attempts('ip_address', $ip);
        $error = 'Incorrect username or password.' . ($left > 0 && $left <= 2 ? " $left attempt" . ($left === 1 ? '' : 's') . ' left before a ' . LOCK_MINUTES . '-minute lock.' : '');
        if ($left <= 0) { $locked = true; $error = 'Too many failed attempts. Please wait ' . LOCK_MINUTES . ' minutes and try again.'; }
    }
}

admin_head('Sign in');
?>
<body class="auth">
  <div class="auth-wrap">
    <section class="auth-brand">
      <div class="auth-brand-top">
        <img src="<?= h(url('assets/images/logo.svg')) ?>" alt="IIT Madras">
        <span>IIT Madras</span>
      </div>
      <div class="auth-brand-mid">
        <h1><?= h(setting('site_name')) ?></h1>
        <p>Manage the website content, research, publications, team and enquiries.</p>
      </div>
      <a class="auth-back" href="<?= h(url()) ?>"><?= icon('arrow_back') ?>Back to the website</a>
    </section>

    <section class="auth-panel">
      <form class="auth-card" method="post" data-chunk-form novalidate>
        <img class="auth-logo" src="<?= h(url('assets/images/logo-footer.svg')) ?>" alt="">
        <h2>Admin sign in</h2>
        <p class="auth-sub">Sign in to manage the lab website.</p>

        <?php foreach (take_flashes() as [$type, $msg]): ?>
          <div class="alert alert-<?= h($type) ?>"><?= icon($type === 'success' ? 'check_circle' : 'info') ?><span><?= h($msg) ?></span></div>
        <?php endforeach; ?>
        <?php if ($error): ?>
          <div class="alert alert-error" role="alert"><?= icon($locked ? 'lock' : 'error') ?><span><?= h($error) ?></span></div>
        <?php endif; ?>

        <?= csrf_field() ?>
        <div class="field">
          <label class="label" for="f_username">Username</label>
          <div class="input-icon">
            <?= icon('person') ?>
            <input type="text" id="f_username" class="input" data-chunk="username" value="<?= h($username) ?>" autocomplete="username" autocapitalize="none" spellcheck="false" required <?= $username === '' ? 'autofocus' : '' ?> maxlength="60">
          </div>
        </div>
        <div class="field">
          <label class="label" for="f_password">Password</label>
          <div class="input-icon">
            <?= icon('lock') ?>
            <input type="password" id="f_password" class="input" data-chunk="password" data-secret autocomplete="current-password" required maxlength="200" <?= $username !== '' ? 'autofocus' : '' ?>>
            <button type="button" class="eye" data-eye aria-label="Show password"><?= icon('visibility') ?></button>
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-block" <?= $locked ? 'disabled' : '' ?>>Sign in</button>
        <p class="auth-help">Forgot your password? Ask the site maintainer to reset it (see the README).</p>
      </form>
    </section>
  </div>
</body>
</html>

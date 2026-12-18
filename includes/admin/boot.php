<?php
/*
| Loaded first by every admin page.
| Set $adminPublic = true before including it for pages that work without a login (login.php).
*/
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/form.php';
require_once __DIR__ . '/modules.php';
require_once __DIR__ . '/navigation.php';
require_once __DIR__ . '/publications.php';
require_once __DIR__ . '/crud.php';
require_once __DIR__ . '/settings-page.php';

// Admin pages are never cached (framing, CSP and noindex headers come from admin/.htaccess)
if (!headers_sent()) {
    header('Cache-Control: no-store, no-cache, must-revalidate, private');
    header('Pragma: no-cache');
}

start_secure_session();

if (empty($adminPublic)) {
    $admin = current_admin();
    $idle  = time() - (int)($_SESSION['admin_seen'] ?? 0);

    if (!$admin) {
        $_SESSION = [];
        redirect('login.php');
    }
    // Same browser only: a stolen session cookie used from another user agent is dropped
    if (($_SESSION['admin_ua'] ?? '') !== hash('sha256', (string)($_SERVER['HTTP_USER_AGENT'] ?? ''))) {
        $_SESSION = []; session_regenerate_id(true);
        redirect('login.php');
    }
    if ($idle > ADMIN_IDLE_MINUTES * 60) {
        $_SESSION = []; session_regenerate_id(true);
        flash('info', 'You were signed out after ' . ADMIN_IDLE_MINUTES . ' minutes without activity.');
        redirect('login.php');
    }
    $_SESSION['admin_seen'] = time();

    // First login (or password reset): only the password page until it is changed
    $self = basename($_SERVER['SCRIPT_NAME'] ?? '');
    if ((int)$admin['must_change_password'] === 1 && !in_array($self, ['account-password.php', 'logout.php'], true)) {
        redirect('account-password.php');
    }
}

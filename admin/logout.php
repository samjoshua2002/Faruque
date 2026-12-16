<?php
// Sign out (POST + CSRF so a link on another site can't sign the admin out)
$adminPublic = true;
require __DIR__ . '/../includes/admin/boot.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok() && current_admin()) {
    log_activity('logout', 'Signed out');
    $_SESSION = [];
    session_regenerate_id(true);
    flash('success', 'You have been signed out.');
}
redirect('login.php');   // still signed in (e.g. a plain GET)? login.php sends them back to the dashboard

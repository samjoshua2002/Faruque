<?php
/*
| Create an admin account or reset its password (command line only).
|
|   php tools/admin-user.php admin
|
| Prints a one-time temporary password; the admin must choose a new one at first sign-in.
| Also clears the sign-in lock for that username.
*/
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

require __DIR__ . '/../config/db.php';

$username = $argv[1] ?? '';
if (!preg_match('/^[A-Za-z0-9._-]{3,60}$/', $username)) {
    fwrite(STDERR, "Usage: php tools/admin-user.php <username>\n(3-60 characters: letters, numbers, dot, dash, underscore)\n");
    exit(1);
}

// Readable temporary password, e.g. "Kp7m-Qx4r-9Hwt" (no 0/O/1/l/I)
$chars = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
do {
    $p = '';
    for ($i = 0; $i < 12; $i++) $p .= $chars[random_int(0, strlen($chars) - 1)];
} while (!preg_match('/[a-z]/', $p) || !preg_match('/[A-Z]/', $p) || !preg_match('/\d/', $p));
$temp = substr($p, 0, 4) . '-' . substr($p, 4, 4) . '-' . substr($p, 8, 4);
$hash = password_hash($temp, PASSWORD_DEFAULT);

$st = db()->prepare('SELECT id FROM admins WHERE username = ?');
$st->execute([$username]);
$id = $st->fetchColumn();

if ($id) {
    db()->prepare('UPDATE admins SET password_hash = ?, must_change_password = 1, is_active = 1 WHERE id = ?')->execute([$hash, $id]);
    echo "Password reset for \"$username\".\n";
} else {
    db()->prepare('INSERT INTO admins (username, display_name, password_hash, must_change_password) VALUES (?, ?, ?, 1)')->execute([$username, '', $hash]);
    echo "Admin \"$username\" created.\n";
}
db()->prepare('DELETE FROM login_attempts WHERE username = ? AND success = 0')->execute([$username]);

echo "Temporary password: $temp\n";
echo "Sign in at /admin/ — you will be asked to choose a new password.\n";

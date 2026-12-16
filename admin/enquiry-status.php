<?php
// Enquiry actions (POST + CSRF): read / unread / star / unstar / note
require __DIR__ . '/../includes/admin/boot.php';
require_post_csrf('enquiries.php');

$id = (int)($_POST['id'] ?? 0);
$do = (string)($_POST['do'] ?? '');
$st = db()->prepare('SELECT id, full_name FROM contact_enquiries WHERE id = ?');
$st->execute([$id]);
$e = $st->fetch();
if (!$e) { flash('error', 'That enquiry no longer exists.'); redirect('enquiries.php'); }

$sql = [
    'read'   => 'UPDATE contact_enquiries SET is_read = 1 WHERE id = ?',
    'unread' => 'UPDATE contact_enquiries SET is_read = 0 WHERE id = ?',
    'star'   => 'UPDATE contact_enquiries SET is_starred = 1 WHERE id = ?',
    'unstar' => 'UPDATE contact_enquiries SET is_starred = 0 WHERE id = ?',
];

if (isset($sql[$do])) {
    db()->prepare($sql[$do])->execute([$id]);
    if ($do === 'unread') { flash('success', 'Marked as unread.'); redirect('enquiries.php'); }
} elseif ($do === 'note') {
    $note = mb_substr(chunk_text('admin_note'), 0, 2000);
    db()->prepare('UPDATE contact_enquiries SET admin_note = ? WHERE id = ?')->execute([$note === '' ? null : $note, $id]);
    flash('success', 'Note saved.');
}

if (($_POST['back'] ?? '') === 'list') {
    $ref = (string)parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_QUERY);
    parse_str($ref, $query);
    redirect('enquiries.php', array_intersect_key($query, ['tab' => 1, 'q' => 1, 'p' => 1]));
}
redirect('enquiry.php', ['id' => $id]);

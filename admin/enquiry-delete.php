<?php
// Delete one enquiry (POST + CSRF only)
require __DIR__ . '/../includes/admin/boot.php';
require_post_csrf('enquiries.php');

$st = db()->prepare('SELECT id, full_name FROM contact_enquiries WHERE id = ?');
$st->execute([(int)($_POST['id'] ?? 0)]);
$e = $st->fetch();
if ($e) {
    db()->prepare('DELETE FROM contact_enquiries WHERE id = ?')->execute([$e['id']]);
    log_activity('enquiry', 'deleted the enquiry from ' . $e['full_name']);
    flash('success', 'Enquiry deleted.');
}
redirect('enquiries.php');

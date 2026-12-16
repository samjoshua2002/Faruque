<?php
// Mark every enquiry as read (POST + CSRF only)
require __DIR__ . '/../includes/admin/boot.php';
require_post_csrf('enquiries.php');

$n = db()->exec('UPDATE contact_enquiries SET is_read = 1 WHERE is_read = 0');
flash('success', $n === 1 ? '1 enquiry marked as read.' : "$n enquiries marked as read.");
redirect('enquiries.php');

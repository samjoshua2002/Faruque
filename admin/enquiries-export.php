<?php
// Download all enquiries as a CSV file (opens in Excel)
require __DIR__ . '/../includes/admin/boot.php';

// A cell starting with = + - @ would run as a formula in Excel: prefix it with '
$cell = fn($v) => preg_match('/^[=+\-@\t\r]/', (string)$v) ? "'" . $v : (string)$v;

while (ob_get_level() > 0) ob_end_clean();
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="enquiries-' . date('Y-m-d') . '.csv"');
header('X-Content-Type-Options: nosniff');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");   // BOM so Excel reads UTF-8
fputcsv($out, ['ID', 'Received', 'Name', 'Email', 'Phone', 'Message', 'Read', 'Starred', 'Note', 'Sent from', 'IP address'], ',', '"', '');
foreach (db()->query('SELECT * FROM contact_enquiries ORDER BY created_at DESC, id DESC') as $r) {
    fputcsv($out, array_map($cell, [
        $r['id'], $r['created_at'], $r['full_name'], $r['email'], $r['phone'], $r['message'],
        $r['is_read'] ? 'Yes' : 'No', $r['is_starred'] ? 'Yes' : 'No', $r['admin_note'] ?? '', $r['referrer'] ?? '', $r['ip_address'] ?? '',
    ]), ',', '"', '');
}
fclose($out);
log_activity('enquiry', 'exported the enquiries');
exit;

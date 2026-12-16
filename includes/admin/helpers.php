<?php
/*
|--------------------------------------------------------------------------
| Admin helpers
|--------------------------------------------------------------------------
| WAF policy (same contract as the SIDIS admin):
|   Every text value is sent as UTF-8 Base64, split into 200-character
|   hidden inputs:  <name>_chunk_count, <name>_chunk_0, <name>_chunk_1, ...
|   so HTML, quotes, SQL-looking words or URLs in content never reach the
|   firewall as raw text. assets/js/admin.js builds the chunks on submit.
|   Files are uploaded normally (multipart). Search terms travel as base64url.
*/

const ADMIN_CHUNK = 200;
const ADMIN_IDLE_MINUTES = 60;
const ADMIN_UPLOAD_MAX = 5 * 1024 * 1024;

function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function admin_url(string $page = 'index.php', array $query = []): string {
    return BASE_URL . 'admin/' . $page . ($query ? '?' . http_build_query($query) : '');
}

function redirect(string $page, array $query = []): never {
    while (ob_get_level() > 0) ob_end_clean();
    header('Location: ' . admin_url($page, $query));
    exit;
}

function client_ip(): string {
    return substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
}

/* ---------------- Chunked Base64 input ---------------- */

/** Raw decoded value (no trim): passwords. Returns null when the field was not sent. */
function chunk_raw(string $name): ?string {
    if (!isset($_POST[$name . '_chunk_count'])) return null;
    $count = (int)$_POST[$name . '_chunk_count'];
    if ($count <= 0) return '';
    if ($count > 2000) return '';                       // 400 KB ceiling per field
    $b64 = '';
    for ($i = 0; $i < $count; $i++) {
        $part = $_POST[$name . '_chunk_' . $i] ?? null;
        if (!is_string($part)) return '';
        $b64 .= $part;
    }
    $out = base64_decode($b64, true);
    if ($out === false || !mb_check_encoding($out, 'UTF-8')) return '';
    return $out;
}

/** Text value: decoded, line endings normalised, trimmed. */
function chunk_text(string $name): string {
    $v = chunk_raw($name);
    if ($v === null) return '';
    $v = str_replace(["\r\n", "\r"], "\n", $v);
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v);   // control characters
    return trim($v);
}

/** Search term from ?q= (base64url) */
function search_term(): string {
    $q = (string)($_GET['q'] ?? '');
    if ($q === '') return '';
    $d = base64_decode(strtr($q, '-_', '+/'), true);
    return ($d === false || !mb_check_encoding($d, 'UTF-8')) ? '' : mb_substr(trim($d), 0, 100);
}
function search_param(string $term): string {
    return rtrim(strtr(base64_encode($term), '+/', '-_'), '=');
}

/* ---------------- CSRF ---------------- */

function csrf_token(): string {
    if (empty($_SESSION['admin_csrf'])) $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['admin_csrf'];
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '">';
}
function csrf_ok(): bool {
    return isset($_POST['csrf'], $_SESSION['admin_csrf']) && is_string($_POST['csrf'])
        && hash_equals($_SESSION['admin_csrf'], $_POST['csrf']);
}
function require_post_csrf(string $back): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect($back);
    if (!csrf_ok()) { flash('error', 'Your session expired. Please try again.'); redirect($back); }
}

/* ---------------- Flash messages ---------------- */

function flash(string $type, string $message): void { $_SESSION['admin_flash'][] = [$type, $message]; }
function take_flashes(): array { $f = $_SESSION['admin_flash'] ?? []; unset($_SESSION['admin_flash']); return $f; }

/* ---------------- Activity log ---------------- */

function log_activity(string $action, string $details = ''): void {
    try {
        db()->prepare('INSERT INTO admin_activity (admin_id, action, details, ip_address) VALUES (?, ?, ?, ?)')
            ->execute([$_SESSION['admin_id'] ?? null, $action, mb_substr($details, 0, 255), client_ip()]);
    } catch (Throwable $e) {
        error_log('Activity log: ' . $e->getMessage());
    }
}

function activity_sentence(array $a): string {
    $who = $a['username'] ?? 'Someone';
    $d   = $a['details'];
    return match ($a['action']) {
        'login'    => "$who signed in",
        'logout'   => "$who signed out",
        'created'  => "$who added $d",
        'updated'  => "$who updated $d",
        'deleted'  => "$who deleted $d",
        'password' => "$who changed the password",
        'account'  => "$who updated the account ($d)",
        'enquiry'  => "$who $d",
        default    => "$who: $d",
    };
}

/* ---------------- Validation ---------------- */

// link_is_safe() lives in includes/functions.php (the public pages use it for formatted text too).

/** Links written as [text](url) in a formatted field that are not allowed. */
function unsafe_format_links(string $text): array {
    preg_match_all(FORMAT_LINK_RE, $text, $m);
    return array_values(array_filter($m[2], fn($u) => !link_is_safe($u)));
}

/* ---------------- Image uploads ---------------- */

/**
 * Validates and stores one uploaded image under assets/uploads/<dir>/.
 * Returns ['ok'=>true,'path'=>'assets/uploads/...'] | ['ok'=>true,'path'=>null] when nothing was chosen
 * | ['ok'=>false,'error'=>'...'].
 * With GD available the image is re-encoded (drops anything hidden in the file, strips metadata)
 * and scaled down to $maxWidth.
 */
function upload_image(string $field, string $dir, int $maxWidth = 1600): array {
    $f = $_FILES[$field] ?? null;
    if (!$f || !is_array($f) || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return ['ok' => true, 'path' => null];
    if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) return ['ok' => false, 'error' => 'The image is too large (5 MB max).'];
    if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) return ['ok' => false, 'error' => 'The image could not be uploaded. Please try again.'];
    if ($f['size'] > ADMIN_UPLOAD_MAX) return ['ok' => false, 'error' => 'The image is too large (5 MB max).'];

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (!isset($allowed[$mime])) return ['ok' => false, 'error' => 'Only JPG, PNG or WEBP images are allowed.'];
    $info = @getimagesize($f['tmp_name']);
    if ($info === false || $info[0] < 10 || $info[1] < 10) return ['ok' => false, 'error' => 'That file is not a valid image.'];
    if ($info[0] * $info[1] > 40000000) return ['ok' => false, 'error' => 'The image dimensions are too large.'];

    $dir = preg_replace('/[^a-z0-9\-]/', '', strtolower($dir)) ?: 'misc';
    $absDir = dirname(__DIR__, 2) . '/assets/uploads/' . $dir;
    if (!is_dir($absDir) && !@mkdir($absDir, 0755, true)) return ['ok' => false, 'error' => 'Upload folder is missing and could not be created.'];
    if (!is_writable($absDir)) return ['ok' => false, 'error' => 'Upload folder is not writable (assets/uploads).'];

    $ext  = $allowed[$mime];
    $name = $dir . '-' . date('Ymd') . '-' . bin2hex(random_bytes(6));
    $saved = false;

    if (function_exists('imagecreatetruecolor')) {
        $src = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($f['tmp_name']),
            'image/png'  => @imagecreatefrompng($f['tmp_name']),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($f['tmp_name']) : false,
        };
        if ($src) {
            [$w, $hgt] = [imagesx($src), imagesy($src)];
            $nw = min($w, $maxWidth);
            $nh = (int)round($hgt * $nw / $w);
            $dst = imagecreatetruecolor($nw, $nh);
            if ($mime !== 'image/jpeg') { imagealphablending($dst, false); imagesavealpha($dst, true); }
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $hgt);
            $target = $absDir . '/' . $name . '.' . $ext;
            $saved = match ($ext) {
                'jpg'  => imagejpeg($dst, $target, 84),
                'png'  => imagepng($dst, $target, 7),
                'webp' => imagewebp($dst, $target, 84),
            };
            unset($src, $dst);   // GD images are freed automatically (imagedestroy is deprecated)
        }
    }
    if (!$saved) {
        $saved = move_uploaded_file($f['tmp_name'], $absDir . '/' . $name . '.' . $ext);
    }
    if (!$saved) return ['ok' => false, 'error' => 'Unable to save the image.'];
    @chmod($absDir . '/' . $name . '.' . $ext, 0644);
    return ['ok' => true, 'path' => 'assets/uploads/' . $dir . '/' . $name . '.' . $ext];
}

/** Delete a file only if it is one we uploaded (never the original theme images). */
function delete_upload(?string $path): void {
    if (!$path || !str_starts_with($path, 'assets/uploads/') || str_contains($path, '..')) return;
    $abs = dirname(__DIR__, 2) . '/' . $path;
    if (is_file($abs)) @unlink($abs);
}

/* ---------------- Misc ---------------- */

function time_ago(?string $dt): string {
    if (!$dt) return '—';
    $s = time() - strtotime($dt);
    if ($s < 60) return 'just now';
    if ($s < 3600) return floor($s / 60) . ' min ago';
    if ($s < 86400) return floor($s / 3600) . ' h ago';
    if ($s < 7 * 86400) return floor($s / 86400) . ' d ago';
    return date('j M Y', strtotime($dt));
}

function unread_enquiries(): int {
    static $n = null;
    if ($n === null) $n = (int)db()->query('SELECT COUNT(*) FROM contact_enquiries WHERE is_read = 0')->fetchColumn();
    return $n;
}

function current_admin(): ?array {
    static $a = false;
    if ($a === false) {
        $a = null;
        if (!empty($_SESSION['admin_id'])) {
            $st = db()->prepare('SELECT * FROM admins WHERE id = ? AND is_active = 1');
            $st->execute([(int)$_SESSION['admin_id']]);
            $a = $st->fetch() ?: null;
        }
    }
    return $a;
}

function save_setting(string $key, string $value): void {
    db()->prepare('INSERT INTO settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)')
        ->execute([$key, $value]);
}

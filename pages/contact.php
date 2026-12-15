<?php
require_once __DIR__ . '/../includes/functions.php';

if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));

$errors = [];
$old    = ['full_name' => '', 'phone' => '', 'email' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) $old[$k] = trim((string)($_POST[$k] ?? ''));

    if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
        $errors['form'] = 'Your session expired. Please submit the form again.';
    } elseif (($_POST['website'] ?? '') !== '') {
        // Honeypot field filled in: a bot. Pretend success, store nothing.
        header('Location: ' . url('pages/contact.php') . '?sent=1#enquiry');
        exit;
    } else {
        if ($old['full_name'] === '' || mb_strlen($old['full_name']) > 150) $errors['full_name'] = 'Please enter your full name.';
        if (!preg_match('/^\+?[0-9\s\-()]{7,20}$/', $old['phone']))           $errors['phone'] = 'Please enter a valid phone number.';
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 190) $errors['email'] = 'Please enter a valid email address.';
        if (mb_strlen($old['message']) < 10 || mb_strlen($old['message']) > 5000) $errors['message'] = 'Please write a message (10–5000 characters).';

        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        if (!$errors) {
            // Simple flood guard: at most 5 enquiries per IP per hour
            $q = db()->prepare('SELECT COUNT(*) FROM contact_enquiries WHERE ip_address = ? AND created_at > NOW() - INTERVAL 1 HOUR');
            $q->execute([$ip]);
            if ($q->fetchColumn() >= 5) $errors['form'] = 'Too many enquiries from your connection. Please try again later.';
        }

        if (!$errors) {
            db()->prepare('INSERT INTO contact_enquiries (full_name, phone, email, message, ip_address, user_agent, referrer) VALUES (?,?,?,?,?,?,?)')
                ->execute([
                    $old['full_name'], $old['phone'], $old['email'], $old['message'], $ip,
                    mb_substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255) ?: null,
                    mb_substr($_SERVER['HTTP_REFERER'] ?? '', 0, 500) ?: null,
                ]);
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            header('Location: ' . url('pages/contact.php') . '?sent=1#enquiry'); // post/redirect/get: no resubmit on refresh
            exit;
        }
    }
}
$sent = isset($_GET['sent']) && !$errors;

$pageTitle = 'Contact | ' . setting('site_name');
$pageCss    = ['assets/css/pages/contact.css'];
$extraFonts = ['https://fonts.googleapis.com/css2?family=Inter:wght@500&display=swap']; // Submit button uses Inter in Figma
$showCta    = false;

$mapSrc = 'https://www.google.com/maps?q=' . rawurlencode(setting('contactpage_map_query') ?: setting('contact_address')) . '&z=16&output=embed';
$field  = function (string $name, string $label, string $type = 'text', string $extra = '') use ($old, $errors) {
    $err = $errors[$name] ?? '';
    $id  = 'f-' . $name;
    $input = $type === 'textarea'
        ? '<textarea id="' . $id . '" name="' . $name . '" rows="4" required maxlength="5000"' . $extra . ($err ? ' aria-invalid="true" aria-describedby="' . $id . '-err"' : '') . '>' . e($old[$name]) . '</textarea>'
        : '<input id="' . $id . '" name="' . $name . '" type="' . $type . '" value="' . e($old[$name]) . '" required' . $extra . ($err ? ' aria-invalid="true" aria-describedby="' . $id . '-err"' : '') . '>';
    return '<div class="cf-field' . ($err ? ' has-error' : '') . '"><label for="' . $id . '">' . e($label) . ' <span class="req">*</span></label>' . $input
         . ($err ? '<p class="cf-err" id="' . $id . '-err">' . e($err) . '</p>' : '') . '</div>';
};

require_once __DIR__ . '/../includes/header.php';
$bannerTitle = 'Contact';
require __DIR__ . '/../includes/page-banner.php';
?>
<div class="container contact-page">
  <section class="contact-info">
    <h2>Contact Information</h2>
    <div class="ci-row">
      <p><b>Office:</b> <?= e(setting('contact_office')) ?></p>
      <p><b>Email:</b> <?= e(setting('contact_email')) ?></p>
      <p><b>Address:</b> <?= e(setting('contact_address')) ?></p>
      <a class="ci-in" href="<?= e(setting('linkedin_url')) ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><img src="<?= url('assets/images/linkedin-red.svg') ?>" alt="" width="24" height="24"></a>
    </div>
  </section>

  <div class="contact-grid">
    <section class="enquiry" id="enquiry">
      <div class="enq-head">
        <h2><?= e(setting('contactpage_form_heading')) ?></h2>
        <p><?= e(setting('contactpage_form_intro')) ?></p>
      </div>

      <?php if ($sent): ?>
        <div class="cf-alert is-ok" role="status"><?= e(setting('contactpage_success')) ?></div>
      <?php elseif (!empty($errors['form'])): ?>
        <div class="cf-alert is-bad" role="alert"><?= e($errors['form']) ?></div>
      <?php endif; ?>

      <form class="cf" method="post" action="<?= url('pages/contact.php') ?>#enquiry" novalidate>
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <div class="cf-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <?= $field('full_name', 'Full Name', 'text', ' maxlength="150" autocomplete="name"') ?>
        <?= $field('phone', 'Phone Number', 'tel', ' maxlength="20" autocomplete="tel"') ?>
        <?= $field('email', 'Work Email', 'email', ' maxlength="190" autocomplete="email"') ?>
        <?= $field('message', 'Project Scope / Message', 'textarea') ?>
        <div class="cf-actions">
          <button type="submit" class="cf-submit">Submit Enquiry
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M8 13.33L14 14.67L8 2.67L2 14.67L8 13.33ZM8 13.33V8" stroke="currentColor" stroke-width="1.33" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
        </div>
      </form>
    </section>

    <div class="contact-map">
      <iframe src="<?= e($mapSrc) ?>" title="Map: <?= e(setting('contact_address')) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

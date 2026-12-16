<?php
// <head> tags for search engines and link previews. Included by header.php; error pages get none.
$seoPage = http_response_code() < 400 ? seo_current_page() : null;
if ($seoPage === null) return;
$seoUrl   = absolute_url($seoPage);
$seoDesc  = seo_description($seoPage);
$seoImage = absolute_url('assets/images/banner.jpg');
?>
<meta name="description" content="<?= e($seoDesc) ?>">
  <link rel="canonical" href="<?= e($seoUrl) ?>">
  <link rel="icon" href="<?= url('assets/images/logo.svg') ?>" type="image/svg+xml">
  <meta name="theme-color" content="#205a28">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e(setting('site_name')) ?>">
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($seoDesc) ?>">
  <meta property="og:url" content="<?= e($seoUrl) ?>">
  <meta property="og:image" content="<?= e($seoImage) ?>">
  <meta name="twitter:card" content="summary_large_image">
<?php if ($seoPage === ''): ?>
  <script type="application/ld+json"><?= json_encode([
      '@context' => 'https://schema.org',
      '@type'    => 'ResearchOrganization',
      'name'     => setting('site_name'),
      'url'      => $seoUrl,
      'logo'     => absolute_url('assets/images/logo.svg'),
      'address'  => setting('contact_address'),
      'parentOrganization' => ['@type' => 'CollegeOrUniversity', 'name' => 'Indian Institute of Technology Madras'],
      'member'   => ['@type' => 'Person', 'name' => 'Shaikh Faruque Ali', 'honorificPrefix' => 'Dr.', 'jobTitle' => 'Professor'],
  ], JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endif; ?>

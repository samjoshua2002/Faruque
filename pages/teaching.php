<?php
require_once __DIR__ . '/../includes/functions.php';

$pageTitle  = 'Teaching | ' . setting('site_name');
$pageCss    = ['assets/css/pages/teaching.css'];
$extraFonts = [
    'https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@600&display=swap', // "Course Notes" link
    // Figma icons: Material Symbols Outlined, Semi Bold — subset to the two glyphs used
    'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,600,0,0&icon_names=arrow_forward,menu_book&display=block',
];
$showCta    = false;

$levels  = ['graduate' => 'Graduate Courses', 'undergraduate' => 'Undergraduate Courses'];
$courses = [];
foreach (db()->query('SELECT * FROM courses WHERE is_active=1 ORDER BY sort_order,id') as $c) $courses[$c['level']][] = $c;

// A course link: real <a> when a URL is set, otherwise an inactive look-alike
function course_link(?string $href, string $class, string $inner): string {
    return $href
        ? '<a class="' . $class . '" href="' . e(url($href)) . '" target="_blank" rel="noopener">' . $inner . '</a>'
        : '<span class="' . $class . ' is-off" title="Not available yet">' . $inner . '</span>';
}
$bookIcon  = '<span class="msym msym-book" aria-hidden="true">menu_book</span>';
$arrowIcon = '<span class="msym msym-arrow" aria-hidden="true">arrow_forward</span>';

require_once __DIR__ . '/../includes/header.php';
$bannerTitle = 'Teaching';
require __DIR__ . '/../includes/page-banner.php';
?>
<div class="container teach-page">
  <?php foreach ($levels as $level => $heading): if (empty($courses[$level])) continue; ?>
    <section class="teach-section">
      <h2 class="teach-title"><?= e($heading) ?></h2>
      <div class="teach-grid">
        <?php foreach ($courses[$level] as $c): ?>
          <article class="course">
            <span class="course-code"><?= e($c['code']) ?></span>
            <h3><?= e($c['title']) ?></h3>
            <div class="course-foot">
              <?= course_link($c['syllabus_url'], 'course-syllabus', $bookIcon . '<span>Syllabus</span>') ?>
              <?= course_link($c['notes_url'], 'course-notes', '<span>Course Notes</span>' . $arrowIcon) ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

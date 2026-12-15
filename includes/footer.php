<?php if ($showCta ?? true): ?>
<section class="cta">
  <div class="cta-inner">
    <span class="line"></span>
    <div class="cta-mid">
      <h3>Have something to discuss?</h3>
      <a class="btn btn-red" href="<?= url('pages/contact.php') ?>">Contact Us</a>
    </div>
    <span class="line"></span>
  </div>
</section>
<?php endif; ?>

<footer class="site-footer">
  <div class="container footer-grid">
    <div class="f-brand">
      <img src="<?= url('assets/images/logo-footer.svg') ?>" alt="IIT Madras logo">
      <strong><?= e(setting('site_name')) ?></strong>
    </div>
    <div class="f-col">
      <h4>Quick Links</h4>
      <ul class="f-list">
        <?php foreach (nav_links('footer') as $l): ?>
          <li><a href="<?= e(url($l['url'])) ?>"><?= e($l['label']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="f-col">
      <h4>USEFUL LINKS</h4>
      <ul class="f-list small">
        <?php foreach (db()->query('SELECT label,url FROM useful_links ORDER BY sort_order,id') as $l): ?>
          <li><a href="<?= e($l['url']) ?>" target="_blank" rel="noopener"><?= e($l['label']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="f-col">
      <h4>Contact Information</h4>
      <div class="f-contact">
        <p><b>Office:</b> <?= e(setting('contact_office')) ?></p>
        <p><b>Email:</b> <?= e(setting('contact_email')) ?></p>
        <p><b>Address:</b> <?= e(setting('contact_address')) ?></p>
      </div>
      <a href="<?= e(setting('linkedin_url')) ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><img class="f-in" src="<?= url('assets/images/linkedin.svg') ?>" alt="LinkedIn"></a>
    </div>
  </div>
</footer>
</body>
</html>

/* Site menu: on tablet/phone the links slide in from the right as a side drawer. */
(function () {
  var body = document.body, btn = document.querySelector('.nav-toggle'), nav = document.getElementById('siteNav');
  if (!btn || !nav) return;
  var closeBtn = nav.querySelector('.nav-close');

  function isOpen() { return body.classList.contains('nav-open'); }
  function set(open) {
    body.classList.toggle('nav-open', open);
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    btn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    if (open) setTimeout(function () { closeBtn && closeBtn.focus({ preventScroll: true }); }, 60);
    else if (document.activeElement && nav.contains(document.activeElement)) btn.focus({ preventScroll: true });
  }

  btn.addEventListener('click', function () { set(!isOpen()); });
  document.addEventListener('click', function (e) {
    if (!isOpen()) return;
    if (e.target.closest('[data-nav-close]') || e.target.closest('.main-nav a')) set(false);
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && isOpen()) set(false); });
  window.addEventListener('resize', function () { if (isOpen() && window.innerWidth > 1100) set(false); });
  window.addEventListener('pageshow', function () { set(false); });   // back button: never return to an open drawer
})();

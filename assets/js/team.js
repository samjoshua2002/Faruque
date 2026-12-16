(function () {
  // Tabs: smooth-scroll to the section and highlight the one in view
  var tabs = document.querySelectorAll('.team-tabs .tab');
  var setActive = function (id) {
    tabs.forEach(function (t) { t.classList.toggle('active', t.getAttribute('href') === '#' + id); });
  };
  tabs.forEach(function (t) {
    t.addEventListener('click', function () { setActive(t.getAttribute('href').slice(1)); });
  });
  // Active tab = last section whose top has passed 35% of the viewport
  var sections = Array.prototype.slice.call(document.querySelectorAll('.team-section'));
  var bar = document.querySelector('.team-tabs');
  var current = null, ticking = false;
  var update = function () {
    ticking = false;
    var line = window.innerHeight * 0.35, id = sections.length ? sections[0].id : null;
    sections.forEach(function (s) { if (s.getBoundingClientRect().top <= line) id = s.id; });
    if (id === current) return;
    current = id; setActive(id);
    var t = bar && bar.querySelector('.tab.active'); // keep the active tab visible on phones
    if (t && bar.scrollWidth > bar.clientWidth) bar.scrollTo({ left: t.offsetLeft - bar.offsetLeft - 14, behavior: 'smooth' });
  };
  window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
  update();

  // "Learn More" profile popup
  var modal = document.querySelector('.member-modal');
  if (!modal || !modal.showModal) return;
  // The pop-up uses Lato; fetch it now so the first pop-up doesn't open in a stand-in font
  if (document.fonts && document.fonts.load) { document.fonts.load('400 18px Lato'); document.fonts.load('700 18px Lato'); }
  var img = modal.querySelector('.mm-photo img');
  var esc = function (s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; };
  document.querySelectorAll('.learn-more').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var m = JSON.parse(btn.dataset.member);
      modal.querySelector('#mm-name').textContent = m.name;
      img.src = m.photo || ''; img.alt = m.name; img.style.objectPosition = 'center ' + m.pos;
      modal.querySelector('.mm-photo').hidden = !m.photo;
      var html = '';
      if (m.area) html += '<p><b>Research area:</b> ' + esc(m.area) + '</p>';
      if (m.problem) html += '<div><b>Research problem:</b><br>' + m.problem + '</div>'; // already escaped + formatted by format_text() on the server
      if (!html) html = '<p class="mm-empty">Research details will be added soon.</p>';
      modal.querySelector('.mm-details').innerHTML = html;
      modal.showModal();
      modal.querySelector(".mm-body").focus({ preventScroll: true });
      modal.scrollTop = 0;   // long texts: always open at the photo and name
    });
  });
  modal.querySelector('.mm-close').addEventListener('click', function () { modal.close(); });
  modal.addEventListener('click', function (e) { if (e.target === modal) modal.close(); }); // click on backdrop
})();

/*
 * Admin panel behaviour.
 * WAF policy: on submit, every [data-chunk] field becomes UTF-8 Base64 split into
 * 200-character hidden inputs (<name>_chunk_count, <name>_chunk_0, ...). The visible
 * fields have no name, so their raw text is never sent.
 */
(function () {
  'use strict';
  var CHUNK = 200;
  var root = document.documentElement;
  var $ = function (s, el) { return (el || document).querySelector(s); };
  var $$ = function (s, el) { return Array.prototype.slice.call((el || document).querySelectorAll(s)); };

  /* ---------- Base64 helpers ---------- */
  function b64(str) {
    var bytes = new TextEncoder().encode(str), bin = '';
    for (var i = 0; i < bytes.length; i += 0x8000) bin += String.fromCharCode.apply(null, bytes.subarray(i, i + 0x8000));
    return btoa(bin);
  }
  function b64url(str) { return b64(str).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, ''); }
  function hidden(form, name, value) {
    var i = document.createElement('input');
    i.type = 'hidden'; i.name = name; i.value = value; i.setAttribute('data-generated', '');
    form.appendChild(i);
  }

  function encodeChunks(form) {
    $$('[data-generated]', form).forEach(function (el) { el.remove(); });
    $$('[data-chunk]', form).forEach(function (el) {
      var value = el.hasAttribute('data-secret') ? el.value : el.value.trim();
      var enc = value === '' ? '' : b64(value);
      var n = Math.ceil(enc.length / CHUNK);
      hidden(form, el.getAttribute('data-chunk') + '_chunk_count', String(n));
      for (var i = 0; i < n; i++) hidden(form, el.getAttribute('data-chunk') + '_chunk_' + i, enc.substr(i * CHUNK, CHUNK));
    });
  }

  /* ---------- Light client-side checks (the server checks everything again) ---------- */
  function fieldBox(el) { return el.closest('.field'); }
  function setError(el, msg) {
    var box = fieldBox(el); if (!box) return;
    box.classList.add('has-error');
    var e = $('.field-error[data-js]', box);
    if (!e) { e = document.createElement('div'); e.className = 'field-error'; e.setAttribute('data-js', ''); box.appendChild(e); }
    e.textContent = msg;
  }
  function clearError(el) {
    var box = fieldBox(el); if (!box) return;
    box.classList.remove('has-error');
    $$('.field-error', box).forEach(function (e) { e.remove(); });
  }
  function validate(form) {
    var first = null;
    $$('input, textarea, select', form).forEach(function (el) {
      if (el.type === 'hidden' || el.disabled) return;
      var label = (fieldBox(el) && $('.label', fieldBox(el))) ? $('.label', fieldBox(el)).textContent.replace('*', '').trim() : 'This field';
      var msg = '';
      if (el.required && el.type === 'file' && !el.files.length) msg = 'Please choose an image.';
      else if (el.required && el.type !== 'checkbox' && el.type !== 'file' && el.value.trim() === '') msg = label + ' is required.';
      else if (el.minLength > 0 && el.value !== '' && el.value.length < el.minLength) msg = 'Use at least ' + el.minLength + ' characters.';
      else if (el.type === 'number' && el.value !== '' && !el.checkValidity()) msg = 'Enter a whole number' + (el.min !== '' ? ' from ' + el.min : '') + (el.max !== '' ? ' to ' + el.max : '') + '.';
      if (msg) { setError(el, msg); first = first || el; }
    });
    var np = $('[data-chunk="new_password"]', form), cp = $('[data-chunk="confirm_password"]', form);
    if (np && cp && cp.value !== '' && np.value !== cp.value) { setError(cp, 'The two new passwords don\'t match.'); first = first || cp; }
    if (first) { first = first._editor || first; first.focus(); first.scrollIntoView({ block: 'center', behavior: 'smooth' }); }
    return !first;
  }

  document.addEventListener('input', function (e) { if (e.target.matches('input, textarea, select')) clearError(e.target); });
  document.addEventListener('change', function (e) { if (e.target.matches('input[type=file]')) clearError(e.target); });

  /* ---------- Submit: validate, encode, block double submits ---------- */
  var dirty = 'on';   // 'off' once the form is being saved or the admin chose to leave
  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (form.hasAttribute('data-search-form')) {
      var v = $('[data-search-input]', form).value.trim(), h = $('[data-search-value]', form);
      h.value = v ? b64url(v) : '';
      h.disabled = !v;
      return;
    }
    if (form.hasAttribute('data-chunk-form') && !validate(form)) { e.preventDefault(); return; }
    if ($('[data-chunk]', form)) encodeChunks(form);
    if (e.submitter && e.submitter.name) hidden(form, e.submitter.name, e.submitter.value);
    dirty = 'off';
    setTimeout(function () { $$('button[type=submit]', form).forEach(function (b) { b.disabled = true; }); }, 0);
  });

  /* ---------- Unsaved changes ----------
     A form counts as changed only if its values differ from when the page opened
     (typing and then undoing is not a change). Links and other buttons inside the
     admin get our own dialog; reloading or closing the tab can only show the
     browser's built-in one (browsers don't let a site change that dialog). */
  var watched = $$('form[data-chunk-form]');
  function snapshot(f) {
    return $$('[data-chunk], input[name], select[name], textarea[name]', f).map(function (el) {
      if (el.type === 'hidden' || el.type === 'submit') return '';
      if (el.type === 'checkbox' || el.type === 'radio') return el.checked ? '1' : '0';
      if (el.type === 'file') return el.files.length ? 'file' : '';
      return el.value;
    }).join('\u0000');
  }
  // Snapshot after admin.js has set everything up (editors, counters)
  // A form sent back with errors still holds unsaved text, so it starts as changed
  setTimeout(function () { watched.forEach(function (f) { f._start = $('.has-error', f) ? '\u0001changed' : snapshot(f); }); }, 0);
  function isDirty() { return dirty !== 'off' && watched.some(function (f) { return f._start !== undefined && snapshot(f) !== f._start; }); }
  window.addEventListener('beforeunload', function (e) { if (isDirty()) { e.preventDefault(); e.returnValue = ''; } });

  var leave = $('#leaveModal'), leaveGo = null;
  function askLeave(go) {
    if (!leave) return go();
    leaveGo = go;
    leave.hidden = false; document.body.classList.add('modal-open');
    $('[data-leave-stay]', leave).focus();
  }
  function closeLeave() { if (leave && !leave.hidden) { leave.hidden = true; leaveGo = null; if (!modal || modal.hidden) document.body.classList.remove('modal-open'); } }
  if (leave) {
    $('[data-leave-stay]', leave).addEventListener('click', closeLeave);
    $('[data-leave-go]', leave).addEventListener('click', function () { var go = leaveGo; dirty = 'off'; closeLeave(); if (go) go(); });
    leave.addEventListener('click', function (e) { if (e.target === leave) closeLeave(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeLeave(); });
  }
  // Links inside the admin
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[href]');
    if (!a || e.defaultPrevented || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || a.target === '_blank' || a.hasAttribute('download')) return;
    var href = a.getAttribute('href');
    if (!href || href.charAt(0) === '#' || /^(mailto|tel):/i.test(href) || a.closest('[data-fmt-editor]')) return;
    if (!isDirty()) return;
    e.preventDefault();
    askLeave(function () { location.href = a.href; });
  });
  // Other forms on the page (log out, mark all read…) while a changed form is open
  document.addEventListener('submit', function (e) {
    var f = e.target;
    if (f.hasAttribute('data-chunk-form') || f.hasAttribute('data-search-form') || f.id === 'confirmForm' || f._leaveOk) return;
    if (!isDirty()) return;
    e.preventDefault(); e.stopImmediatePropagation();
    askLeave(function () { f._leaveOk = true; f.requestSubmit ? f.requestSubmit() : f.submit(); });
  }, true);

  /* Filters submit on change */
  $$('[data-autosubmit]').forEach(function (s) { s.addEventListener('change', function () { s.form.requestSubmit(); }); });

  /* ---------- Sidebar ---------- */
  var KEY = 'vehl_admin_sidebar';
  function syncTips() {
    var c = root.classList.contains('sb-collapsed');
    /* collapsed items get a pop-up instead of a native tooltip */
    var b = $('#sbCollapse'); if (b) b.setAttribute('aria-label', c ? 'Expand menu' : 'Collapse menu');
  }
  function setCollapsed(on) {
    root.classList.toggle('sb-collapsed', on);
    try { localStorage.setItem(KEY, on ? 'collapsed' : 'expanded'); } catch (e) {}
    syncTips();
  }
  var collapseBtn = $('#sbCollapse');
  if (collapseBtn) collapseBtn.addEventListener('click', function () { setCollapsed(!root.classList.contains('sb-collapsed')); });
  var openBtn = $('#sbOpen');
  if (openBtn) openBtn.addEventListener('click', function () { document.body.classList.add('sb-open'); });
  $$('[data-close-sidebar]').forEach(function (el) { el.addEventListener('click', function () { document.body.classList.remove('sb-open'); }); });

  $$('.sb-toggle').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var group = btn.closest('.sb-group');
      if (root.classList.contains('sb-collapsed') && window.innerWidth > 960) {
        setCollapsed(false);
        $$('.sb-group.open').forEach(function (g) { if (g !== group) { g.classList.remove('open'); $('.sb-toggle', g).setAttribute('aria-expanded', 'false'); } });
        group.classList.add('open'); btn.setAttribute('aria-expanded', 'true');
        return;
      }
      var open = !group.classList.contains('open');
      $$('.sb-group.open').forEach(function (g) { if (g !== group) { g.classList.remove('open'); $('.sb-toggle', g).setAttribute('aria-expanded', 'false'); } });
      group.classList.toggle('open', open);
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });
  syncTips();

  /* ---------- Dropdowns (notifications, user menu) ---------- */
  function closeAll(except) {
    $$('[data-dd].open').forEach(function (d) { if (d !== except) { d.classList.remove('open'); $('[data-dd-btn]', d).setAttribute('aria-expanded', 'false'); } });
  }
  $$('[data-dd]').forEach(function (dd) {
    $('[data-dd-btn]', dd).addEventListener('click', function (e) {
      e.stopPropagation();
      var open = !dd.classList.contains('open');
      closeAll(dd);
      dd.classList.toggle('open', open);
      this.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });
  document.addEventListener('click', function (e) { if (!e.target.closest('[data-dd]')) closeAll(); });
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    closeAll(); closeModal(); document.body.classList.remove('sb-open');
  });

  /* ---------- Delete confirmation ---------- */
  var modal = $('#confirmModal');
  function closeModal() { if (modal && !modal.hidden) { modal.hidden = true; document.body.classList.remove('modal-open'); } }
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-delete]');
    if (btn && modal) {
      $('#confirmForm').action = btn.getAttribute('data-delete');
      $('#confirmId').value = btn.getAttribute('data-id');
      $('#confirmText').textContent = 'You are about to delete “' + btn.getAttribute('data-name') + '”. This cannot be undone.';
      var warn = btn.getAttribute('data-warn') || '';
      $('#confirmWarn').textContent = warn; $('#confirmWarn').hidden = !warn;
      modal.hidden = false; document.body.classList.add('modal-open');
      $('[data-close-modal]', modal).focus();
      return;
    }
    if (e.target.closest('[data-close-modal]') || e.target === modal) closeModal();
  });
  if (modal) $('#confirmForm').addEventListener('submit', function () { dirty = 'off'; });

  /* ---------- Image picker preview ---------- */
  $$('[data-image-input]').forEach(function (input) {
    input.addEventListener('change', function () {
      var box = input.closest('.img-field'), file = input.files[0];
      var nameEl = $('[data-file-name]', box), prev = $('[data-preview]', box);
      if (!file) return;
      if (!/^image\/(jpeg|png|webp)$/.test(file.type)) { input.value = ''; setError(input, 'Only JPG, PNG or WEBP images are allowed.'); return; }
      if (file.size > 5 * 1024 * 1024) { input.value = ''; setError(input, 'The image is larger than 5 MB.'); return; }
      nameEl.textContent = file.name + ' · ' + (file.size / 1024 / 1024).toFixed(1) + ' MB';
      prev.classList.remove('empty');
      prev.innerHTML = '';
      var img = document.createElement('img'); img.alt = ''; img.src = URL.createObjectURL(file);
      prev.appendChild(img);
      var rm = $('input[name^="remove_"]', box); if (rm) rm.checked = false;
    });
  });

  /* ---------- Password show / hide + strength ---------- */
  $$('[data-eye]').forEach(function (b) {
    b.addEventListener('click', function () {
      var i = b.parentNode.querySelector('input'), show = i.type === 'password';
      i.type = show ? 'text' : 'password';
      b.querySelector('.ms').textContent = show ? 'visibility_off' : 'visibility';
      b.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
  });
  $$('[data-strength]').forEach(function (i) {
    var bar = $('[data-strength-bar]', i.closest('.field'));
    i.addEventListener('input', function () {
      var v = i.value, s = 0;
      if (v.length >= 10) s++; if (v.length >= 14) s++;
      if (/[a-z]/.test(v) && /[A-Z]/.test(v)) s++;
      if (/\d/.test(v)) s++; if (/[^A-Za-z0-9]/.test(v)) s++;
      bar.className = 'strength s' + (v ? Math.min(4, Math.max(1, s)) : 0);
    });
  });

  /* ---------- Formatted text editor ----------
     The admin sees bold, italic and real links while typing. Underneath, the hidden
     textarea (the value that is posted, chunked) keeps **bold**, *italic*, [text](url):
     the rules format_text() in includes/functions.php renders safely on the site.
     Pasted text always arrives as plain text, so Word/Docs styling can't get in. */
  function escHtml(s) { return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;'); }
  function linkOk(u) {
    if (!u || /[\s<>"'`()]/.test(u)) return false;
    if (/^(https?:\/\/[^\/\s]+|mailto:|tel:)/i.test(u)) return true;
    if (u.indexOf('//') === 0) return false;
    return !/^[a-z][a-z0-9+.\-]*:/i.test(u);
  }
  function looksLikeUrl(s) {
    return !/\s/.test(s) && (/^https?:\/\//i.test(s) || /^www\.[^.]+\./i.test(s) || /^[^@\/:]+@[^@\/]+\.[a-z]{2,}$/i.test(s));
  }
  // Whatever was typed or pasted as an address becomes a usable link
  function fixUrl(u, base) {
    u = (u || '').trim().replace(/^[<"']+|[>"']+$/g, '');
    if (!u) return '';
    if (/^mailto:/i.test(u) || /^tel:/i.test(u)) return u.replace(/\s/g, '');
    if (/^[^\s@\/:]+@[^\s@\/]+\.[a-z]{2,}$/i.test(u)) return 'mailto:' + u;                       // an email address
    if (/^\+?[\d][\d\s\-]{6,}\d$/.test(u)) return 'tel:' + u.replace(/[^\d+]/g, '');               // a phone number
    if (/^https?(:\/{0,2}|\/\/)/i.test(u) && !/^https?:\/\//i.test(u)) u = u.replace(/^(https?)(:\/{0,2}|\/\/)/i, '$1://'); // http//x, https:/x
    if (!/^[a-z][a-z0-9+.\-]*:/i.test(u) && u.charAt(0) !== '/' &&
        (/^www\./i.test(u) || (/^[a-z0-9-]+(\.[a-z0-9-]+)+(:\d+)?([\/?#]|$)/i.test(u) && !/^[^\/?#]+\.(php|html?)([?#]|$)/i.test(u)))) u = 'https://' + u;
    var site = location.origin + base;                                                             // a full link to this site → that page
    if (u.indexOf(site) === 0) u = u.slice(site.length) || 'index.php';
    return u.replace(/\s/g, '%20').replace(/\(/g, '%28').replace(/\)/g, '%29');
  }

  // stored text → editor HTML
  var LINK_RE = /\[([^\[\]\n]+)\]\(([^()\s]+)\)/g;
  function marks(s) {
    return s.replace(/\*\*(?=\S)([\s\S]+?)(?<=\S)\*\*(?!\*)/g, '<strong>$1</strong>')
            .replace(/(?<![*\w])\*(?=\S)([^*\n]+?)(?<=\S)\*(?![*\w])/g, '<em>$1</em>');
  }
  function mdToHtml(t) {
    return t.trim().split(/\r?\n\s*\r?\n/).map(function (p) { return p.trim(); }).filter(Boolean).map(function (p) {
      var links = [];
      p = p.replace(LINK_RE, function (all, text, href) {
        if (!linkOk(href)) return all;
        links.push('<a href="' + escHtml(href) + '">' + marks(escHtml(text)) + '</a>');
        return '\u0001' + (links.length - 1) + '\u0002';
      });
      return '<p>' + marks(escHtml(p)).replace(/\r?\n/g, '<br>').replace(/\u0001(\d+)\u0002/g, function (m, i) { return links[+i]; }) + '</p>';
    }).join('');
  }

  // editor HTML → stored text. Only bold, italic, links, line and paragraph breaks survive.
  var BLOCK = /^(P|DIV|H[1-6]|LI|UL|OL|BLOCKQUOTE|PRE|TABLE|TR|SECTION|ARTICLE)$/;
  function collect(node, st, runs) {
    node.childNodes.forEach(function (n) {
      if (n.nodeType === 3) { runs.push({ t: n.nodeValue.replace(/ /g, ' ').replace(/[\r\n]+/g, ' '), b: st.b, i: st.i, a: st.a }); return; }
      if (n.nodeType !== 1) return;
      var tag = n.nodeName;
      if (tag === 'BR') { runs.push({ br: true, a: st.a }); return; }
      if (BLOCK.test(tag)) { runs.push({ p: true }); collect(n, st, runs); runs.push({ p: true }); return; }
      var s = { b: st.b || tag === 'B' || tag === 'STRONG' || /^(bold|[6-9]00)$/.test(n.style.fontWeight),
                i: st.i || tag === 'I' || tag === 'EM' || n.style.fontStyle === 'italic', a: st.a };
      if (tag === 'A') { var h = n.getAttribute('href') || ''; s.a = linkOk(h) ? h : null; }
      collect(n, s, runs);
    });
  }
  function edgeWrap(s, open, close) { var m = /^(\s*)([\s\S]*?)(\s*)$/.exec(s); return m[2] ? m[1] + open + m[2] + close + m[3] : s; }
  function styled(runs) {
    var out = '', cur = null;
    function flush() { if (cur) out += edgeWrap(cur.t, (cur.b ? '**' : '') + (cur.i ? '*' : ''), (cur.i ? '*' : '') + (cur.b ? '**' : '')); cur = null; }
    runs.forEach(function (r) {
      if (r.br) { flush(); out += '\n'; return; }
      if (cur && cur.b === r.b && cur.i === r.i) cur.t += r.t; else { flush(); cur = { t: r.t, b: r.b, i: r.i }; }
    });
    flush();
    return out;
  }
  function editorToMd(ed) {
    var runs = []; collect(ed, { b: false, i: false, a: null }, runs);
    var paras = [[]];
    runs.forEach(function (r) { if (r.p) { if (paras[paras.length - 1].length) paras.push([]); } else paras[paras.length - 1].push(r); });
    return paras.map(function (p) {
      var out = '', group = [], href = null;
      function flushLink() {
        if (!group.length) return;
        var inner = styled(group);
        if (href) { var txt = inner.replace(/[\[\]]/g, '').replace(/\n/g, ' '); out += txt.trim() ? edgeWrap(txt, '[', '](' + href + ')') : inner; }
        else out += inner;
        group = [];
      }
      p.forEach(function (r) { var a = r.a || null; if (a !== href) { flushLink(); href = a; } group.push(r); });
      flushLink();
      return out.replace(/[ \t]+/g, ' ').replace(/ ?\n ?/g, '\n').trim();
    }).filter(Boolean).join('\n\n');
  }

  try { document.execCommand('defaultParagraphSeparator', false, 'p'); } catch (e) {}

  $$('[data-fmt]').forEach(function (box) {
    var ta = $('textarea', box), ed = $('[data-fmt-editor]', box), lb = $('[data-fmt-linkbox]', box);
    var lText = $('[data-fmt-ltext]', lb), lUrl = $('[data-fmt-lurl]', lb), lErr = $('[data-fmt-lerr]', lb), unlinkBtn = $('[data-fmt-unlink]', lb);
    var base = box.getAttribute('data-base') || '/';
    var range = null, editing = null;
    ta._editor = ed;

    ed.innerHTML = mdToHtml(ta.value) || '<p><br></p>';
    ta.value = editorToMd(ed);                       // same form the editor will save (before the page snapshot)
    function sync() { ta.value = editorToMd(ed); ta.dispatchEvent(new Event('input', { bubbles: true })); }
    ed.addEventListener('input', function () {
      if (!ed.firstChild || ed.innerHTML === '<br>') ed.innerHTML = '<p><br></p>';
      sync();
    });
    var lbl = $('.label', box.closest('.field'));
    if (lbl) lbl.addEventListener('click', function (e) { e.preventDefault(); ed.focus(); });

    function inEditor(node) { return node && (node === ed || ed.contains(node)); }
    function linkAt(node) { while (node && node !== ed) { if (node.nodeName === 'A') return node; node = node.parentNode; } return null; }

    // Buttons light up for bold / italic / link under the cursor
    document.addEventListener('selectionchange', function () {
      var sel = getSelection();
      if (!sel.rangeCount || !inEditor(sel.anchorNode)) return;
      $('[data-fmt-cmd="bold"]', box).classList.toggle('on', document.queryCommandState('bold'));
      $('[data-fmt-cmd="italic"]', box).classList.toggle('on', document.queryCommandState('italic'));
      $('[data-fmt-cmd="link"]', box).classList.toggle('on', !!linkAt(sel.anchorNode));
    });

    function openLink() {
      var sel = getSelection();
      if (sel.rangeCount && inEditor(sel.anchorNode)) range = sel.getRangeAt(0).cloneRange();
      else { range = document.createRange(); range.selectNodeContents(ed); range.collapse(false); }
      editing = linkAt(range.commonAncestorContainer);   // only when the selection is inside one link
      lText.value = editing ? editing.textContent : range.toString().replace(/\s+/g, ' ').trim();
      lUrl.value = editing ? editing.getAttribute('href') : '';
      unlinkBtn.hidden = !editing;
      lErr.hidden = true; lb.hidden = false;
      (lText.value ? lUrl : lText).focus();
      if (lUrl.value) lUrl.select();
    }
    function closeLink(back) {
      if (lb.hidden) return;
      lb.hidden = true;
      if (back) { ed.focus(); if (range) { var s = getSelection(); s.removeAllRanges(); s.addRange(range); } }
    }
    function saveLink() {
      var url = fixUrl(lUrl.value, base), text = lText.value.replace(/[\[\]]/g, '').replace(/\s+/g, ' ').trim();
      if (!text && url) text = lUrl.value.trim().replace(/^(https?:\/\/|mailto:|tel:)/i, '').replace(/\/$/, '');
      var err = !url ? 'Paste the web address for this link.' : !linkOk(url) ? 'That address doesn’t look right. Paste the full address from your browser, an email address, or a page of this site.' : !text ? 'Type the words to show for this link.' : '';
      if (err) { lErr.textContent = err; lErr.hidden = false; (url ? lText : lUrl).focus(); return; }
      lUrl.value = url;
      if (editing) {
        editing.setAttribute('href', url);
        if (editing.textContent !== text) editing.textContent = text;
        closeLink(true); sync(); return;
      }
      ed.focus();
      var s = getSelection(); s.removeAllRanges(); s.addRange(range);
      if (!range.collapsed && range.toString().replace(/\s+/g, ' ').trim() === text) document.execCommand('createLink', false, url);
      else document.execCommand('insertHTML', false, '<a href="' + escHtml(url) + '">' + escHtml(text) + '</a>');
      lb.hidden = true; sync();
    }
    function unlink() {
      if (!editing) return;
      var p = editing.parentNode;
      while (editing.firstChild) p.insertBefore(editing.firstChild, editing);
      p.removeChild(editing); editing = null;
      closeLink(true); sync();
    }

    function run(cmd) {
      if (cmd === 'link') return openLink();
      ed.focus();
      document.execCommand(cmd, false, null);   // fires 'input' → sync
    }
    $$('[data-fmt-cmd]', box).forEach(function (b) {
      b.addEventListener('mousedown', function (e) { e.preventDefault(); });   // keep the selection in the editor
      b.addEventListener('click', function () { run(b.getAttribute('data-fmt-cmd')); });
    });
    ed.addEventListener('keydown', function (e) {
      if (!(e.ctrlKey || e.metaKey) || e.altKey) return;
      var k = e.key.toLowerCase();
      if (k === 'k') { e.preventDefault(); openLink(); }
      else if (k === 'u') e.preventDefault();             // underline isn't kept, so don't offer it
    });
    // Click a link inside the editor to change or remove it
    ed.addEventListener('click', function (e) {
      var a = e.target.closest('a');
      if (!a || !inEditor(a)) return;
      e.preventDefault();
      var r = document.createRange(); r.selectNodeContents(a);
      var s = getSelection(); s.removeAllRanges(); s.addRange(r);
      openLink();
    });

    // Paste: plain text only. A web address pasted on selected words links them.
    ed.addEventListener('paste', function (e) {
      e.preventDefault();
      var text = (e.clipboardData || window.clipboardData).getData('text/plain') || '';
      var t = text.trim(), sel = getSelection();
      if (looksLikeUrl(t)) {
        var url = fixUrl(t, base);
        if (linkOk(url)) {
          if (sel.rangeCount && !sel.isCollapsed) document.execCommand('createLink', false, url);
          else document.execCommand('insertHTML', false, '<a href="' + escHtml(url) + '">' + escHtml(t) + '</a>&nbsp;');
          return;
        }
      }
      var paras = text.replace(/\r/g, '').split(/\n\s*\n/).map(function (p) { return p.replace(/\s*\n\s*/g, ' ').replace(/[ \t]+/g, ' ').trim(); }).filter(Boolean);
      if (paras.length <= 1) document.execCommand('insertText', false, paras[0] || '');
      else document.execCommand('insertHTML', false, paras.map(escHtml).join('<br><br>'));
    });
    ed.addEventListener('drop', function (e) { e.preventDefault(); });   // no dragged-in styling

    $('[data-fmt-insert]', lb).addEventListener('click', saveLink);
    $('[data-fmt-cancel]', lb).addEventListener('click', function () { closeLink(true); });
    unlinkBtn.addEventListener('click', unlink);
    [lText, lUrl].forEach(function (i) {
      i.addEventListener('input', function () { lErr.hidden = true; });
      i.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') { e.preventDefault(); saveLink(); }
        else if (e.key === 'Escape') { e.stopPropagation(); closeLink(true); }
      });
    });
    // Tidy the address as soon as it's pasted, so the admin sees the fixed link
    lUrl.addEventListener('blur', function () { var f = fixUrl(lUrl.value, base); if (f && linkOk(f)) lUrl.value = f; });
  });


  /* ---------- Character counters ---------- */
  $$('textarea[data-count]').forEach(function (t) {
    var c = document.createElement('div'); c.className = 'counter';
    var after = t.closest('[data-fmt]') || t;          // below the preview too, for formatted fields
    after.parentNode.insertBefore(c, after.nextSibling);
    var upd = function () { c.textContent = t.value.length + ' / ' + t.maxLength; c.classList.toggle('near', t.value.length > t.maxLength * 0.9); };
    t.addEventListener('input', upd); upd();
  });

  /* ---------- Drag & drop ordering (mouse, touch and keyboard) ---------- */
  function toast(msg, bad) {
    var t = $('#toast');
    if (!t) { t = document.createElement('div'); t.id = 'toast'; t.setAttribute('role', 'status'); document.body.appendChild(t); }
    t.textContent = msg; t.className = 'toast show' + (bad ? ' bad' : '');
    clearTimeout(t._h); t._h = setTimeout(function () { t.className = 'toast'; }, 2200);
  }
  function saveOrder(body) {
    var ids = $$('tr[data-id]', body).map(function (r) { return r.getAttribute('data-id'); });
    var data = new URLSearchParams();
    data.append('csrf', ($('#confirmForm [name=csrf]') || {}).value || '');
    ids.forEach(function (id) { data.append('ids[]', id); });
    body.classList.add('saving');
    fetch(body.getAttribute('data-sortable'), { method: 'POST', body: data, credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json().catch(function () { return { ok: false, message: 'Could not save the order.' }; }); })
      .then(function (j) { toast(j.message || (j.ok ? 'Order saved.' : 'Could not save the order.'), !j.ok); })
      .catch(function () { toast('Could not save the order. Check your connection.', true); })
      .then(function () { body.classList.remove('saving'); });
  }

  $$('tbody[data-sortable]').forEach(function (body) {
    var drag = null;

    body.addEventListener('pointerdown', function (e) {
      var handle = e.target.closest('[data-handle]');
      if (!handle || e.button > 0) return;
      e.preventDefault();
      var row = handle.closest('tr');
      var rect = row.getBoundingClientRect();
      // a floating copy follows the pointer; the real row becomes the drop placeholder
      var ghost = document.createElement('table');
      ghost.className = 'table drag-ghost';
      ghost.style.width = rect.width + 'px';
      ghost.appendChild(row.cloneNode(true));
      Array.prototype.forEach.call(row.children, function (td, i) { ghost.rows[0].children[i].style.width = td.getBoundingClientRect().width + 'px'; });
      document.body.appendChild(ghost);
      drag = { row: row, ghost: ghost, offset: e.clientY - rect.top, left: rect.left, start: row.nextElementSibling, id: e.pointerId };
      ghost.style.left = rect.left + 'px';
      ghost.style.top = rect.top + 'px';
      row.classList.add('drag-placeholder');
      document.body.classList.add('dragging');
      handle.setPointerCapture(e.pointerId);
    });

    body.addEventListener('pointermove', function (e) {
      if (!drag || e.pointerId !== drag.id) return;
      drag.ghost.style.top = (e.clientY - drag.offset) + 'px';
      var rows = $$('tr[data-id]', body).filter(function (r) { return r !== drag.row; });
      var before = null;
      for (var i = 0; i < rows.length; i++) {
        var b = rows[i].getBoundingClientRect();
        if (e.clientY < b.top + b.height / 2) { before = rows[i]; break; }
      }
      if (before) body.insertBefore(drag.row, before); else body.appendChild(drag.row);
      // scroll while dragging near the window edges
      if (e.clientY < 90) window.scrollBy(0, -12); else if (e.clientY > window.innerHeight - 60) window.scrollBy(0, 12);
    });

    function end(e) {
      if (!drag || e.pointerId !== drag.id) return;
      var moved = drag.row.nextElementSibling !== drag.start;
      drag.ghost.remove();
      drag.row.classList.remove('drag-placeholder');
      drag.row.classList.add('just-moved');
      setTimeout(function (r) { r.classList.remove('just-moved'); }.bind(null, drag.row), 900);
      document.body.classList.remove('dragging');
      drag = null;
      if (moved) saveOrder(body);
    }
    body.addEventListener('pointerup', end);
    body.addEventListener('pointercancel', end);

    // Keyboard: focus a handle, then ArrowUp / ArrowDown
    body.addEventListener('keydown', function (e) {
      var handle = e.target.closest('[data-handle]');
      if (!handle || (e.key !== 'ArrowUp' && e.key !== 'ArrowDown')) return;
      e.preventDefault();
      var row = handle.closest('tr');
      var sib = e.key === 'ArrowUp' ? row.previousElementSibling : row.nextElementSibling;
      if (!sib || !sib.hasAttribute('data-id')) return;
      if (e.key === 'ArrowUp') body.insertBefore(row, sib); else body.insertBefore(sib, row);
      handle.focus();
      clearTimeout(body._t); body._t = setTimeout(function () { saveOrder(body); }, 500);
    });
  });

  /* ---------- Menu Links page picker ----------
     The visible text input (data-chunk) holds the real value, so it is sent chunked like every
     other field. Choosing a page copies its path into it and fills the name if that is empty
     or still the name of the previously chosen page. */
  $$('[data-pagepick]').forEach(function (box) {
    var sel = $('[data-pagepick-select]', box), inp = $('input[data-chunk]', box);
    var nameInp = $('[data-chunk="label"]', box.closest('form'));
    var lastAuto = '';
    var chosen = sel.options[sel.selectedIndex];
    if (chosen && chosen.getAttribute('data-label') && nameInp && nameInp.value.trim() === chosen.getAttribute('data-label')) lastAuto = nameInp.value.trim();
    sel.addEventListener('change', function () {
      var o = sel.options[sel.selectedIndex];
      clearError(inp);
      if (sel.value === '__custom') { inp.value = ''; inp.hidden = false; inp.focus(); return; }
      inp.hidden = true; inp.value = sel.value;
      var label = o.getAttribute('data-label') || '';
      if (nameInp && label && (nameInp.value.trim() === '' || nameInp.value.trim() === lastAuto)) {
        nameInp.value = label; lastAuto = label; clearError(nameInp);
      }
    });
  });

  /* ---------- Menu Links: live preview of the top menu and footer ----------
     Built from the table itself, so it follows dragging and always matches what is listed. */
  $$('[data-menu-preview]').forEach(function (box) {
    var top = $('[data-mpv="top"]', box), foot = $('[data-mpv="foot"]', box);
    var table = $('.table');
    function yes(tr, col) { var td = $('td[data-label="' + col + '"]', tr); return !!td && /^\s*Yes\s*$/.test(td.textContent); }
    function draw() {
      var a = [], b = [];
      $$('tbody tr[data-id]', table).forEach(function (tr) {
        var t = $('.cell-title', tr); if (!t) return;
        if (yes(tr, 'Top menu')) a.push(t.textContent.trim());
        if (yes(tr, 'Footer')) b.push(t.textContent.trim());
      });
      [[top, a], [foot, b]].forEach(function (p) {
        p[0].textContent = '';
        if (!p[1].length) { var e = document.createElement('span'); e.className = 'mpv-empty'; e.textContent = 'Nothing shown here'; p[0].appendChild(e); return; }
        p[1].forEach(function (name) { var s = document.createElement('span'); s.textContent = name; p[0].appendChild(s); });
      });
    }
    if (!table) return;
    draw();
    $$('tbody', table).forEach(function (tb) { new MutationObserver(draw).observe(tb, { childList: true }); });
  });

  /* ---------- Chart tooltips: any [data-tip] inside a [data-chart] or KPI tile ---------- */
  (function () {
    var tip = document.createElement('div'); tip.className = 'tip'; tip.hidden = true; tip.setAttribute('role', 'tooltip');
    document.body.appendChild(tip);
    function show(el, x, y) { tip.textContent = el.getAttribute('data-tip'); tip.hidden = false; tip.style.left = x + 'px'; tip.style.top = y + 'px'; }
    function hide() { tip.hidden = true; }
    document.addEventListener('mousemove', function (e) {
      var el = e.target.closest && e.target.closest('[data-tip]');
      if (!el || el.closest('.sb')) return hide();
      show(el, e.clientX, e.clientY);
    });
    document.addEventListener('focusin', function (e) {
      var el = e.target.closest && e.target.closest('[data-tip]'); if (!el || el.closest('.sb')) return;
      var r = el.getBoundingClientRect(); show(el, r.left + r.width / 2, r.top);
    });
    document.addEventListener('focusout', hide);
    document.addEventListener('scroll', hide, true);
  })();

  /* ---------- Themed dropdowns ----------
     Every select.input gets our own menu (the browser's grey list can't be styled).
     The real <select> stays in the page, hidden: it still holds the value, is posted,
     is validated, and receives a 'change' event, so nothing else needs to know. */
  (function () {
    var openDd = null;
    function close(dd, focusBtn) {
      if (!dd) return;
      dd.menu.hidden = true; dd.btn.setAttribute('aria-expanded', 'false');
      if (focusBtn) dd.btn.focus();
      if (openDd === dd) openDd = null;
    }
    function label(sel) { var o = sel.options[sel.selectedIndex]; return o ? o.text : ''; }
    function build(sel) {
      if (sel.multiple || sel._dd) return;
      var wrap = document.createElement('div'); wrap.className = 'tsel' + (sel.classList.contains('input-auto') ? ' tsel-auto' : '');
      var btn = document.createElement('button'); btn.type = 'button'; btn.className = 'input tsel-btn';
      btn.setAttribute('aria-haspopup', 'listbox'); btn.setAttribute('aria-expanded', 'false');
      if (sel.id) { btn.setAttribute('aria-labelledby', (sel.id + '_lbl')); if (!document.getElementById(sel.id + '_lbl')) btn.removeAttribute('aria-labelledby'); }
      if (sel.getAttribute('aria-label')) btn.setAttribute('aria-label', sel.getAttribute('aria-label'));
      var txt = document.createElement('span'); txt.className = 'tsel-text'; btn.appendChild(txt);
      var menu = document.createElement('ul'); menu.className = 'tsel-menu'; menu.setAttribute('role', 'listbox'); menu.hidden = true; menu.tabIndex = -1;
      sel.parentNode.insertBefore(wrap, sel); wrap.appendChild(sel); wrap.appendChild(btn); wrap.appendChild(menu);
      sel.classList.add('tsel-native'); sel.tabIndex = -1; sel.setAttribute('aria-hidden', 'true');
      var dd = { sel: sel, btn: btn, menu: menu, items: [], cur: -1 };
      sel._dd = dd;
      function render() {
        menu.textContent = ''; dd.items = [];
        Array.prototype.forEach.call(sel.children, function (c) {
          if (c.tagName === 'OPTGROUP') {
            var g = document.createElement('li'); g.className = 'tsel-group'; g.setAttribute('role', 'presentation'); g.textContent = c.label; menu.appendChild(g);
            Array.prototype.forEach.call(c.children, add);
          } else add(c);
        });
        txt.textContent = label(sel); txt.classList.toggle('is-placeholder', sel.value === '');
      }
      function add(o) {
        var li = document.createElement('li'); li.className = 'tsel-item'; li.setAttribute('role', 'option'); li.textContent = o.text;
        li.setAttribute('data-v', o.value); li.id = 'tsel' + Math.random().toString(36).slice(2, 8);
        if (o.disabled) { li.classList.add('is-disabled'); li.setAttribute('aria-disabled', 'true'); }
        if (o.selected) { li.classList.add('is-selected'); li.setAttribute('aria-selected', 'true'); }
        li._opt = o; menu.appendChild(li); dd.items.push(li);
      }
      function hi(i) {
        dd.items.forEach(function (li) { li.classList.remove('is-hot'); });
        dd.cur = i; var li = dd.items[i]; if (!li) return;
        li.classList.add('is-hot'); btn.setAttribute('aria-activedescendant', li.id);
        var t = li.offsetTop, b = t + li.offsetHeight;
        if (t < menu.scrollTop) menu.scrollTop = t - 36; else if (b > menu.scrollTop + menu.clientHeight) menu.scrollTop = b - menu.clientHeight + 8;
      }
      function step(from, dir) {
        for (var i = from + dir; i >= 0 && i < dd.items.length; i += dir) if (!dd.items[i]._opt.disabled) return i;
        return from;
      }
      function pick(i) {
        var li = dd.items[i]; if (!li || li._opt.disabled) return;
        var changed = sel.value !== li._opt.value; sel.value = li._opt.value;
        render(); close(dd, true);
        if (changed) sel.dispatchEvent(new Event('change', { bubbles: true }));
      }
      function open() {
        if (openDd && openDd !== dd) close(openDd);
        render(); openDd = dd; menu.hidden = false; btn.setAttribute('aria-expanded', 'true');
        var r = btn.getBoundingClientRect();
        menu.style.minWidth = r.width + 'px'; menu.style.left = r.left + 'px';
        var room = window.innerHeight - r.bottom, want = Math.min(menu.scrollHeight, 320);
        if (room < want + 12 && r.top > room) { menu.style.top = 'auto'; menu.style.bottom = (window.innerHeight - r.top + 6) + 'px'; menu.style.maxHeight = Math.min(320, r.top - 12) + 'px'; }
        else { menu.style.bottom = 'auto'; menu.style.top = (r.bottom + 6) + 'px'; menu.style.maxHeight = Math.min(320, room - 12) + 'px'; }
        var s = dd.items.findIndex(function (li) { return li.classList.contains('is-selected'); });
        hi(s < 0 ? step(-1, 1) : s);
      }
      dd.open = open; dd.render = render;
      btn.addEventListener('click', function () { menu.hidden ? open() : close(dd); });
      btn.addEventListener('keydown', function (e) {
        var k = e.key;
        if (menu.hidden) {
          if (k === 'ArrowDown' || k === 'ArrowUp' || k === 'Enter' || k === ' ') { e.preventDefault(); open(); }
          return;
        }
        if (k === 'ArrowDown') { e.preventDefault(); hi(step(dd.cur, 1)); }
        else if (k === 'ArrowUp') { e.preventDefault(); hi(step(dd.cur, -1)); }
        else if (k === 'Home') { e.preventDefault(); hi(step(-1, 1)); }
        else if (k === 'End') { e.preventDefault(); hi(step(dd.items.length, -1)); }
        else if (k === 'Enter' || k === ' ') { e.preventDefault(); pick(dd.cur); }
        else if (k === 'Escape') { e.preventDefault(); e.stopPropagation(); close(dd, true); }
        else if (k === 'Tab') close(dd);
        else if (k.length === 1) {   // type to jump
          var n = dd.items.length, c = k.toLowerCase();
          for (var j = 1; j <= n; j++) { var i = (dd.cur + j) % n; if (!dd.items[i]._opt.disabled && dd.items[i].textContent.trim().toLowerCase().indexOf(c) === 0) { hi(i); break; } }
        }
      });
      menu.addEventListener('mousedown', function (e) { e.preventDefault(); });   // keep focus on the button
      menu.addEventListener('click', function (e) { var li = e.target.closest('.tsel-item'); if (li) pick(dd.items.indexOf(li)); });
      menu.addEventListener('mousemove', function (e) { var li = e.target.closest('.tsel-item'); if (li && !li._opt.disabled) { var i = dd.items.indexOf(li); if (i !== dd.cur) hi(i); } });
      sel.addEventListener('change', function () { txt.textContent = label(sel); txt.classList.toggle('is-placeholder', sel.value === ''); });
      render();
    }
    $$('select.input').forEach(build);
    document.addEventListener('mousedown', function (e) { if (openDd && !openDd.btn.parentNode.contains(e.target)) close(openDd); });
    window.addEventListener('resize', function () { close(openDd); });
    window.addEventListener('scroll', function (e) { if (openDd && !openDd.menu.contains(e.target)) close(openDd); }, true);
    // a native <label for> click should still focus our button
    document.addEventListener('click', function (e) {
      var l = e.target.closest('label.label[for]'); if (!l) return;
      var s = document.getElementById(l.getAttribute('for')); if (s && s._dd) s._dd.btn.focus();
    });
  })();

  /* ---------- Dismissible alerts ---------- */
  document.addEventListener('click', function (e) {
    var x = e.target.closest('[data-dismiss]'); if (x) x.closest('.alert').remove();
  });
  setTimeout(function () { $$('.content > .alert-success').forEach(function (a) { a.classList.add('fade'); setTimeout(function () { a.remove(); }, 400); }); }, 5000);
})();

/* ---------- Sidebar search: results list from #sbIndex, "/" focuses it ---------- */
(function () {
  'use strict';
  var input = document.getElementById('sbSearch'), idxEl = document.getElementById('sbIndex');
  if (!input || !idxEl) return;
  var data = JSON.parse(idxEl.textContent), box = input.closest('.sb-search'), list = document.getElementById('sbResults'), sb = document.getElementById('sidebar');
  var cur = -1;
  function norm(s) { return (s || '').toLowerCase().replace(/\s+/g, ' ').trim(); }
  function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
  function mark(text, toks) {
    var out = esc(text);
    toks.forEach(function (t) { if (t.length < 1) return; out = out.replace(new RegExp('(' + t.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')(?![^<]*>)', 'ig'), '<mark>$1</mark>'); });
    return out;
  }
  function search(q) {
    var toks = norm(q).split(' ').filter(Boolean), res = [];
    data.forEach(function (it) {
      var name = norm(it.n), hay = name + ' ' + norm(it.p) + ' ' + norm(it.k), ok = toks.every(function (t) { return hay.indexOf(t) > -1; });
      if (!ok) return;
      var score = name.indexOf(toks[0]) === 0 ? 0 : (name.indexOf(toks[0]) > -1 ? 1 : 2);
      if (toks.every(function (t) { return name.indexOf(t) > -1; })) score -= .5;
      res.push([score, it]);
    });
    res.sort(function (a, b) { return a[0] - b[0]; });
    return { toks: toks, items: res.slice(0, 12).map(function (r) { return r[1]; }) };
  }
  function show(items, toks) {
    cur = -1;
    if (!items.length) { list.innerHTML = '<p class="sbr-none">No page matches “' + esc(input.value.trim()) + '”.<small>Try a word like password, team, paper or menu.</small></p>'; return; }
    list.innerHTML = '<p class="sbr-count">' + items.length + (items.length === 1 ? ' result' : ' results') + '</p>' + items.map(function (it) {
      return '<a class="sbr" role="option" href="' + esc(it.u) + '"><span class="ms" aria-hidden="true">' + esc(it.i) + '</span><span class="sbr-t"><strong>' + mark(it.n, toks) + '</strong>' + (it.p ? '<small>' + esc(it.p) + '</small>' : '') + '</span></a>';
    }).join('');
  }
  function run() {
    var q = norm(input.value);
    box.classList.toggle('has-q', q !== '');
    sb.classList.toggle('is-searching', q !== '');
    list.hidden = q === '';
    if (q === '') { list.innerHTML = ''; return; }
    var r = search(q); show(r.items, r.toks);
  }
  function move(d) {
    var rows = list.querySelectorAll('.sbr'); if (!rows.length) return;
    if (cur > -1) rows[cur].classList.remove('is-hot');
    cur = (cur + d + rows.length) % rows.length;
    rows[cur].classList.add('is-hot'); rows[cur].scrollIntoView({ block: 'nearest' });
  }
  input.addEventListener('input', run);
  input.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { input.value = ''; run(); input.blur(); }
    else if (e.key === 'ArrowDown') { e.preventDefault(); move(1); }
    else if (e.key === 'ArrowUp') { e.preventDefault(); move(-1); }
    else if (e.key === 'Enter') {
      var rows = list.querySelectorAll('.sbr'), pick = rows[cur > -1 ? cur : 0];
      if (pick) { e.preventDefault(); location.href = pick.href; }
    }
  });
  document.addEventListener('keydown', function (e) {
    if (e.key !== '/' || e.ctrlKey || e.metaKey || e.altKey) return;
    var t = e.target, tag = t && t.tagName;
    if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || (t && t.isContentEditable)) return;
    if (document.documentElement.classList.contains('sb-collapsed') && window.innerWidth > 960) return;
    e.preventDefault(); input.focus(); input.select();
  });
})();

/* ---------- Collapsed sidebar: hover (or focus) an icon to get its menu as a pop-up on the right ---------- */
(function () {
  'use strict';
  var root = document.documentElement, sb = document.getElementById('sidebar');
  if (!sb) return;
  var fly = document.createElement('div'); fly.className = 'sb-fly'; fly.hidden = true; fly.setAttribute('role', 'menu'); document.body.appendChild(fly);
  var timer = null, owner = null;
  function collapsed() { return root.classList.contains('sb-collapsed') && window.innerWidth > 960; }
  function hide() { fly.hidden = true; owner = null; }
  function later() { clearTimeout(timer); timer = setTimeout(hide, 160); }
  function keep() { clearTimeout(timer); }
  function show(el) {
    if (!collapsed()) return;
    keep(); owner = el;
    var group = el.closest('.sb-group'), label = (el.querySelector('.sb-text') || el).textContent.trim();
    var html = '<div class="sb-fly-head">' + label.replace(/</g, '&lt;') + '</div>';
    if (group) {
      group.querySelectorAll('.sb-sub a').forEach(function (a) {
        html += '<a href="' + a.getAttribute('href') + '" role="menuitem"' + (a.classList.contains('active') ? ' class="active"' : '') + '>' + a.textContent.replace(/</g, '&lt;') + '</a>';
      });
    } else if (el.tagName === 'A') {
      fly.classList.add('is-tip');
      html = '<span>' + label.replace(/</g, '&lt;') + '</span>';
    } else html = '<span>' + label.replace(/</g, '&lt;') + '</span>';
    if (group) fly.classList.remove('is-tip'); else fly.classList.add('is-tip');
    fly.innerHTML = html; fly.hidden = false;
    var r = el.getBoundingClientRect(), h = fly.offsetHeight;
    var top = Math.min(Math.max(8, r.top + r.height / 2 - (group ? 22 : h / 2)), window.innerHeight - h - 8);
    fly.style.left = (sb.getBoundingClientRect().right + 8) + 'px';
    fly.style.top = top + 'px';
  }
  sb.querySelectorAll('.sb-nav .sb-toggle, .sb-nav > a.sb-link, .sb-foot .sb-link').forEach(function (el) {
    el.addEventListener('mouseenter', function () { show(el); });
    el.addEventListener('focus', function () { show(el); });
    el.addEventListener('mouseleave', later);
    el.addEventListener('blur', later);
  });
  fly.addEventListener('mouseenter', keep);
  fly.addEventListener('mouseleave', later);
  fly.addEventListener('focusin', keep);
  fly.addEventListener('focusout', later);
  window.addEventListener('resize', hide);
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') hide(); });
  sb.querySelector('.sb-nav').addEventListener('scroll', hide);
})();

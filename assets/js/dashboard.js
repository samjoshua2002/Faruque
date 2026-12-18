/* Dashboard charts, drawn as plain SVG. Data comes from the #dash-data JSON block. */
(function () {
  'use strict';
  var box = document.getElementById('dash-data');
  if (!box) return;
  var D = JSON.parse(box.textContent);
  var still = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  var NS = 'http://www.w3.org/2000/svg';
  var GREEN = '#205a28', GREEN_L = '#5aa66a';

  function mk(n, a, p) { var e = document.createElementNS(NS, n); for (var k in a) e.setAttribute(k, a[k]); if (p) p.appendChild(e); return e; }
  function txt(p, x, y, s, cls, anchor) { var t = mk('text', { x: x, y: y, 'class': cls, 'text-anchor': anchor || 'middle' }, p); t.textContent = s; return t; }
  function grad(defs, id, stops, vertical) {
    var g = mk('linearGradient', { id: id, x1: 0, y1: 0, x2: vertical ? 0 : 1, y2: vertical ? 1 : 0 }, defs);
    stops.forEach(function (s) { mk('stop', { offset: s[0], 'stop-color': s[1], 'stop-opacity': s[2] === undefined ? 1 : s[2] }, g); });
  }
  function grow(draw, ms) {
    if (still) { draw(1); return; }
    var t0 = null; draw(0);
    requestAnimationFrame(function step(ts) { if (t0 === null) t0 = ts; var p = Math.min(1, (ts - t0) / (ms || 800)); draw(1 - Math.pow(1 - p, 3)); if (p < 1) requestAnimationFrame(step); });
  }
  /* smooth line through points that never overshoots (monotone cubic) */
  function smooth(xs, ys) {
    var n = xs.length, m = [], d = [], i;
    if (n < 2) return 'M' + xs[0] + ',' + ys[0];
    for (i = 0; i < n - 1; i++) d.push((ys[i + 1] - ys[i]) / (xs[i + 1] - xs[i]));
    m[0] = d[0]; m[n - 1] = d[n - 2];
    for (i = 1; i < n - 1; i++) m[i] = d[i - 1] * d[i] <= 0 ? 0 : (d[i - 1] + d[i]) / 2;
    for (i = 0; i < n - 1; i++) {
      if (d[i] === 0) { m[i] = 0; m[i + 1] = 0; continue; }
      var a = m[i] / d[i], b = m[i + 1] / d[i], s = a * a + b * b;
      if (s > 9) { var t = 3 / Math.sqrt(s); m[i] = t * a * d[i]; m[i + 1] = t * b * d[i]; }
    }
    var out = 'M' + xs[0].toFixed(1) + ',' + ys[0].toFixed(1);
    for (i = 0; i < n - 1; i++) {
      var h = (xs[i + 1] - xs[i]) / 3;
      out += ' C' + (xs[i] + h).toFixed(1) + ',' + (ys[i] + m[i] * h).toFixed(1) + ' ' + (xs[i + 1] - h).toFixed(1) + ',' + (ys[i + 1] - m[i + 1] * h).toFixed(1) + ' ' + xs[i + 1].toFixed(1) + ',' + ys[i + 1].toFixed(1);
    }
    return out;
  }
  function nice(max) { var s = Math.pow(10, Math.floor(Math.log10(max || 1))), f = max / s; return (f <= 1 ? 1 : f <= 2 ? 2 : f <= 5 ? 5 : 10) * s; }
  function tabs(root, on) {
    root.querySelectorAll('.tabs').forEach(function (tb) {
      var btns = tb.querySelectorAll('[role=tab]');
      btns.forEach(function (b) {
        b.addEventListener('click', function () {
          btns.forEach(function (x) { var s = x === b; x.classList.toggle('is-on', s); x.setAttribute('aria-selected', s ? 'true' : 'false'); });
          on(b);
        });
      });
    });
  }

  /* ---------- KPI sparklines ---------- */
  document.querySelectorAll('.kp-spark').forEach(function (svg, si) {
    var v = svg.getAttribute('data-spark').split(',').map(Number), W = 120, H = 36, max = Math.max.apply(null, v.concat([1]));
    svg.setAttribute('viewBox', '0 0 ' + W + ' ' + H); svg.setAttribute('preserveAspectRatio', 'none');
    var dark = svg.closest('.kp-dark'), defs = mk('defs', {}, svg); grad(defs, 'sp' + si, [[0, dark ? '#ffffff' : GREEN_L, dark ? .22 : .28], [1, dark ? '#ffffff' : GREEN_L, 0]], true);
    var xs = v.map(function (_, i) { return i / (v.length - 1) * W; }), ys = v.map(function (y) { return H - 3 - y / max * (H - 8); });
    var line = smooth(xs, ys);
    mk('path', { d: line + ' L' + W + ',' + H + ' L0,' + H + ' Z', fill: 'url(#sp' + si + ')' }, svg);
    mk('path', { d: line, 'class': 'kp-line' }, svg);
  });

  /* ---------- publications per year: line + dashed average + hover card ---------- */
  var lc = document.getElementById('pub-line');
  if (lc) {
    var years = D.pubs.years, avg = D.pubs.avg, range = 10;
    var card = document.createElement('div'); card.className = 'lc-tip'; card.hidden = true; lc.appendChild(card);
    var draw = function (p) {
      var old = lc.querySelector('svg'); if (old) old.remove();
      var view = range ? years.slice(-range) : years, n = view.length;
      var W = Math.max(300, Math.min(640, lc.clientWidth || 640)), H = W < 500 ? 200 : 220, pl = 30, pr = 12, pt = 14, pb = 26;
      var top = nice(Math.max.apply(null, view.map(function (d) { return d.n; }).concat([avg, 1])) * 1.1);
      var X = function (i) { return pl + (W - pl - pr) * (n === 1 ? .5 : i / (n - 1)); }, Y = function (v) { return pt + (H - pt - pb) * (1 - v / top); };
      var svg = mk('svg', { viewBox: '0 0 ' + W + ' ' + H, 'class': 'lc-svg' });
      var defs = mk('defs', {}, svg);
      grad(defs, 'lcf0', [[0, '#cfe3d4', .9], [1, '#dcebdf', .15]], true);
      grad(defs, 'lcf1', [[0, '#7fbb8c', .7], [1, '#a9d4b2', .1]], true);
      grad(defs, 'lcf2', [[0, '#2f7a3c', .55], [1, '#4f9d5f', .05]], true);
      for (var g = 0; g <= 4; g++) { var gy = Y(top / 4 * g); mk('line', { x1: pl, x2: W - pr, y1: gy, y2: gy, 'class': 'lc-grid' }, svg); txt(svg, pl - 8, gy + 4, Math.round(top / 4 * g), 'lc-ax', 'end'); }
      var step = n > 12 || (W < 500 && n > 6) ? 2 : 1;
      view.forEach(function (d, i) { if ((n - 1 - i) % step === 0) txt(svg, X(i), H - 6, d.y, 'lc-ax'); });
      var xs = view.map(function (_, i) { return X(i); }), ys = view.map(function (d) { return Y(d.n * p); });
      var path = smooth(xs, ys);
      /* three layered hills under the line, like the funnel: each one a lower copy of the curve */
      [[1, 'lcf0'], [.68, 'lcf1'], [.38, 'lcf2']].forEach(function (L) {
        var ly = view.map(function (d) { return Y(d.n * p * L[0]); });
        mk('path', { d: smooth(xs, ly) + ' L' + xs[n - 1] + ',' + Y(0) + ' L' + xs[0] + ',' + Y(0) + ' Z', fill: 'url(#' + L[1] + ')', 'class': 'lc-layer' }, svg);
      });
      mk('line', { x1: pl, x2: W - pr, y1: Y(avg), y2: Y(avg), 'class': 'lc-avg' }, svg);
      mk('path', { d: path, 'class': 'lc-line' }, svg);
      var cur = mk('line', { y1: pt, y2: H - pb, 'class': 'lc-cur', visibility: 'hidden' }, svg);
      var dot = mk('circle', { r: 5, 'class': 'lc-dot', visibility: 'hidden' }, svg);
      var last = mk('circle', { cx: xs[n - 1], cy: ys[n - 1], r: 4.5, 'class': 'lc-dot' }, svg);
      lc.insertBefore(svg, card);
      svg.addEventListener('mousemove', function (e) {
        var r = svg.getBoundingClientRect(), x = (e.clientX - r.left) / r.width * W;
        var i = Math.max(0, Math.min(n - 1, Math.round((x - pl) / (W - pl - pr) * (n - 1))));
        var d = view[i], prev = years[years.indexOf(d) - 1];
        cur.setAttribute('x1', xs[i]); cur.setAttribute('x2', xs[i]); cur.setAttribute('visibility', 'visible');
        dot.setAttribute('cx', xs[i]); dot.setAttribute('cy', Y(d.n)); dot.setAttribute('visibility', 'visible'); last.setAttribute('visibility', 'hidden');
        var diff = prev ? d.n - prev.n : null;
        card.innerHTML = '<b>' + d.y + '</b><div class="lc-row"><i class="lk-solid"></i>This year<strong>' + d.n + '</strong></div>'
          + (prev ? '<div class="lc-row"><i class="lk-gray"></i>' + prev.y + '<strong>' + prev.n + '</strong></div>' : '')
          + (diff !== null ? '<span class="chg chg-' + (diff > 0 ? 'up' : diff < 0 ? 'down' : 'flat') + '">' + (diff > 0 ? '+' : '') + diff + '</span>' : '')
          + (d.v && d.v.length ? '<small>Most in ' + d.v[0][0].replace(/</g, '&lt;') + '</small>' : '');
        card.hidden = false;
        var px = xs[i] / W * r.width, left = px + 14;
        if (left + 200 > r.width) left = px - 214;
        card.style.left = Math.max(0, left) + 'px'; card.style.top = '8px';
      });
      svg.addEventListener('mouseleave', function () { card.hidden = true; cur.setAttribute('visibility', 'hidden'); dot.setAttribute('visibility', 'hidden'); last.setAttribute('visibility', 'visible'); });
    };
    grow(draw);
    var lcW = lc.clientWidth; window.addEventListener('resize', function () { if (Math.abs(lc.clientWidth - lcW) > 40) { lcW = lc.clientWidth; draw(1); } });
    /* the same years as the chart, as a small table: rows of up to 10 years, no sideways scrolling */
    var tbox = document.getElementById('pub-table');
    var drawTable = function () {
      if (!tbox) return;
      var view = range ? years.slice(-range) : years, maxPer = tbox.clientWidth < 520 ? 5 : 11, per = Math.ceil(view.length / Math.ceil(view.length / maxPer)), html = '';
      for (var s0 = 0; s0 < view.length; s0 += per) {
        var part = view.slice(s0, s0 + per), pad = per - part.length, row = function (label, fn) {
          var r = '<tr><th scope="row">' + label + '</th>';
          part.forEach(function (d) { r += fn(d); });
          for (var k = 0; k < pad; k++) r += '<td></td>';
          return r + '</tr>';
        };
        html += '<table class="yt">' + row('Year', function (d) { return '<th scope="col">' + d.y + '</th>'; })
          + row('On website', function (d) { return '<td>' + d.n + '</td>'; })
          + row('Hidden', function (d) { return '<td class="' + (d.off ? 'has' : '') + '">' + (d.off || '–') + '</td>'; }) + '</table>';
      }
      tbox.innerHTML = html;
    };
    drawTable();
    window.addEventListener('resize', drawTable);
    tabs(document.getElementById('pub-card'), function (b) { range = parseInt(b.getAttribute('data-range'), 10); grow(draw); drawTable(); });
  }

  /* ---------- "what is left to fill in": a funnel per kind of content ---------- */
  var flow = document.getElementById('flow'), flowCard = document.getElementById('flow-card');
  if (flow && D.funnels) {
    var W2 = 340, H2 = 220, mid = 112, maxH = 112, cur = 'team', gen = 0, todo = document.getElementById('flow-todo');
    var drawFlow = function (key, instant) {
      cur = key; var my = ++gen;
      /* fill the space the card has: when the chart beside it grows, the funnel grows taller too */
      var bw = flow.clientWidth || W2, bh = flow.clientHeight || H2;
      H2 = Math.max(200, Math.round(bh / bw * W2)); mid = Math.round((H2 - 34) / 2); maxH = Math.min(190, 112 * (H2 - 80) / 142);
      var FN = D.funnels[key], F = FN.st, max0 = F[0][1] || 1, min0 = Math.min.apply(null, F.map(function (f) { return f[1]; }));
      document.getElementById('flow-sub').textContent = FN.sub;
      document.getElementById('flow-pct').textContent = FN.pct + '% complete';
      document.getElementById('flow-pct').className = 'chg ' + (FN.pct >= 90 ? 'chg-up' : FN.pct >= 60 ? 'chg-flat' : 'chg-down');
      document.getElementById('flow-foot').textContent = FN.foot;
      /* the actual items to fix, each opening its edit page */
      todo.innerHTML = '';
      var items = [], left = F[0][1] - F[F.length - 1][1];
      F.forEach(function (f) { (f[3] || []).forEach(function (it) { items.push(it); }); });
      if (!F[0][1]) todo.innerHTML = '<li class="flow-todo-ok">Nothing here yet.</li>';
      else if (!left) todo.innerHTML = '<li class="flow-todo-ok">Everything here is complete.</li>';
      if (items.length) { var hd = document.createElement('li'); hd.className = 'flow-todo-h'; hd.textContent = 'Still to do'; todo.appendChild(hd); }
      items.slice(0, 3).forEach(function (it) {
        var li = document.createElement('li'), a = document.createElement('a'), b = document.createElement('b'), sp = document.createElement('span');
        a.href = it[1]; b.textContent = it[0]; sp.textContent = it[2]; a.appendChild(b); a.appendChild(sp); li.appendChild(a); todo.appendChild(li);
      });
      if (left > 3) { var more = document.createElement('li'), ma = document.createElement('a'); ma.className = 'flow-todo-more'; var worst = null; F.forEach(function (f, i) { if (i && f[2] && (!worst || F[i - 1][1] - f[1] > worst.n)) worst = { n: F[i - 1][1] - f[1], h: f[2] }; }); ma.href = worst ? worst.h : '#'; ma.textContent = 'and ' + (left - Math.min(3, items.length)) + ' more to fill in'; more.appendChild(ma); todo.appendChild(more); }
      flow.setAttribute('aria-label', F.map(function (f) { return f[0] + ' ' + f[1]; }).join(', '));
      var colW = W2 / F.length, xc = function (i) { return colW * i + colW / 2; };
      /* chips carry the exact numbers; the band heights only show the narrowing */
      /* always a funnel: each stage is a bit narrower than the last, and narrower still where items drop out */
      var hs = F.map(function (f, i) { var share = max0 ? f[1] / max0 : .3; return maxH * (1 - .14 * i) * (.5 + .5 * share); });
      /* an S-bend between neighbouring points, flat where it passes through each stage */
      var bend = function (pts) { var d = 'M' + pts[0][0].toFixed(1) + ',' + pts[0][1].toFixed(1); for (var k = 1; k < pts.length; k++) { var mx = (pts[k - 1][0] + pts[k][0]) / 2; d += ' C' + mx.toFixed(1) + ',' + pts[k - 1][1].toFixed(1) + ' ' + mx.toFixed(1) + ',' + pts[k][1].toFixed(1) + ' ' + pts[k][0].toFixed(1) + ',' + pts[k][1].toFixed(1); } return d; };
      var paint = function (p) {
        if (my !== gen) return;   /* a newer drawing has taken over */
        flow.innerHTML = '';
        var svg2 = mk('svg', { viewBox: '0 0 ' + W2 + ' ' + H2, 'class': 'flow-svg' }, flow), defs2 = mk('defs', {}, svg2);
        grad(defs2, 'fl0', [[0, '#dcebdf'], [1, '#cfe3d4']]); grad(defs2, 'fl1', [[0, '#a9d4b2'], [1, '#7fbb8c']]); grad(defs2, 'fl2', [[0, '#4f9d5f'], [1, '#205a28']]);
        /* the bands pour in from the left while they open up from the middle */
        var clip = mk('clipPath', { id: 'flclip' }, defs2);
        mk('rect', { x: 0, y: 0, width: W2 * Math.min(1, p * 1.25), height: H2 }, clip);
        var bands = mk('g', { 'clip-path': 'url(#flclip)' }, svg2), open = .55 + .45 * p;
        /* light see-through layers: a wide flared mouth at the left, bending in at every stage */
        [[1.3, 'fl0', .55], [1.0, 'fl1', .6], [.66, 'fl2', .92]].forEach(function (L) {
          var top = [], bot = [];
          F.forEach(function (_, i) { var h = hs[i] * L[0] * open; top.push([xc(i), mid - h / 2]); bot.push([xc(i), mid + h / 2]); });
          var mouth = hs[0] * L[0] * open * 1.28, tail = hs[F.length - 1] * L[0] * open * .86;
          top.unshift([0, mid - mouth / 2]); top.push([W2, mid - tail / 2]);
          bot.unshift([0, mid + mouth / 2]); bot.push([W2, mid + tail / 2]);
          var bp = bend(bot.slice().reverse()).replace(/^M/, 'L');
          mk('path', { d: bend(top) + ' ' + bp + ' Z', fill: 'url(#' + L[1] + ')', 'fill-opacity': L[2], 'class': 'flow-band' }, bands);
        });
        /* thin stream lines inside the funnel follow the same bends */
        [-.36, -.18, .18, .36].forEach(function (k) {
          var line = F.map(function (_, i) { return [xc(i), mid + hs[i] * k * open]; });
          line.unshift([0, mid + hs[0] * 1.28 * k * open]); line.push([W2, mid + hs[F.length - 1] * .86 * k * open]);
          mk('path', { d: bend(line), 'class': 'flow-stream' }, bands);
        });
        /* a soft light sweeping along the funnel while it fills */
        if (p < 1) { grad(defs2, 'flsh', [[0, '#fff', 0], [.5, '#fff', .35], [1, '#fff', 0]]); mk('rect', { x: W2 * p * 1.25 - 60, y: 0, width: 60, height: H2, fill: 'url(#flsh)', 'clip-path': 'url(#flclip)' }, svg2); }
        F.forEach(function (f, i) {
          var shown = Math.min(1, Math.max(0, p * 1.25 - i / F.length) * F.length);   /* each stage counts up as the band reaches it */
          if (i) mk('line', { x1: colW * i, x2: colW * i, y1: 4, y2: H2 - 40, 'class': 'flow-div' }, svg2);
          var g = mk('g', { 'class': 'flow-chip', opacity: shown ? 1 : 0 }, svg2), label = String(Math.round(f[1] * shown)), w = 18 + String(f[1]).length * 8.5;
          mk('rect', { x: xc(i) - w / 2, y: mid - 12, width: w, height: 24, rx: 12 }, g);
          txt(g, xc(i), mid + 5, label, 'flow-chip-t');
          /* under each stage: its name, then one plain status line */
          txt(svg2, xc(i), H2 - 22, f[0], 'flow-lab');
          var fade = Math.max(0, (p - .75) / .25);
          if (!i) { txt(svg2, xc(i), H2 - 5, 'total', 'flow-state', 'middle').setAttribute('opacity', fade); return; }
          var miss = F[i - 1][1] - f[1];
          if (miss > 0) {
            var a = mk('a', { href: f[2] || '#', 'class': 'flow-miss', opacity: fade }, svg2);
            mk('title', {}, a).textContent = miss + (miss === 1 ? ' item has' : ' items have') + ' no ' + f[0].toLowerCase() + ' yet. Open the list.';
            txt(a, xc(i), H2 - 5, miss + ' left', 'flow-miss-t');
          } else {
            txt(svg2, xc(i), H2 - 5, '✓ all done', 'flow-state flow-state-ok').setAttribute('opacity', fade);
          }
        });
      };
      if (instant) paint(1); else grow(paint, 1300);
    };
    drawFlow('team');
    if (window.ResizeObserver) {
      var lastBox = flow.clientWidth + 'x' + flow.clientHeight;
      new ResizeObserver(function () { var b = flow.clientWidth + 'x' + flow.clientHeight; if (b !== lastBox) { lastBox = b; drawFlow(cur, true); } }).observe(flow);
    }
    tabs(flowCard, function (b) { drawFlow(b.getAttribute('data-funnel')); });
  }

  /* ---------- weekday bars with the average as a dashed target line ---------- */
  var H = D.heat, DAYN = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'], FULL = ['Mondays', 'Tuesdays', 'Wednesdays', 'Thursdays', 'Fridays', 'Saturdays', 'Sundays'];
  var wkCard = document.getElementById('wk-card');
  if (wkCard && H) {
    var wk = document.getElementById('wk'), wkm = 'edits';
    var drawWk = function () {
      var sums = [0, 0, 0, 0, 0, 0, 0]; H[wkm].forEach(function (v, i) { sums[i % 7] += v; });
      var total = sums.reduce(function (a, b) { return a + b; }, 0), top = Math.max.apply(null, sums.concat([1])), peak = sums.indexOf(Math.max.apply(null, sums)), mean = total / 7;
      var html = '<div class="wk-avg" style="bottom:calc(' + (mean / top * 100) + '% * .78 + 22px)"><span>Avg ' + mean.toFixed(1) + '</span></div>';
      sums.forEach(function (s, i) {
        html += '<div class="wk-col' + (i === peak && s ? ' is-peak' : '') + '" data-tip="' + FULL[i] + ' · ' + s + '"><span class="wk-bar" style="--h:' + (s / top * 78) + '%"></span><small>' + DAYN[i] + '</small></div>';
      });
      wk.innerHTML = html;
      wkCard.querySelector('[data-wk-total]').textContent = total;
      wkCard.querySelector('.dc-title').textContent = (wkm === 'enq' ? 'Enquiries' : 'Edits') + ' by weekday';
      document.getElementById('wk-note').textContent = total ? FULL[peak] + ' are the busiest.' : 'Nothing in the last 26 weeks yet.';
    };
    drawWk();
    tabs(wkCard, function (b) { wkm = b.getAttribute('data-wk'); drawWk(); });
  }

  /* ---------- activity: one grid of days that tilts into 3D bars ---------- */
  var heatCard = document.getElementById('heat');
  if (heatCard && H) {
    var stage = document.getElementById('heat-stage'), hv = function (k) { return heatCard.querySelector('[data-h="' + k + '"]'); };
    var start = new Date(H.start + 'T00:00:00');
    var dateOf = function (i) { var d = new Date(start); d.setDate(d.getDate() + i); return d; };
    var fmt = function (d) { return DAYN[(d.getDay() + 6) % 7] + ' ' + d.getDate() + ' ' + d.toLocaleString('en-GB', { month: 'short' }); };
    var LV = ['#e3ebe5', '#cfe6d4', '#a8d5b2', '#7cbf8a', '#4f9d5f'];
    var vals = H.edits, max = Math.max.apply(null, vals.concat([1]));
    var level = function (v) { if (!v) return 0; var r = v / max; return r > .75 ? 4 : r > .5 ? 3 : r > .25 ? 2 : 1; };
    var total = 0, best = 0, bi = -1, run = 0, longest = 0, fi = -1;
    vals.forEach(function (v, i) { total += v; if (v > best) { best = v; bi = i; } if (v && fi < 0) fi = i; run = v ? run + 1 : 0; if (run > longest) longest = run; });
    hv('total').textContent = total; hv('busy').textContent = best; hv('busyd').textContent = bi >= 0 ? '(' + fmt(dateOf(bi)) + ')' : ''; hv('long').textContent = longest;
    heatCard.querySelectorAll('.heat-key i').forEach(function (k, i) { k.style.background = LV[i]; });
    var tipOf = function (i) { return fmt(dateOf(i)) + ' · ' + vals[i] + (vals[i] === 1 ? ' edit' : ' edits'); };
    var shade = function (hex, k) { var n = parseInt(hex.slice(1), 16), c = [n >> 16, n >> 8 & 255, n & 255].map(function (x) { return Math.round(x * k); }); return 'rgb(' + c.join(',') + ')'; };
    var pts = function (a) { return a.map(function (q) { return q[0].toFixed(1) + ',' + q[1].toFixed(1); }).join(' '); };
    var poly = function (a, f, par, cls) { return mk('polygon', { points: pts(a), fill: f, 'class': cls || '' }, par); };
    var fs = function (t, px) { t.style.fontSize = px + 'px'; return t; };
    var readDefault = function () { return angle > .5 ? 'Hover a bar for details' : 'Mon – Sun, top to bottom'; };

    /* angle 0 = the grid seen from above, 1 = the same grid tilted with bars standing up */
    var angle = 0, allW = Math.ceil(vals.length / 7);
    /* zoom steps come from the data: the tightest shows just the weeks with activity, the widest shows all */
    var fitW = fi < 0 ? allW : Math.min(allW, Math.max(6, allW - Math.floor(fi / 7) + 1));
    var steps = [fitW];
    [8, 13, 26, 52].forEach(function (n) { if (n > fitW * 1.3 && n < allW) steps.push(n); });
    if (allW > fitW) steps.push(allW);
    var zi = 0;
    var zoom = document.createElement('div');
    zoom.className = 'heat-zoom'; zoom.hidden = steps.length < 2;
    zoom.innerHTML = '<button type="button" data-z="1" aria-label="Show more weeks">\u2212</button><span></span><button type="button" data-z="-1" aria-label="Show fewer weeks">+</button>';
    stage.parentNode.insertBefore(zoom, stage.nextSibling);

    var draw = function () {
      var t = angle, L = function (a, b) { return a + (b - a) * t; };
      var weeks = steps[zi], s0 = allW - weeks;
      zoom.querySelector('span').textContent = weeks + ' weeks';
      zoom.querySelector('[data-z="1"]').disabled = zi >= steps.length - 1;
      zoom.querySelector('[data-z="-1"]').disabled = zi <= 0;
      var zk = Math.min(2.2, Math.max(1, 22 / weeks)), HMAX = 46, TH = 5 * t;
      var D = { ux: 6 * zk, uy: 1.6 * zk, wx: -3.4 * zk, wy: 3.6 * zk }, S = D.ux;
      var oxF = S + 18, oyF = .4 * S + 12, oxD = 7 * -D.wx + 26, oyD = 30;
      vals.forEach(function (v, i) { if (!v || i < s0 * 7) return; var u = Math.floor(i / 7) - s0, w = i % 7; oyD = Math.max(oyD, v / max * HMAX + 26 - (u * D.uy + w * D.wy)); });
      /* every point is a blend of its flat position and its tilted position */
      var ux = L(S, D.ux), uy = L(0, D.uy), wx = L(0, D.wx), wy = L(S, D.wy), ox = L(oxF, oxD), oy = L(oyF, oyD), A = L(.4, .3);
      var P = function (u, w, z) { return [ox + u * ux + w * wx, oy + u * uy + w * wy - (z || 0)]; };
      var u0 = -.7, u1 = weeks - .3, w0 = -.7, w1 = 6.7;
      stage.innerHTML = '';
      var svg = mk('svg', { 'class': 'heat-svg' });
      /* the floor slab fades in as the grid tilts */
      if (t > 0) {
        var slab = mk('g', { opacity: t }, svg);
        poly([P(u0, w1), P(u1, w1), P(u1, w1, -TH), P(u0, w1, -TH)], '#d5e2d8', slab);
        poly([P(u1, w0), P(u1, w1), P(u1, w1, -TH), P(u1, w0, -TH)], '#c3d5c7', slab);
        poly([P(u0, w0), P(u1, w0), P(u1, w1), P(u0, w1)], '#f3f7f3', slab, 'heat-slab');
      }
      /* month names: above the grid when flat, along the front edge when tilted */
      var mo = -1, lastLab = -9;
      for (var k = 0; k < weeks; k++) {
        var md = dateOf((k + s0) * 7);
        if (md.getMonth() === mo) continue;
        mo = md.getMonth();
        if (k && t > 0) mk('line', { x1: P(k - .5, w0)[0], y1: P(k - .5, w0)[1], x2: P(k - .5, w1)[0], y2: P(k - .5, w1)[1], 'class': 'heat-div', opacity: t }, svg);
        if (k - lastLab < 3) continue;
        lastLab = k;
        var fl = [oxF + (k - .4) * S, oyF - .4 * S - 3.5];
        var dd = [oxD + (k - .3) * D.ux + (w1 + .4) * D.wx, oyD + (k - .3) * D.uy + (w1 + .4) * D.wy + 5 + 5];
        fs(txt(svg, L(fl[0], dd[0]), L(fl[1], dd[1]), md.toLocaleString('en-GB', { month: 'short' }), 'heat-ax heat-ax-3', 'start'), 6);
      }
      [0, 2, 4, 6].forEach(function (w) { var q = P(u0 - .3, w); fs(txt(svg, q[0] - 2, q[1] + 2, DAYN[w], 'heat-ax heat-ax-3', 'end'), 6); });
      /* cells, back to front; bars rise with the tilt */
      var cells = vals.map(function (v, i) { return { i: i, v: v, u: Math.floor(i / 7) - s0, w: i % 7 }; })
        .filter(function (c) { return c.u >= 0; })
        .sort(function (a, b) { return (a.u + a.w) - (b.u + b.w) || a.u - b.u; });
      var peak = null, last = vals.length - 1, nums = [], boxes = [];
      cells.forEach(function (c) {
        var lv = level(c.v), h = c.v ? Math.max(4, c.v / max * HMAX) * t : 0;
        var g = mk('g', { 'class': 'hc' + (c.v ? ' has' : ''), 'data-tip': tipOf(c.i) }, svg);
        var top = [P(c.u - A, c.w - A, h), P(c.u + A, c.w - A, h), P(c.u + A, c.w + A, h), P(c.u - A, c.w + A, h)];
        if (h > .3) {
          mk('ellipse', { cx: P(c.u, c.w)[0] + 2, cy: P(c.u, c.w)[1] + 1.5, rx: A * D.ux * 1.9, ry: A * D.wy * 1.1, 'class': 'hc-shadow', opacity: t }, g);
          poly([P(c.u - A, c.w + A, h), P(c.u + A, c.w + A, h), P(c.u + A, c.w + A), P(c.u - A, c.w + A)], shade(LV[lv], .86), g);
          poly([P(c.u + A, c.w - A, h), P(c.u + A, c.w + A, h), P(c.u + A, c.w + A), P(c.u + A, c.w - A)], shade(LV[lv], .94), g);
        }
        poly(top, c.v ? LV[lv] : (c.i === last ? '#cfe3d4' : LV[0]), g, 'hc-top');
        if (c.v) {
          /* remember where each bar stands so labels can keep clear of it */
          var xs = [P(c.u - A, c.w + A)[0], P(c.u + A, c.w - A)[0]], tops = top.map(function (q) { return q[1]; });
          boxes.push({ x1: Math.min.apply(null, xs), x2: Math.max.apply(null, xs), y1: Math.min.apply(null, tops), y2: P(c.u + A, c.w + A)[1] });
          if (c.i === bi) peak = P(c.u, c.w, h); else nums.push([P(c.u, c.w, h), c.v]);
        }
      });
      /* counts and the busiest-day callout appear once the tilt has settled */
      var late = Math.max(0, (t - .8) / .2);
      var vw = L(oxF + weeks * S + 6, oxD + u1 * D.ux + w0 * D.wx + 10), vh = L(oyF + 7 * S + 2, oyD + u1 * D.uy + w1 * D.wy + 5 + 16);
      if (late) {
        var lg = mk('g', { opacity: late }, svg);
        var hit = function (b) { return boxes.some(function (o) { return b.x1 < o.x2 + 1 && b.x2 > o.x1 - 1 && b.y1 < o.y2 && b.y2 > o.y1 - 1; }); };
        if (peak) {
          var ly = Math.max(8, peak[1] - 18), lx = peak[0], right = lx > vw * .62;
          /* the busiest-day label takes its space first */
          var cw = (10 + String(best).length + fmt(dateOf(bi)).length + 14) * 3.05;
          boxes.push({ x1: right ? lx - 8 - cw : lx, x2: right ? lx : lx + 8 + cw, y1: ly - 2, y2: ly + 8 });
          mk('path', { d: 'M' + lx + ',' + (peak[1] - 2) + ' V' + (ly + 3) + ' h' + (right ? -6 : 6), 'class': 'heat-lead' }, lg);
          mk('circle', { cx: lx, cy: peak[1] - 2, r: 1.6, 'class': 'heat-pin' }, lg);
          fs(txt(lg, lx + (right ? -8 : 8), ly + 5.5, 'Busiest · ' + best + (best === 1 ? ' edit' : ' edits') + ' on ' + fmt(dateOf(bi)), 'heat-call', right ? 'end' : 'start'), 6);
        }
        /* counts: try above the bar, then beside it, then higher; draw a thin line back when moved */
        nums.sort(function (a, b) { return a[0][1] - b[0][1]; }).forEach(function (n) {
          var w = 6 + String(n[1]).length * 4, hgt = 9, x = n[0][0], y = n[0][1], spot = null;
          [[0, -8], [w * .5 + 5, -8], [-(w * .5 + 5), -8], [w * .5 + 5, -16], [-(w * .5 + 5), -16], [0, -20], [w * .5 + 5, -24], [0, -30]].some(function (o) {
            var b = { x1: x + o[0] - w / 2, x2: x + o[0] + w / 2, y1: y + o[1] - hgt / 2 - 3, y2: y + o[1] + hgt / 2 - 3 };
            if (b.y1 < 1 || hit(b)) return false;
            spot = o; boxes.push(b); return true;
          });
          if (!spot) spot = [0, -8];
          var cx = x + spot[0], cy = y + spot[1] - 3;
          /* moved labels get an elbow like the busiest-day callout: straight up from the bar, then across */
          if (spot[0] || spot[1] < -8) mk('path', { d: 'M' + x.toFixed(1) + ',' + (y - 1).toFixed(1) + ' V' + cy.toFixed(1) + (spot[0] ? ' H' + (cx + (spot[0] > 0 ? -w / 2 : w / 2)).toFixed(1) : ''), 'class': 'heat-lead' }, lg);
          mk('rect', { x: cx - w / 2, y: cy - hgt / 2, width: w, height: hgt, rx: 4.5, 'class': 'heat-num-bg' }, lg);
          fs(txt(lg, cx, cy + 2.2, n[1], 'heat-num'), 6);
        });
      }
      svg.setAttribute('viewBox', '0 0 ' + vw.toFixed(1) + ' ' + vh.toFixed(1));
      stage.appendChild(svg);
      svg.addEventListener('mousemove', function (e) { var c = e.target.closest('[data-tip]'); hv('read').textContent = c ? c.getAttribute('data-tip') : readDefault(); });
      svg.addEventListener('mouseleave', function () { hv('read').textContent = readDefault(); });
    };

    /* tilt smoothly from the current angle to the chosen one */
    var tiltRun = 0;
    var tiltTo = function (to) {
      var from = angle, my = ++tiltRun, t0 = null;
      if (still) { angle = to; draw(); return; }
      requestAnimationFrame(function step(ts) {
        if (my !== tiltRun) return;
        if (t0 === null) t0 = ts;
        var k = Math.min(1, (ts - t0) / 750), e = k < .5 ? 4 * k * k * k : 1 - Math.pow(-2 * k + 2, 3) / 2;
        angle = from + (to - from) * e; draw();
        if (k < 1) requestAnimationFrame(step);
      });
    };
    draw();
    zoom.addEventListener('click', function (e) {
      var b = e.target.closest('[data-z]');
      if (!b || b.disabled) return;
      zi = Math.max(0, Math.min(steps.length - 1, zi + +b.getAttribute('data-z'))); draw();
    });
    tabs(heatCard, function (b) { var to = b.getAttribute('data-view') === '3d' ? 1 : 0; tiltTo(to); setTimeout(function () { hv('read').textContent = readDefault(); }, 800); });
  }

  /* ---------- lists that fill their card: show the rows that fit, count the rest ---------- */
  var fitLists = function () {
    document.querySelectorAll('.pl-fit').forEach(function (box) {
      if (box.hidden) return;
      var rows = box.querySelectorAll('.pl li'), room = box.clientHeight, shown = 0;
      rows.forEach(function (li) { li.hidden = false; });
      var top0 = box.getBoundingClientRect().top;
      rows.forEach(function (li) { var fits = li.getBoundingClientRect().bottom - top0 <= room + 1; li.hidden = !fits; if (fits) shown++; });
      var c = box.parentNode.querySelector('.pl-count'), total = parseInt(box.getAttribute('data-total'), 10) || 0;
      if (c) c.textContent = rows.length ? 'Showing ' + shown + ' of ' + total : '';
    });
  };
  fitLists();
  if (window.ResizeObserver) document.querySelectorAll('.pl-fit').forEach(function (b) { new ResizeObserver(fitLists).observe(b); });

  /* ---------- tabbed lists (latest publications, website health) ---------- */
  document.querySelectorAll('[data-tabs]').forEach(function (r) {
    if (!r.querySelector('[data-panel]')) return;
    tabs(r, function (b) {
      var name = b.getAttribute('data-panel');
      r.querySelectorAll('[data-pane]').forEach(function (p) { p.hidden = p.getAttribute('data-pane') !== name; });
      fitLists();
    });
  });
})();

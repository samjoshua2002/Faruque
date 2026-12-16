/* Service worker: offline support + caching for the lab website.
   - Pages (HTML): network first, so content is always fresh; falls back to the last saved copy, then to the offline page.
   - CSS / JS / images / fonts: served from cache, refreshed in the background.
   - Forms (POST), the admin area and other sites' pages are never cached.
   Bump VERSION when deploying changes to this file or to the precached files. */
const VERSION = 'v1';
const CACHE_PAGES  = 'vehl-pages-' + VERSION;
const CACHE_ASSETS = 'vehl-assets-' + VERSION;
const SCOPE   = new URL(self.registration.scope).pathname;          // e.g. /Faruque/
const OFFLINE = SCOPE + 'errors/offline.html';
const PRECACHE = [
  OFFLINE,
  SCOPE + 'assets/images/logo.svg',
  SCOPE + 'assets/images/logo-footer.svg',
  SCOPE + 'assets/images/banner.jpg',
];
const MAX_PAGES = 40, MAX_ASSETS = 150;

self.addEventListener('install', (event) => {
  event.waitUntil(caches.open(CACHE_ASSETS).then((c) => c.addAll(PRECACHE)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys()
      .then((keys) => Promise.all(keys.filter((k) => k.startsWith('vehl-') && ![CACHE_PAGES, CACHE_ASSETS].includes(k)).map((k) => caches.delete(k))))
      .then(() => self.clients.claim())
  );
});

async function trim(cacheName, max) {
  const cache = await caches.open(cacheName);
  const keys = await cache.keys();
  for (let i = 0; i < keys.length - max; i++) await cache.delete(keys[i]);
}

self.addEventListener('fetch', (event) => {
  const req = event.request;
  if (req.method !== 'GET') return;                                   // never touch form posts
  const url = new URL(req.url);
  const sameOrigin = url.origin === self.location.origin;
  const isFont = /^https:\/\/fonts\.(googleapis|gstatic)\.com$/.test(url.origin);
  if (!sameOrigin && !isFont) return;                                 // maps, scholar, etc. go straight to the network
  if (sameOrigin && (!url.pathname.startsWith(SCOPE) || url.pathname.startsWith(SCOPE + 'admin/'))) return;

  // Pages: network first → saved copy → offline page
  if (req.mode === 'navigate') {
    event.respondWith((async () => {
      try {
        const res = await fetch(req);
        if (res.ok && res.type === 'basic' && !url.search.includes('sent=')) {
          const copy = res.clone();
          caches.open(CACHE_PAGES).then((c) => c.put(req, copy)).then(() => trim(CACHE_PAGES, MAX_PAGES));
        }
        return res;
      } catch (e) {
        return (await caches.match(req, { ignoreSearch: true })) || (await caches.match(OFFLINE));
      }
    })());
    return;
  }

  // Static files: cache first, update in the background (stale-while-revalidate)
  if (isFont || /\.(css|js|png|jpe?g|webp|gif|svg|ico|woff2?)$/i.test(url.pathname)) {
    event.respondWith((async () => {
      const cache = await caches.open(CACHE_ASSETS);
      const cached = await cache.match(req);
      const network = fetch(req).then((res) => {
        if (res.ok || res.type === 'opaque') { cache.put(req, res.clone()); trim(CACHE_ASSETS, MAX_ASSETS); }
        return res;
      }).catch(() => cached);
      return cached || network;
    })());
  }
});

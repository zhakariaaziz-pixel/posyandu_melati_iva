const CACHE_NAME = 'pelita-v2';
const STATIC_ASSETS = [
  '/css/app.css',
  '/js/chart.umd.min.js',
  '/js/offline-db.js',
  '/icons/pelita-logo.jpg',
  '/icons/pelita-192.png',
  '/icons/pelita-512.png',
  '/manifest.json',
  '/offline-input'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => {
      return Promise.allSettled(STATIC_ASSETS.map((url) => cache.add(url)));
    })
  );
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k)))
    )
  );
  self.clients.claim();
});

self.addEventListener('fetch', (event) => {
  const req = event.request;
  if (req.method !== 'GET' || req.url.includes('/api/sync/')) {
    return;
  }

  // Cache-first untuk aset statis lokal (CSS, JS, gambar ikon)
  if (req.url.includes('/css/') || req.url.includes('/js/') || req.url.includes('/icons/') || req.url.endsWith('manifest.json')) {
    event.respondWith(
      caches.match(req).then((cached) => cached || fetch(req).then((res) => {
        const clone = res.clone();
        caches.open(CACHE_NAME).then((cache) => cache.put(req, clone));
        return res;
      }))
    );
    return;
  }

  // Network-first untuk halaman HTML, fallback ke halaman offline-input jika terputus total
  event.respondWith(
    fetch(req)
      .then((res) => {
        if (res.ok && req.url.includes('/offline-input')) {
          const clone = res.clone();
          caches.open(CACHE_NAME).then((cache) => cache.put(req, clone));
        }
        return res;
      })
      .catch(() => caches.match(req).then((cached) => cached || caches.match('/offline-input')))
  );
});

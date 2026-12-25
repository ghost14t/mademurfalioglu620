// Pusula Gezi Service Worker (Z2 Push Notification + #50 PWA Çevrimdışı Önbellek)
const CACHE_NAME = 'pusula-gezi-v1';
const STATIC_ASSETS = [
    '/',
    '/css/site.css',
    '/js/theme.js',
    '/images/pusula-logo.svg',
    '/manifest.json'
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_ASSETS)).catch(() => {})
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

// Ağ öncelikli, çevrimdışı kalınca önbellekten sun (PWA çevrimdışı okuma)
self.addEventListener('fetch', (event) => {
    if (event.request.method !== 'GET') return;
    const url = new URL(event.request.url);
    if (url.origin !== self.location.origin || url.pathname.startsWith('/admin')) return;

    event.respondWith(
        fetch(event.request)
            .then((response) => {
                if (response && response.status === 200) {
                    const copy = response.clone();
                    caches.open(CACHE_NAME).then((cache) => cache.put(event.request, copy)).catch(() => {});
                }
                return response;
            })
            .catch(() => caches.match(event.request).then((cached) => cached || caches.match('/')))
    );
});

// Push bildirimi dinleyici
self.addEventListener('push', (event) => {
    const data = event.data ? event.data.json() : { title: 'Pusula Gezi', body: 'Yeni bir gezi rehberi yayınlandı!' };
    event.waitUntil(
        self.registration.showNotification(data.title || 'Pusula Gezi', {
            body: data.body || '',
            icon: '/images/pusula-logo.svg',
            badge: '/images/pusula-logo.svg',
            data: { url: data.url || '/' }
        })
    );
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const targetUrl = (event.notification.data && event.notification.data.url) || '/';
    event.waitUntil(clients.openWindow(targetUrl));
});

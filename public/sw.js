const CACHE_VERSION = 'talent-it-v2';
const STATIC_CACHE = `${CACHE_VERSION}-static`;
const NAVIGATION_CACHE = `${CACHE_VERSION}-nav`;

const PRECACHE_URLS = [
    '/',
    '/manifest.webmanifest',
    '/icons/icon-192.png',
    '/icons/icon-512.png',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(STATIC_CACHE)
            .then((cache) => cache.addAll(PRECACHE_URLS))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys
                    .filter((key) => key !== STATIC_CACHE && key !== NAVIGATION_CACHE)
                    .map((key) => caches.delete(key))
            );
        }).then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);

    // Skip non-GET requests
    if (request.method !== 'GET') return;

    // Skip cross-origin requests (CDN: Alpine, Lucide, Google Fonts)
    if (url.origin !== self.location.origin) return;

    // Skip API/AJAX endpoints — always network
    if (url.pathname.startsWith('/chat') ||
        url.pathname.startsWith('/notifications') ||
        url.pathname.startsWith('/admin/dashboard/chart-data') ||
        url.pathname.includes('unread-count')) return;

    // Skip authentication-gated routes — always network
    if (url.pathname.startsWith('/admin') ||
        url.pathname.startsWith('/teacher') ||
        url.pathname.startsWith('/student') ||
        url.pathname.startsWith('/profile') ||
        url.pathname.startsWith('/settings')) return;

    // Navigation requests: network-first with offline fallback
    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request)
                .then((response) => {
                    // Never persist redirected responses (e.g. '/' → '/login' would
                    // store the login HTML under the wrong key) or the login page.
                    const isLoginPage = url.pathname === '/login';
                    if (response.ok && !response.redirected && !isLoginPage) {
                        const clone = response.clone();
                        caches.open(NAVIGATION_CACHE).then((cache) => cache.put(request, clone));
                    }
                    return response;
                })
                .catch(() =>
                    caches.match(request).then((cached) =>
                        cached || new Response(
                            '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>Offline</title></head>' +
                            '<body style="font-family:sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;text-align:center;padding:1rem">' +
                            '<p>Anda sedang offline. Silakan coba lagi saat koneksi tersedia.</p></body></html>',
                            { status: 503, headers: { 'Content-Type': 'text/html; charset=utf-8' } }
                        )
                    )
                )
        );
        return;
    }

    // Static assets (CSS, JS, images from public): cache-first
    if (url.pathname.startsWith('/build/') ||
        url.pathname.startsWith('/icons/') ||
        url.pathname.endsWith('.css') ||
        url.pathname.endsWith('.js') ||
        url.pathname.endsWith('.png') ||
        url.pathname.endsWith('.ico') ||
        url.pathname.endsWith('.svg') ||
        url.pathname.endsWith('.woff2') ||
        url.pathname.endsWith('.woff')) {
        event.respondWith(
            caches.match(request).then((cached) => {
                if (cached) return cached;
                return fetch(request).then((response) => {
                    if (response.ok) {
                        const clone = response.clone();
                        caches.open(STATIC_CACHE).then((cache) => cache.put(request, clone));
                    }
                    return response;
                });
            })
        );
        return;
    }
});

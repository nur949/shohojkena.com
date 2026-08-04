const CACHE_NAME = 'shohojkena-admin-cache-v1';
const OFFLINE_URL = '/offline.html';

const ASSETS_TO_CACHE = [
 '/offline.html',
 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap'
];

self.addEventListener('install', (event) => {
 event.waitUntil(
 caches.open(CACHE_NAME).then((cache) => {
 return cache.addAll(ASSETS_TO_CACHE);
 })
 );
 self.skipWaiting();
});

self.addEventListener('activate', (event) => {
 event.waitUntil(
 caches.keys().then((cacheNames) => {
 return Promise.all(
 cacheNames.map((cacheName) => {
 if (cacheName !== CACHE_NAME) {
 return caches.delete(cacheName);
 }
 })
 );
 })
 );
 self.clients.claim();
});

self.addEventListener('fetch', (event) => {
 // Only handle GET requests for offline situations. Exclude API/Livewire endpoints.
 if (event.request.method !== 'GET' || event.request.url.includes('/livewire/') || event.request.url.includes('/api/')) {
 return;
 }

 event.respondWith(
 caches.match(event.request).then((cachedResponse) => {
 if (cachedResponse) {
 // Return cached asset, fetch fresh in background
 fetch(event.request).then((networkResponse) => {
 if (networkResponse.status === 200) {
 caches.open(CACHE_NAME).then((cache) => {
 cache.put(event.request, networkResponse);
 });
 }
 }).catch(() => {});
 return cachedResponse;
 }

 return fetch(event.request).then((response) => {
 // Cache CSS, JS, and Fonts dynamically
 if (response.status === 200 && (
 event.request.url.endsWith('.css') || 
 event.request.url.endsWith('.js') || 
 event.request.url.includes('/fonts/')
 )) {
 const responseClone = response.clone();
 caches.open(CACHE_NAME).then((cache) => {
 cache.put(event.request, responseClone);
 });
 }
 return response;
 }).catch(() => {
 if (event.request.headers.get('accept').includes('text/html')) {
 return caches.match(OFFLINE_URL);
 }
 });
 })
 );
});

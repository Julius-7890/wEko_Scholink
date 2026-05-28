// Service Worker for wEkO-Scholink
// Enables offline functionality and low-bandwidth support

const CACHE_NAME = 'weko-scholink-v1';
const STATIC_ASSETS = [
    '/',
    '/css/app.css',
    '/js/app.js',
    '/manifest.json',
];

const DYNAMIC_CACHE = 'weko-dynamic-v1';
const API_CACHE = 'weko-api-v1';

// Installation event
self.addEventListener('install', (event) => {
    console.log('Service Worker installing...');

    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            console.log('Caching static assets');
            return cache.addAll(STATIC_ASSETS);
        })
    );

    self.skipWaiting();
});

// Activation event
self.addEventListener('activate', (event) => {
    console.log('Service Worker activating...');

    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames.map((cacheName) => {
                    if (cacheName !== CACHE_NAME &&
                        cacheName !== DYNAMIC_CACHE &&
                        cacheName !== API_CACHE) {
                        console.log('Deleting old cache:', cacheName);
                        return caches.delete(cacheName);
                    }
                })
            );
        })
    );

    self.clients.claim();
});

// Fetch event with network-first strategy
self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);

    // Skip non-GET requests
    if (request.method !== 'GET') {
        return;
    }

    // Skip external URLs and API requests with different origin
    if (url.origin !== self.location.origin) {
        return;
    }

    // API requests: network-first, fallback to cache
    if (url.pathname.startsWith('/api/')) {
        event.respondWith(
            fetch(request)
                .then((response) => {
                    // Store successful responses in API cache
                    if (response.status === 200) {
                        const clone = response.clone();
                        caches.open(API_CACHE).then((cache) => {
                            cache.put(request, clone);
                        });
                    }
                    return response;
                })
                .catch(() => {
                    // Return cached response on network failure
                    return caches.match(request).then((cached) => {
                        return cached || createOfflineResponse();
                    });
                })
        );
        return;
    }

    // Static assets: cache-first
    if (request.headers.get('accept').includes('text/html') ||
        url.pathname.match(/\.(css|js|font|woff|woff2|eot|ttf|svg|jpg|png|gif)$/)) {
        event.respondWith(
            caches.match(request)
                .then((cached) => {
                    return cached || fetch(request).then((response) => {
                        if (response.status === 200) {
                            const clone = response.clone();
                            caches.open(DYNAMIC_CACHE).then((cache) => {
                                cache.put(request, clone);
                            });
                        }
                        return response;
                    });
                })
                .catch(() => {
                    return createOfflineResponse();
                })
        );
        return;
    }

    // Default: network-first
    event.respondWith(
        fetch(request)
            .then((response) => {
                if (response.status === 200) {
                    const clone = response.clone();
                    caches.open(DYNAMIC_CACHE).then((cache) => {
                        cache.put(request, clone);
                    });
                }
                return response;
            })
            .catch(() => {
                return caches.match(request) || createOfflineResponse();
            })
    );
});

// Create offline fallback response
function createOfflineResponse() {
    return new Response(
        '<h1>Offline</h1><p>You are currently offline. Some features may not be available. Please check your connection.</p>',
        {
            status: 503,
            statusText: 'Service Unavailable',
            headers: new Headers({
                'Content-Type': 'text/html',
            }),
        }
    );
}

// Background sync for offline actions
self.addEventListener('sync', (event) => {
    if (event.tag === 'sync-attendance') {
        event.waitUntil(syncAttendance());
    } else if (event.tag === 'sync-grades') {
        event.waitUntil(syncGrades());
    } else if (event.tag === 'sync-fees') {
        event.waitUntil(syncFeePayments());
    }
});

// Sync functions (stubs - implement based on your API)
async function syncAttendance() {
    const db = await openDatabase();
    const records = await db.getAll('attendanceSync');

    for (const record of records) {
        try {
            await fetch('/api/attendances', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(record),
            });
            await db.delete('attendanceSync', record.id);
        } catch (error) {
            console.error('Sync failed:', error);
        }
    }
}

async function syncGrades() {
    const db = await openDatabase();
    const records = await db.getAll('gradesSync');

    for (const record of records) {
        try {
            await fetch('/api/results', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(record),
            });
            await db.delete('gradesSync', record.id);
        } catch (error) {
            console.error('Sync failed:', error);
        }
    }
}

async function syncFeePayments() {
    const db = await openDatabase();
    const records = await db.getAll('feeSync');

    for (const record of records) {
        try {
            await fetch('/api/fee-payments', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(record),
            });
            await db.delete('feeSync', record.id);
        } catch (error) {
            console.error('Sync failed:', error);
        }
    }
}

// IndexedDB helper
function openDatabase() {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open('weko-scholink', 1);

        request.onerror = () => reject(request.error);
        request.onsuccess = () => resolve(request.result);

        request.onupgradeneeded = (event) => {
            const db = event.target.result;
            db.createObjectStore('attendanceSync', { keyPath: 'id' });
            db.createObjectStore('gradesSync', { keyPath: 'id' });
            db.createObjectStore('feeSync', { keyPath: 'id' });
        };
    });
}

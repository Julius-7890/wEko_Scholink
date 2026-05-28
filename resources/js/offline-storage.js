// Offline Storage Service for wEkO-Scholink
// Manages IndexedDB and localStorage for offline functionality

export class OfflineStorageService {
    constructor() {
        this.dbName = 'weko-scholink';
        this.db = null;
        this.init();
    }

    async init() {
        return new Promise((resolve, reject) => {
            const request = indexedDB.open(this.dbName, 1);

            request.onerror = () => reject(request.error);
            request.onsuccess = () => {
                this.db = request.result;
                resolve(this.db);
            };

            request.onupgradeneeded = (event) => {
                const db = event.target.result;

                // Create object stores for offline data
                if (!db.objectStoreNames.contains('attendanceSync')) {
                    db.createObjectStore('attendanceSync', { keyPath: 'id', autoIncrement: true });
                }
                if (!db.objectStoreNames.contains('gradesSync')) {
                    db.createObjectStore('gradesSync', { keyPath: 'id', autoIncrement: true });
                }
                if (!db.objectStoreNames.contains('feeSync')) {
                    db.createObjectStore('feeSync', { keyPath: 'id', autoIncrement: true });
                }
                if (!db.objectStoreNames.contains('cache')) {
                    db.createObjectStore('cache', { keyPath: 'url' });
                }
            };
        });
    }

    // Store offline action
    async storeAction(store, data) {
        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction([store], 'readwrite');
            const objectStore = transaction.objectStore(store);
            const request = objectStore.add(data);

            request.onerror = () => reject(request.error);
            request.onsuccess = () => resolve(request.result);
        });
    }

    // Retrieve all actions from a store
    async getActions(store) {
        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction([store], 'readonly');
            const objectStore = transaction.objectStore(store);
            const request = objectStore.getAll();

            request.onerror = () => reject(request.error);
            request.onsuccess = () => resolve(request.result);
        });
    }

    // Delete action from store
    async deleteAction(store, id) {
        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction([store], 'readwrite');
            const objectStore = transaction.objectStore(store);
            const request = objectStore.delete(id);

            request.onerror = () => reject(request.error);
            request.onsuccess = () => resolve();
        });
    }

    // Cache API response
    async cacheResponse(url, response) {
        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction(['cache'], 'readwrite');
            const objectStore = transaction.objectStore('cache');
            const request = objectStore.put({
                url,
                response,
                timestamp: Date.now(),
            });

            request.onerror = () => reject(request.error);
            request.onsuccess = () => resolve();
        });
    }

    // Get cached response
    async getCachedResponse(url) {
        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction(['cache'], 'readonly');
            const objectStore = transaction.objectStore('cache');
            const request = objectStore.get(url);

            request.onerror = () => reject(request.error);
            request.onsuccess = () => resolve(request.result);
        });
    }

    // Clear old cache entries (older than 7 days)
    async clearOldCache() {
        const cutoffTime = Date.now() - (7 * 24 * 60 * 60 * 1000);

        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction(['cache'], 'readwrite');
            const objectStore = transaction.objectStore('cache');
            const request = objectStore.openCursor();

            request.onerror = () => reject(request.error);
            request.onsuccess = (event) => {
                const cursor = event.target.result;
                if (cursor) {
                    if (cursor.value.timestamp < cutoffTime) {
                        cursor.delete();
                    }
                    cursor.continue();
                } else {
                    resolve();
                }
            };
        });
    }

    // Check if online
    static isOnline() {
        return navigator.onLine;
    }

    // Register for online/offline events
    static onOnline(callback) {
        window.addEventListener('online', callback);
    }

    static onOffline(callback) {
        window.addEventListener('offline', callback);
    }
}

export default OfflineStorageService;

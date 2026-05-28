// Service Worker Registration for wEkO-Scholink
// Initialize service worker and offline support on app startup

import OfflineSyncService from './offline-sync';
import OfflineUIComponent from './offline-ui';

export class OfflineManager {
    constructor() {
        this.syncService = null;
        this.uiComponent = null;
        this.init();
    }

    async init() {
        console.log('Initializing offline support...');

        // Register service worker
        if ('serviceWorker' in navigator) {
            try {
                const registration = await navigator.serviceWorker.register('/service-worker.js');
                console.log('Service Worker registered:', registration);
            } catch (error) {
                console.error('Service Worker registration failed:', error);
            }
        }

        // Initialize UI component
        this.uiComponent = new OfflineUIComponent();

        // Initialize sync service
        this.syncService = new OfflineSyncService();

        // Make globally available for debugging
        window.offlineSync = this.syncService;
        window.offlineUI = this.uiComponent;
        window.offlineManager = this;

        console.log('Offline support initialized');
    }

    async queueAttendance(data) {
        return this.syncService.queueAction('attendanceSync', data);
    }

    async queueGrade(data) {
        return this.syncService.queueAction('gradesSync', data);
    }

    async queueFeePayment(data) {
        return this.syncService.queueAction('feeSync', data);
    }

    async syncAll() {
        return this.syncService.syncAll();
    }

    getPendingCount() {
        return this.syncService.getPendingCount();
    }

    isOnline() {
        return navigator.onLine;
    }
}

// Auto-initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        new OfflineManager();
    });
} else {
    new OfflineManager();
}

export default OfflineManager;

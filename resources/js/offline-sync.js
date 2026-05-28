// Offline Sync Service for wEkO-Scholink
// Manages syncing offline actions back to server

import OfflineStorageService from './offline-storage';

export class OfflineSyncService {
    constructor() {
        this.storage = new OfflineStorageService();
        this.isSyncing = false;
        this.setupEventListeners();
    }

    setupEventListeners() {
        // Attempt sync when coming online
        OfflineStorageService.onOnline(() => {
            console.log('Connection restored, attempting to sync');
            this.syncAll();
        });

        // Show offline indicator
        OfflineStorageService.onOffline(() => {
            console.log('Connection lost');
            this.updateOfflineIndicator(false);
        });
    }

    // Sync all pending actions
    async syncAll() {
        if (this.isSyncing || !OfflineStorageService.isOnline()) {
            return;
        }

        this.isSyncing = true;
        this.updateOfflineIndicator(true);

        try {
            // Sync in order: attendance → grades → fees
            await this.syncAttendance();
            await this.syncGrades();
            await this.syncFees();

            console.log('All offline actions synced successfully');
            this.showSyncNotification('All changes synced', 'success');
        } catch (error) {
            console.error('Sync error:', error);
            this.showSyncNotification('Sync failed, will retry later', 'error');
        } finally {
            this.isSyncing = false;
        }
    }

    // Sync attendance records
    async syncAttendance() {
        const records = await this.storage.getActions('attendanceSync');

        for (const record of records) {
            try {
                const response = await fetch('/api/attendances', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.getCsrfToken(),
                    },
                    body: JSON.stringify(record.data),
                });

                if (response.ok) {
                    await this.storage.deleteAction('attendanceSync', record.id);
                    console.log('Attendance record synced:', record.id);
                } else {
                    throw new Error(`HTTP ${response.status}`);
                }
            } catch (error) {
                console.error('Failed to sync attendance record:', error);
                throw error;
            }
        }
    }

    // Sync grade records
    async syncGrades() {
        const records = await this.storage.getActions('gradesSync');

        for (const record of records) {
            try {
                const response = await fetch('/api/results', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.getCsrfToken(),
                    },
                    body: JSON.stringify(record.data),
                });

                if (response.ok) {
                    await this.storage.deleteAction('gradesSync', record.id);
                    console.log('Grade record synced:', record.id);
                } else {
                    throw new Error(`HTTP ${response.status}`);
                }
            } catch (error) {
                console.error('Failed to sync grade record:', error);
                throw error;
            }
        }
    }

    // Sync fee payment records
    async syncFees() {
        const records = await this.storage.getActions('feeSync');

        for (const record of records) {
            try {
                const response = await fetch('/api/fee-payments', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.getCsrfToken(),
                    },
                    body: JSON.stringify(record.data),
                });

                if (response.ok) {
                    await this.storage.deleteAction('feeSync', record.id);
                    console.log('Fee payment synced:', record.id);
                } else {
                    throw new Error(`HTTP ${response.status}`);
                }
            } catch (error) {
                console.error('Failed to sync fee payment:', error);
                throw error;
            }
        }
    }

    // Store action to sync later
    async queueAction(action, data) {
        try {
            await this.storage.storeAction(action, { data, timestamp: Date.now() });
            console.log(`${action} queued for sync`);
            this.showSyncNotification(`Saved offline. Will sync when online.`, 'info');

            // Try to sync if online
            if (OfflineStorageService.isOnline()) {
                await this.syncAll();
            }
        } catch (error) {
            console.error('Failed to queue action:', error);
            this.showSyncNotification('Failed to save offline', 'error');
        }
    }

    // Get CSRF token from meta tag
    getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.content || '';
    }

    // Update offline indicator UI
    updateOfflineIndicator(isOnline) {
        const indicator = document.getElementById('offline-indicator');
        if (!indicator) return;

        if (isOnline) {
            indicator.classList.remove('show');
            indicator.classList.add('hide');
        } else {
            indicator.classList.remove('hide');
            indicator.classList.add('show');
        }
    }

    // Show sync notification
    showSyncNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `sync-notification sync-notification-${type}`;
        notification.textContent = message;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 20px;
            background: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6'};
            color: white;
            border-radius: 6px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            z-index: 9999;
            font-size: 14px;
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    // Get pending sync count
    async getPendingCount() {
        const attendance = await this.storage.getActions('attendanceSync');
        const grades = await this.storage.getActions('gradesSync');
        const fees = await this.storage.getActions('feeSync');

        return attendance.length + grades.length + fees.length;
    }

    // Clear all pending syncs (use with caution)
    async clearPending() {
        const stores = ['attendanceSync', 'gradesSync', 'feeSync'];
        for (const store of stores) {
            const records = await this.storage.getActions(store);
            for (const record of records) {
                await this.storage.deleteAction(store, record.id);
            }
        }
        console.log('All pending sync records cleared');
    }
}

export default OfflineSyncService;

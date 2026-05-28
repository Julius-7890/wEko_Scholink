// Offline UI Component for wEkO-Scholink
// Displays offline status and sync progress

export class OfflineUIComponent {
    constructor(containerId = 'offline-ui-container') {
        this.containerId = containerId;
        this.createContainer();
        this.init();
    }

    createContainer() {
        if (document.getElementById(this.containerId)) {
            return;
        }

        const container = document.createElement('div');
        container.id = this.containerId;
        container.innerHTML = `
            <style>
                #offline-indicator {
                    position: fixed;
                    top: 0;
                    left: 0;
                    right: 0;
                    background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);
                    color: white;
                    padding: 12px 20px;
                    text-align: center;
                    font-size: 14px;
                    z-index: 9998;
                    display: none;
                    align-items: center;
                    justify-content: center;
                    gap: 10px;
                    animation: slideDown 0.3s ease-out;
                }

                #offline-indicator.show {
                    display: flex;
                }

                #offline-indicator .spinner {
                    width: 16px;
                    height: 16px;
                    border: 2px solid rgba(255, 255, 255, 0.3);
                    border-top: 2px solid white;
                    border-radius: 50%;
                    animation: spin 0.8s linear infinite;
                }

                @keyframes slideDown {
                    from {
                        transform: translateY(-100%);
                        opacity: 0;
                    }
                    to {
                        transform: translateY(0);
                        opacity: 1;
                    }
                }

                @keyframes spin {
                    to {
                        transform: rotate(360deg);
                    }
                }

                .offline-sync-status {
                    position: fixed;
                    bottom: 20px;
                    right: 20px;
                    background: white;
                    border: 1px solid #e5e7eb;
                    border-radius: 8px;
                    padding: 16px;
                    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
                    max-width: 350px;
                    z-index: 9997;
                    display: none;
                    animation: slideIn 0.3s ease-out;
                }

                .offline-sync-status.show {
                    display: block;
                }

                @keyframes slideIn {
                    from {
                        transform: translateX(400px);
                        opacity: 0;
                    }
                    to {
                        transform: translateX(0);
                        opacity: 1;
                    }
                }

                .offline-sync-status .header {
                    font-weight: 600;
                    color: #1f2937;
                    margin-bottom: 12px;
                    display: flex;
                    align-items: center;
                    gap: 8px;
                }

                .offline-sync-status .spinner {
                    width: 12px;
                    height: 12px;
                    border: 2px solid #e5e7eb;
                    border-top: 2px solid #3b82f6;
                    border-radius: 50%;
                    animation: spin 0.8s linear infinite;
                }

                .offline-sync-status .items {
                    font-size: 13px;
                    color: #6b7280;
                    margin-bottom: 12px;
                    max-height: 150px;
                    overflow-y: auto;
                }

                .offline-sync-status .item {
                    display: flex;
                    justify-content: space-between;
                    padding: 6px 0;
                    border-bottom: 1px solid #f3f4f6;
                }

                .offline-sync-status .item:last-child {
                    border-bottom: none;
                }

                .offline-sync-status .buttons {
                    display: flex;
                    gap: 8px;
                }

                .offline-sync-status button {
                    flex: 1;
                    padding: 8px 12px;
                    border: none;
                    border-radius: 4px;
                    font-size: 12px;
                    cursor: pointer;
                    transition: all 0.2s;
                }

                .offline-sync-status .btn-sync {
                    background: #3b82f6;
                    color: white;
                }

                .offline-sync-status .btn-sync:hover {
                    background: #2563eb;
                }

                .offline-sync-status .btn-clear {
                    background: #f3f4f6;
                    color: #6b7280;
                }

                .offline-sync-status .btn-clear:hover {
                    background: #e5e7eb;
                }

                .offline-status-badge {
                    display: inline-flex;
                    align-items: center;
                    gap: 6px;
                    padding: 4px 8px;
                    background: #fef3c7;
                    color: #92400e;
                    border-radius: 12px;
                    font-size: 12px;
                    font-weight: 500;
                }

                .offline-status-badge.offline {
                    background: #fee2e2;
                    color: #7f1d1d;
                }

                .offline-status-badge .dot {
                    width: 6px;
                    height: 6px;
                    border-radius: 50%;
                    background: currentColor;
                }
            </style>

            <div id="offline-indicator" class="hide">
                <div class="spinner"></div>
                <span id="offline-message">You are offline. Your changes will be saved automatically.</span>
            </div>

            <div id="offline-sync-status" class="offline-sync-status">
                <div class="header">
                    <div class="spinner"></div>
                    Syncing changes...
                </div>
                <div class="items" id="sync-items"></div>
                <div class="buttons">
                    <button class="btn-sync" onclick="window.offlineSync?.syncAll()">Sync Now</button>
                    <button class="btn-clear" onclick="window.offlineSync?.clearPending()">Clear</button>
                </div>
            </div>
        `;

        document.body.appendChild(container);
    }

    init() {
        this.updateOnlineStatus();
        window.addEventListener('online', () => this.updateOnlineStatus());
        window.addEventListener('offline', () => this.updateOnlineStatus());
    }

    updateOnlineStatus() {
        const indicator = document.getElementById('offline-indicator');
        if (!indicator) return;

        if (navigator.onLine) {
            indicator.classList.remove('show');
            indicator.classList.add('hide');
        } else {
            indicator.classList.remove('hide');
            indicator.classList.add('show');
        }
    }

    showSyncStatus() {
        const status = document.getElementById('offline-sync-status');
        if (status) {
            status.classList.add('show');
        }
    }

    hideSyncStatus() {
        const status = document.getElementById('offline-sync-status');
        if (status) {
            status.classList.remove('show');
        }
    }

    updateSyncItems(items) {
        const itemsContainer = document.getElementById('sync-items');
        if (!itemsContainer) return;

        if (items.length === 0) {
            itemsContainer.innerHTML = '<div style="padding: 12px; text-align: center; color: #9ca3af;">No pending changes</div>';
            return;
        }

        itemsContainer.innerHTML = items.map((item) => `
            <div class="item">
                <span>${item.type}</span>
                <span style="color: #d1d5db;">${item.count}</span>
            </div>
        `).join('');
    }

    createStatusBadge(isOnline) {
        const badge = document.createElement('div');
        badge.className = `offline-status-badge ${isOnline ? '' : 'offline'}`;
        badge.innerHTML = `
            <div class="dot"></div>
            <span>${isOnline ? 'Online' : 'Offline'}</span>
        `;
        return badge;
    }
}

export default OfflineUIComponent;

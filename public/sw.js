// AquaSmart Monitor — Service Worker for Push Notifications & Background Alerts

self.addEventListener('install', (event) => {
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(self.clients.claim());
});

// Push Event listener (for server-sent web push payload)
self.addEventListener('push', (event) => {
    let data = {
        title: '⚠️ Peringatan Kualitas Air Kritis',
        body: 'Terdeteksi parameter air yang melampaui batas aman!',
        icon: '/assets/images/logo.png',
        badge: '/assets/images/logo.png',
        url: '/user/dashboard',
        tag: 'aquasmart-water-alert',
        renotify: true,
        requireInteraction: true,
        vibrate: [200, 100, 200, 100, 400]
    };

    if (event.data) {
        try {
            const payload = event.data.json();
            data = Object.assign(data, payload);
        } catch (e) {
            data.body = event.data.text();
        }
    }

    const options = {
        body: data.body,
        icon: data.icon || '/assets/images/logo.png',
        badge: data.badge || '/assets/images/logo.png',
        tag: data.tag || 'aquasmart-water-alert',
        renotify: true,
        requireInteraction: true,
        data: {
            url: data.url || '/user/dashboard'
        },
        vibrate: data.vibrate || [200, 100, 200, 100, 400],
        actions: [
            { action: 'open_dashboard', title: '🔍 Buka Dashboard' },
            { action: 'dismiss', title: '✕ Tutup' }
        ]
    };

    event.waitUntil(
        self.registration.showNotification(data.title, options)
    );
});

// Notification Click Event Listener
self.addEventListener('notificationclick', (event) => {
    event.notification.close();

    if (event.action === 'dismiss') {
        return;
    }

    const targetUrl = event.notification.data?.url || '/user/dashboard';

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then((windowClients) => {
            for (let i = 0; i < windowClients.length; i++) {
                const client = windowClients[i];
                if (client.url.includes(targetUrl) && 'focus' in client) {
                    return client.focus();
                }
            }
            if (clients.openWindow) {
                return clients.openWindow(targetUrl);
            }
        })
    );
});

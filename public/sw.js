self.addEventListener('install', e => self.skipWaiting());
self.addEventListener('activate', e => e.waitUntil(clients.claim()));

self.addEventListener('message', e => {
    if (e.data && e.data.type === 'NOTIFY') {
        self.registration.showNotification(e.data.title, {
            body: e.data.body,
            icon: e.data.icon || '/ujikom/public/images/chessy.jpg',
            badge: e.data.icon || '/ujikom/public/images/chessy.jpg',
            tag: 'inbox-notif',
            renotify: true,
            vibrate: [200, 100, 200],
        });
    }
});

self.addEventListener('notificationclick', e => {
    e.notification.close();
    e.waitUntil(clients.matchAll({ type: 'window' }).then(list => {
        for (const c of list) {
            if (c.url.includes('/inbox') && 'focus' in c) return c.focus();
        }
        if (clients.openWindow) return clients.openWindow('/ujikom/public/inbox');
    }));
});

// Service Worker for Patient Medication Reminders Web Push
self.addEventListener('push', function (event) {
    let payload = {
        title: 'تذكير صحي 💊',
        body: 'حان موعد جرعتك الدوائية المحددة. اضغط لفتح ملفك الطبي وتأكيدها.',
        icon: '/favicon.ico',
        badge: '/favicon.ico',
        data: {
            url: self.location.origin
        }
    };

    if (event.data) {
        try {
            const data = event.data.json();
            payload = {
                title: data.title || payload.title,
                body: data.body || payload.body,
                icon: data.icon || payload.icon,
                badge: data.badge || payload.badge,
                data: data.data || { url: data.url || self.location.origin }
            };
        } catch (e) {
            payload.body = event.data.text() || payload.body;
        }
    }

    const options = {
        body: payload.body,
        icon: payload.icon,
        badge: payload.badge,
        vibrate: [200, 100, 200, 100, 200],
        data: payload.data,
        tag: 'medication-reminder',
        renotify: true,
        requireInteraction: true,
        actions: [
            {
                action: 'open_portal',
                title: 'عرض الملف الطبي'
            }
        ]
    };

    event.waitUntil(
        self.registration.showNotification(payload.title, options)
    );
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();

    const targetUrl = (event.notification.data && event.notification.data.url)
        ? event.notification.data.url
        : self.location.origin;

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (clientList) {
            for (let i = 0; i < clientList.length; i++) {
                const client = clientList[i];
                if (client.url.includes('/patient-portal/') && 'focus' in client) {
                    return client.focus();
                }
            }
            if (clients.openWindow) {
                return clients.openWindow(targetUrl);
            }
        })
    );
});

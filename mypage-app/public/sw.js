self.addEventListener('push', function (event) {

    let data = {};

    if (event.data) {
        data = event.data.json();
    }

    const title = data.title || '新着メッセージ';

    const options = {
        body: data.body || '',
        icon: '/img/icon-192.png',
        badge: '/img/icon-192.png',
        data: {
            url: data.url || '/message'
        }
    };

    event.waitUntil(
        self.registration.showNotification(title, options)
    );
});

self.addEventListener('notificationclick', function (event) {

    event.notification.close();

    const url = event.notification.data.url || '/message';

    event.waitUntil(
        clients.openWindow(url)
    );
});
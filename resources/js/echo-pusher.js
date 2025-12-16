import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: true,
});

function showNotification(event) {

    console.log(event);

    if (event.pushEnabled === false) {
        return;
    }

    const options = {
        body: event.notification.content,
        icon: iconPath,
        data: { url: event.visitUrl },
        tag: 'notification-tag'
    };

    const notification = new Notification(event.branch, options);
    console.log('Notification created');

    notification.onclick = (event) => {
        console.log('Notification clicked');
        event.preventDefault(); // Prevent the browser from focusing the Notification's tab
        window.open(notification.data.url, '_blank');
    };

    notification.onclose = () => {
        console.log('Notification closed');
    };
}

window.Echo.channel('notifications')
    .listen('.notification.sent', (e) => {
        sendNotification(e);
    });

if (Notification.permission !== 'denied') {
    console.log('Requesting permission');
    Notification.requestPermission().then(permission => {
        console.log(`Permission status: ${permission}`);
    });
}


function sendNotification(e) {
    console.log('Notification event received');
    // Check for notification permission
    if (Notification.permission === 'granted') {
        console.log('Permission granted');
        showNotification(e);
    } else if (Notification.permission !== 'denied') {
        console.log('Requesting permission');
        Notification.requestPermission().then(permission => {
            console.log(`Permission status: ${permission}`);
            if (permission === 'granted') {
                showNotification(e);
            } else {
                console.log('Notification permission denied');
            }
        });
    } else {
        console.log('Notification permission denied');
    }
}
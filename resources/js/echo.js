import Echo from 'laravel-echo';

import Pusher from 'pusher-js';
window.Pusher = Pusher;

const pusherCluster = import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'mt1';
const pusherWsHost = import.meta.env.VITE_PUSHER_WS_HOST || `ws-${pusherCluster}.pusher.com`;
const pusherPort = import.meta.env.VITE_PUSHER_PORT;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: pusherCluster,
    wsHost: pusherWsHost,
    wsPort: pusherPort || 80,
    wssPort: pusherPort || 443,
    forceTLS: (import.meta.env.VITE_PUSHER_SCHEME ?? 'https') === 'https',
    enabledTransports: ['ws', 'wss'],
});

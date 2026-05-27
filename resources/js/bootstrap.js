import axios from 'axios';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

window.Pusher = Pusher;
const isSecure = window.location.protocol === 'https:';

window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: window.location.hostname,
    wsPort: isSecure ? 443 : (import.meta.env.VITE_REVERB_PORT ?? 8080),
    wssPort: isSecure ? 443 : (import.meta.env.VITE_REVERB_PORT ?? 8080),
    forceTLS: isSecure,
    enabledTransports: ['ws', 'wss'],
});

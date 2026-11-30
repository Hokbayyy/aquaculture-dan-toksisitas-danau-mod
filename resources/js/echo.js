import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

if (import.meta.env.VITE_REVERB_APP_KEY) {
    try {
        const reverbHost = (import.meta.env.VITE_REVERB_HOST && import.meta.env.VITE_REVERB_HOST !== 'localhost')
            ? import.meta.env.VITE_REVERB_HOST
            : (window.location.hostname || 'localhost');

        const reverbPort = import.meta.env.VITE_REVERB_PORT ? parseInt(import.meta.env.VITE_REVERB_PORT) : 8080;
        const isTls = (import.meta.env.VITE_REVERB_SCHEME ?? 'http') === 'https';

        window.Echo = new Echo({
            broadcaster: 'reverb',
            key: import.meta.env.VITE_REVERB_APP_KEY,
            wsHost: reverbHost,
            wsPort: reverbPort,
            wssPort: reverbPort,
            forceTLS: isTls,
            enabledTransports: ['ws', 'wss'],
        });

        console.log(`[Echo] Reverb client initialized: ${isTls ? 'wss' : 'ws'}://${reverbHost}:${reverbPort}`);
    } catch (e) {
        console.warn('[Echo] Laravel Echo init error:', e);
    }
} else {
    console.info('[Echo] VITE_REVERB_APP_KEY not defined in environment.');
}

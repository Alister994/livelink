import './bootstrap';
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

if (window.LIVELINK_ECHO) {
    import('laravel-echo').then(({ default: Echo }) => {
        import('pusher-js').then(({ default: Pusher }) => {
            window.Pusher = Pusher;
            window.Echo = new Echo({
                broadcaster: 'pusher',
                key: window.LIVELINK_ECHO.key,
                cluster: window.LIVELINK_ECHO.cluster || 'mt1',
                wsHost: window.LIVELINK_ECHO.wsHost || window.location.hostname,
                wsPort: window.LIVELINK_ECHO.wsPort || 6001,
                wssPort: window.LIVELINK_ECHO.wssPort || 6001,
                forceTLS: window.LIVELINK_ECHO.forceTLS || false,
                enabledTransports: ['ws', 'wss'],
                authEndpoint: window.LIVELINK_ECHO.authEndpoint,
                auth: { headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content } },
            });
        });
    });
}

import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: true
});

// Récupérer l'ID de l'utilisateur connecté
window.userId = document.querySelector('meta[name="user-id"]')?.content;

if (window.userId && window.Echo) {
    console.log('✅ Prêt à recevoir des notifications en temps réel');
}
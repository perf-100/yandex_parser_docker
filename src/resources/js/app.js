import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import axios from 'axios'
import Echo from 'laravel-echo'
import Pusher from 'pusher-js'
import { ZiggyVue } from 'ziggy-js';
import 'flatpickr/dist/flatpickr.css';
import { Russian } from 'flatpickr/dist/l10n/ru.js'
import phoneMask from './directives/phoneMask'

axios.defaults.withCredentials = true

window.Pusher = Pusher
window.Echo = new Echo({
    broadcaster: 'pusher',
    key: 'hvagh3sxq7lc0yppmjqi',
    wsHost: 'localhost',
    wsPort: 6001,
    forceTLS: false,
    disableStats: true,
    cluster: 'mt1',
    enabledTransports: ['ws'],
});

const app = createApp(App)
app.use(router)
app.use(ZiggyVue)

app.directive('phone-mask', phoneMask)

app.mount('#app')
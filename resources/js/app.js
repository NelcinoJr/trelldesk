import './bootstrap';
import { createApp } from 'vue';
import TicketForm from './components/TicketForm.vue';

const app = createApp(TicketForm, {
    user: window.trelloUser || null
});

app.mount('#app');

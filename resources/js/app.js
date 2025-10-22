import './bootstrap';
import '../css/app.css';

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';
import PrimeVue from 'primevue/config';
import ToastService from 'primevue/toastservice'; // ✅ Importar el servicio de Toast
import Toast from 'primevue/toast'; // ✅ Importar el componente Toast
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';

// Estilos
import 'primevue/resources/themes/saga-blue/theme.css';
import 'primevue/resources/primevue.min.css';
import 'primeicons/primeicons.css';

import FloatLabel from 'primevue/floatlabel';
import InputText from 'primevue/inputtext';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) });

        app.use(plugin);
        app.use(ZiggyVue);
        app.use(PrimeVue);
        app.use(ToastService); // ✅ Activar servicio Toast

        // Componentes globales
        app.component('FloatLabel', FloatLabel);
        app.component('InputText', InputText);
        app.component('Toast', Toast); // ✅ Registrar Toast globalmente
        app.component('DataTable', DataTable);
        app.component('Column', Column);


        return app.mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});

import './bootstrap';
import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { pasangTandaMemuat, tutupSplash } from './skrinMula.js';
import { berhentiBilaLogKeluar } from './composables/useNotifikasi.js';
import './composables/usePasang.js';

// Setiap fail dalam resources/js/Pages/ jadi satu halaman.
// Contoh: Inertia::render('Dashboard/User') -> Pages/Dashboard/User.vue
createInertiaApp({
    resolve: (name) =>
        resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),

    // Bar nipis di atas bila halaman lambat dimuat
    progress: { delay: 250, color: '#5B21B6', showSpinner: false },

    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) }).use(plugin).mount(el);
        tutupSplash();
    },
});

pasangTandaMemuat();
berhentiBilaLogKeluar();

// App (PWA): notification dan halaman tanpa internet
if ('serviceWorker' in navigator) navigator.serviceWorker.register('/sw.js').catch(() => {});

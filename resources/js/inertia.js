import './bootstrap';
import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

// Setiap fail dalam resources/js/Pages/ jadi satu halaman.
// Contoh: Inertia::render('Dashboard/User') -> Pages/Dashboard/User.vue
createInertiaApp({
    resolve: (name) =>
        resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),

    // Bar nipis di atas bila halaman lambat dimuat
    progress: { delay: 250, color: '#7e22ce', showSpinner: false },

    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) }).use(plugin).mount(el);
    },
});

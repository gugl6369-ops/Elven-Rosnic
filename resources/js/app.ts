import { createInertiaApp } from '@inertiajs/vue3';
import { createPinia } from 'pinia';
import piniaPluginPersistedstate from 'pinia-plugin-persistedstate';
import { createApp, h } from 'vue';
import AppHeader from "@/shared/ui/AppHeader.vue";
import AppLayout from "@/pages/AppLayout.vue";


const pinia = createPinia()
pinia.use(piniaPluginPersistedstate)

createInertiaApp({
    pages: './pages',
    layout: () => AppLayout,
    setup({ el, App, props, plugin }) {
        return createApp({
            render: () => [h(App, props)],
        })
            .use(plugin)
            .use(pinia)
            .mount(el);
    },
});

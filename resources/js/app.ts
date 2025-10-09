import './bootstrap';
import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
// @ts-expect-error: Vite import.meta.glob is not typed by default
const pages = import.meta.glob('./Pages/**/*.vue');

await createInertiaApp({
    resolve: async name => {
        const match = Object.keys(pages).find(path => path.endsWith(`/${name}.vue`));
        if (match) {
            const module = await pages[match]();
            return module.default;
        }
        throw new Error(`Page not found: ${name}`);
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el)
    },
});


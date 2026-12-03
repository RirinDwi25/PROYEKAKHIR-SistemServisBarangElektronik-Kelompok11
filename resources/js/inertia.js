import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import Workspace from './Layouts/Workspace.vue';
const pages = import.meta.glob('./Pages/**/*.vue');
createInertiaApp({
    title: title => `${title} | ServiceHub`,
    progress: false, // No injected progress CSS under strict production CSP.
    resolve: async name => {
        const load = pages[`./Pages/${name}.vue`];
        if (!load) throw new Error('Halaman tidak ditemukan.');
        const page = (await load()).default;
        page.layout ??= Workspace;
        return page;
    },
    setup({el, App, props, plugin}) { createApp({render: () => h(App, props)}).use(plugin).mount(el); },
});
// BFCache restores must revalidate the session instead of showing a stale workspace.
window.addEventListener('pageshow', event => { if (event.persisted) window.location.reload(); });

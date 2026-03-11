import './bootstrap';
import '../css/app.css';
import './Icons/icons';

import { createApp, h, ref } from 'vue'; // Ajout de ref
import { createInertiaApp, router } from '@inertiajs/vue3'; // Ajout de router
import Layout from "@/Layouts/Layout.vue";
import { ZiggyVue } from '../../vendor/tightenco/ziggy';
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import ContextMenu from '@imengyu/vue3-context-menu';
import '@imengyu/vue3-context-menu/lib/vue3-context-menu.css';
import Ant from 'ant-design-vue';
import 'ant-design-vue/dist/reset.css';
import AntdvTheme from './Theme/antdv-theme';

// --- LOGIQUE DE CHARGEMENT GLOBALE ---
const globalLoading = ref(false);
window.isGlobalLoading = globalLoading;

router.on('start', (event) => { 
    // Ne pas afficher le loader global si skipLoader est à true
    if (!event.detail.visit.skipLoader) {
        window.isGlobalLoading.value = true; 
    }
});
router.on('finish', () => { window.isGlobalLoading.value = false; });
// -------------------------------------

const appName = window.document.getElementsByTagName('title')[0]?.innerText || '- Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => {
        const pages = import.meta.glob('./Pages/**/*.vue', { eager: true });
        let page = pages[`./Pages/${name}.vue`];
        page.default.layout = page.default.layout || Layout;
        return page;
    },
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .use(ContextMenu)
            .use(Ant, {
                theme: {
                    token: AntdvTheme.token,
                    algorithm: AntdvTheme.algorithm,
                }
            })
            .component('font-awesome-icon', FontAwesomeIcon)
            .mount(el);
    },
    progress: false, // On désactive la barre de progression par défaut
});
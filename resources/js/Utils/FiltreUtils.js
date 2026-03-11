import {reactive} from 'vue';
import {router} from '@inertiajs/vue3';

export const createSearchFilter = () => {
    return reactive({
        search: '',
    });
};

export const refreshData = () => {
    const filter = createSearchFilter();
    filter.search = '';
    router.reload({
        data: {search: ''},
        only: ['data'],
        preserveScroll: true,
        preserveState: true,
    });
};

// FiltreUtils.js
export const gotoSearch = (filter, url, show_loader = true, only = ['data']) => {

    router.visit(url, {
        method: 'get',
        data: filter,
        only: only,
        preserveState: true,
        preserveScroll: true,
        onStart: () => {
            if (!show_loader) {
                window.isGlobalLoading.value = show_loader;
            }
        },
        onFinish: () => {
            if (window.isGlobalLoading) {
                window.isGlobalLoading.value = false;
            }
        }
    });
};

/**
 * Fonction universelle pour envoyer ou recevoir des données via Inertia
 * @param {string} routeName - Nom de la route
 * @param {Object} params - Paramètres de l'URL ou données du corps (Body)
 * @param {string} method - 'get', 'post', 'put', 'patch', 'delete'
 * @param {boolean} show_loader - Afficher le loader global ou non
 * @param {Array} only - Clés spécifiques à rafraîchir (Partial Reload)
 * @return {Promise} - Résolution avec les données reçues ou rejet en cas d'erreur
 */
export function apiRequest(routeName, params = {}, method = 'get', show_loader = true, only = ['flash']) {
    return new Promise((resolve, reject) => {
        router[method.toLowerCase()](route(routeName, method === 'get' ? params : {}), method === 'get' ? {} : params, {
            preserveState: true,
            preserveScroll: true,
            only: only,
            onStart: () => {
                if (!show_loader) {
                    window.isGlobalLoading.value = show_loader;
                }
            },
            onFinish: () => {
                if (window.isGlobalLoading) {
                    window.isGlobalLoading.value = false;
                }
            },
            onSuccess: (page) => {
                const response = page.props.flash?.data || page.props;
                resolve(response);
            },
            onError: (err) => reject(err),
        });
    });
}



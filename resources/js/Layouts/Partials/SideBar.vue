<template>
    <a-layout-sider id="side-bar" v-model:collapsed="collapsed" theme="light" :width="250" breakpoint="lg"
                    :collapsed-width="0" :trigger="null" :zero-width-trigger-style="{ display: 'none' }"
                    class="!fixed h-full !overflow-y-auto z-40 main-scrool" style="background-color: #ECEFF1">
        <div class="h-full pb-2 shadow-md shadow-gray-400 main-scrool bg-[#ECEFF1]">
            <div class=" bg-[#ECEFF1] border-none -mt-1 ">
                <div class="h-18 py-1">
                    <img src="/fichiers/param/LogoMonLitchis4.png" class="h-16 " alt="logo"/>
                </div>

                <div class="flex items-center gap-4 px-4 pb-2">
                    <!--                    <img src="/img/profil.png" class="w-12 h-12 rounded-full bg-[#E0E0E0]" alt="logo"/>-->
                    <!--                    <div class="font-medium text-white px-3 py-3">-->
                    <!--                        <div>Administrateur</div>-->
                    <!--                        <div class="text-sm text-gray-500 dark:text-gray-400">ADMIN</div>-->
                    <!--                        &lt;!&ndash;                        <div>{{ user.nom }}</div>&ndash;&gt;-->
                    <!--                        &lt;!&ndash;                        <div>{{ user.type }}</div>&ndash;&gt;-->
                    <!--                    </div>-->
                </div>

            </div>
            <div class="pt-3 px-2">
                <div class="components-input-demo-presuffix" id="parent_input_search">
                    <a-input placeholder="Rechercher" v-model:value="searchMenu"
                             class="bg-[#ECEFF1] border-[#B0BEC5]">
                        <!--                        <a-input v-model:value="searchMenu" placeholder="Rechercher">-->
                        <template #prefix>
                            <font-awesome-icon class="text-gray-500 text-sm me-2 border-0" :icon="['fas', 'search']"/>
                        </template>
                        <template #suffix>
                            <a-tooltip title="Extra information">
                                <!--                                <info-circle-outlined style="color: rgba(0, 0, 0, 0.45)" />-->
                                <!--                                <font-awesome-icon icon="fa-solid fa-users"/>-->
                            </a-tooltip>
                        </template>
                    </a-input>
                </div>
            </div>
            <a-menu v-model:openKeys="state.openKeys" :selectedKeys="selectedKeys"
                    class="!border-0 !bg-transparent text-sm" theme="light" mode="inline">

                <a-sub-menu v-for="menu in filteredMenus" :key="menu.key" :title="menu.title" class="font-medium">
                    <template #icon>
                        <font-awesome-icon class="text-gray-500 text-sm me-2 border-0" :icon="menu.icon"/>
                    </template>

                    <a-menu-item v-for="sous_menu in menu.sous_menu" class="top-1 padding-left-sous-menu text-gray-700" :key="sous_menu.key">
                        <Link :href="route(sous_menu.route,sous_menu.param)">
                            <font-awesome-icon class="" style="font-size: 4px;margin-inline-end: 0rem;" :icon="['fas', 'caret-right']"/>
                            {{ sous_menu.title }}
                            {{ sous_menu.param }}
                        </Link>
                    </a-menu-item>
                </a-sub-menu>
                <!--                <a-menu-divider class="!mb-3" />-->
                <!--                <a-menu-item key="info-soc">-->
                <!--                    <Link :href="route('societe.index')">-->
                <!--                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"-->
                <!--                        viewBox="0 0 24 24" style="height: 2.25rem !important;">-->
                <!--                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"-->
                <!--                            d="M10 11h2v5m-2 0h4m-2.592-8.5h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />-->
                <!--                    </svg>-->
                <!--                    <span>Info. société</span>-->
                <!--                    </Link>-->
                <!--                </a-menu-item>-->
            </a-menu>
        </div>
    </a-layout-sider>
</template>

<script setup>
import {Link, usePage} from '@inertiajs/vue3';
import {reactive, defineProps, ref, watch, computed} from 'vue';

const collapsed = defineModel('collapsed')
const props = defineProps({
    selectedKeys: {
        type: Array,
        default: []
    }
})

const state = reactive({
    openKeys: ['etat', 'employee', 'parametres', 'presence', 'saisie', 'dossier', 'base_de_donnees','conge'],
});

const MENUS = ref([
    {
        title: "Etats", key: "etat",
        icon: "fa-solid fa-chart-pie",
        sous_menu: [
            // {title: "Tableau de bord", key: "dashboard", route: "dashboard"},
            // {title: "Etats récaputilatifs", key: "etat_gobale", route: "etat_gobales.index"},
            // {title: "Etats de paie général", key: "fiche_paie_generale", route: "fiche_paie_generale.index"},
            // {title: "Controle de présence", key: "controle_presence", route: "controle_presence.index"},
            // {title: "Travailleur par affectation", key: "controle_travailleur", route: "controle_travailleur.index"}
        ],
    },
    {
        title: "Employés", key: "employee",
        icon: "fa-solid fa-user-group",
        sous_menu: [
            // {title: "Ajouter des employés", key: "ajouter_employee", route: "employees.create"},
            // {title: "Liste des employés", key: "liste_employee", route: "employees.index"},
        ],
    },
    {
        title: "Présence & Paie", key: "presence",
        icon: "fa-solid fa-dollar",
        sous_menu: [
            // {title: "Présence des employés", key: "presence_employe", route: "presence.index"},
            // {title: "Historique des scans", key: "historique_scan", route: "historique_scan.index"},
            // {title: "Historique des absences", key: "historique_absence", route: "historique_absence.index"},
            // {title: "Fiche de paie des employés", key: "fiche_paie", route: "fiche_paie.index"}
        ],
    },
    {
        title: "Paramètres", key: "parametres",
        icon: "fa-solid fa-gears",
        sous_menu: [
            // {title: "Paramètres de l'application", key: "parametres_application", route: "parametres.index"},
            // {title: "Liste des utilisateurs", key: "liste_users", route: "users.index"},
            // {title: "Planning de travail", key: "planning_de_travail", route: "planning_de_travail.index"},
            // // {title: "Mon compte", key: "mon_compte", route: "profile.edit"},

        ],
    },
    {
        title: "Base de donnnées", key: "base_de_donnees",
        icon: "fa-solid fa-database",
        sous_menu: [
            // {title: "Producteur", key: "producteurs", route: "producteurs.index"},
            // {title: "Parcelle", key: "parcelles", route: "parcelles.index"},
            // {title: "Transporteur", key: "transporteurs", route: "transporteurs.index"},
            // {title: "Conteneur", key: "conteneurs", route: "conteneurs.index"},
            // {title: "Véhicule", key: "vehicules", route: "vehicules.index"},
            // {title: "Bateau", key: "bateaux", route: "bateaux.index"},
            // {title: "Box de souffre", key: "box_souffres", route: "box_souffres.index"},
            // {title: "Notation de Qualité", key: "parametres_qualites", route: "parametres_qualites.index"},
            // {title: "Caisse", key: "caisse", route: "caisse.index"},
        ],
    },
    {
        title: "Dossiers", key: "dossier",
        icon: "fa-solid fa-folder-open",
        sous_menu: [
            // {title: "Entreprise", key: "entreprise", route: "entreprises.index"},
            // {title: "Campagne", key: "campagne", route: "campagness.index"},
            // // {title: "", key: "mon_compte", route: "profile.edit"},
        ],
    },
    {
        title: "Saisies", key: "saisie",
        icon: "fa-solid fa-keyboard",
        sous_menu: [
            // {title: "Fiche de recolte", key: "recolte", route: "recoltes.index"},
            // {title: "Aavance", key: "avance", route: "avance.index"},
            // // {title: "", key: "mon_compte", route: "profile.edit"},

        ],
    },
    {
        title: "Congés & Planning", key: "conge",
        icon: "fa-solid fa-gears",
        sous_menu: [
            // {title: "Parametre de congé", key: "parametreconge", route: "parametreconge.index"},
            // {title: "Liste de Demande de congé", key: "listedemandeconge", route: "demandeconges.index"},
            // {title: "Historique de congé", key: "historiquedeconge", route: "historique_de_conge.historiqueDeConge"},
            // {title: "Planning de congés", key: "planninddeconge", route: "planning_de_conge.planningdeconge"},
        ],
    },

]);

const searchMenu = ref('');

const filteredMenus = computed(() => {
    if (!searchMenu.value.trim()) return MENUS.value;
    const searchTerm = searchMenu.value.trim().toLowerCase();
    return MENUS.value.filter(menu => {
        const sousMenuTitles = menu.sous_menu.map(sous_menu => sous_menu.title.toLowerCase());
        return sousMenuTitles.some(title => title.includes(searchTerm));
    });
});

const user = usePage().props.auth.user;


</script>

<style>
/*#side-bar .ant-menu-item{
    @apply !px-3 mb-2 text-sm hover:bg-white hover:shadow motion-safe:hover:scale-[1.02] transition-all duration-300;
}*/

#side-bar .ant-menu-item a {
    @apply flex items-center rounded-md;
}

#side-bar .ant-menu-item-selected {
    @apply shadow-md hover:shadow-md scale-[1.02] motion-safe:text-white motion-safe:bg-primary transition-all duration-500 hover:bg-primary shadow-gray-300 hover:shadow-gray-300;
}

#side-bar .ant-menu-item svg {
    @apply w-5 h-2 me-3;
}

#side-bar::-webkit-scrollbar {
    width: 4px;
}

#parent_input_search .ant-input {
    background-color: #ECEFF1 !important;
}

.ant-menu-light.ant-menu-inline .ant-menu-sub.ant-menu-inline {
    background-color: #CFD8DC;
}

.ant-menu-item.ant-menu-item-selected .ant-menu-item-only-child {
    background-color: red !important;
}

#side-bar .ant-menu-sub {
    @apply pb-2;
}

</style>

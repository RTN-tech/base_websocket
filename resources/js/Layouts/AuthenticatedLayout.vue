<script setup>
import {defineProps, ref} from 'vue';
import {Head, router, usePage} from '@inertiajs/vue3';
import Drawer from "./Partials/Drawer.vue";
import MainAvatar from './Partials/MainAvatar.vue'
import {FontAwesomeIcon} from "@fortawesome/vue-fontawesome";
import Breadcrumb from "@/Components/Breadcrumb/Breadcrumb.vue";

const affixed = ref(false)
const openDrawer = ref(false)
const openChatMessage = ref(false)
const openDrawerListeDemandeConge = ref(false)
const openDrawerDetailDemandeConge = ref(false)
const props = defineProps({
    title: {
        type: String,
        required: true,
    },
    noPadding: {
        type: Boolean,
        default: false,
    },
})
const page = usePage();
const currentCampagne = ref(page.props.current_campagne?.id)
const totalDemandesConges = ref(page.props.totalDemandesConges);
const demandesConges = ref(page.props.demandesConges);

const selectCampagne = (campagne) => {
    router.visit(route("campagne.select", {campagne: campagne}), {
        preserveState: true,
        preserveScroll: true,
    });
}
const campagne = ref("Campagne");
const selectedDemande = ref(null);
const showDetails = (demande) => {
    selectedDemande.value = demande;
    openDrawerDetailDemandeConge.value = true;
};
</script>

<template>
    <div>
        <Head :title="title"/>

        <a-layout id="content" class="min-h-screen">
        <a-layout-content class="flex  flex-col">
            <a-affix :offset-top="0" @change="affixed = $event" v-if="$page.props.auth.user" class="z-50">
                <div class="flex items-center justify-between bg-primary shadow-md h-16 p-3 rounded-none px-5 md:px-8">
                    <!-- Logo et titre à gauche -->
                    <div class="flex items-center gap-3">

                        <a-button
                            @click="() => router.get(route('accueil'))"
                            type="text"
                            size="large"
                            class="!p-2 bg-green-600 !rounded-md !outline !outline-1 !w-10 !h-10 !outline-offset-[-1px] !outline-green-500 inline-flex justify-center items-center"
                        >
                            <font-awesome-icon icon="fa-solid fa-house" class="w-5 h-5 text-white"/>
                        </a-button>

                      <div class="flex items-center gap-4">
                        <span class="h-9 w-px bg-white/30"></span>
                        <Breadcrumb :other-title="title"/>
                      </div>


<!--                        <span class="bg-white w-10 h-10 p-1 rounded-md flex items-center justify-center">-->
<!--                            <img src="/img/Logo_mps.png" alt="MPS" class="w-full h-full object-contain" />-->
<!--                        </span>-->
<!--                        <span class="text-white font-extrabold font-['Roboto'] text-4xl hidden sm:inline">MPS</span>-->
                    </div>

                    <!-- Icônes à droite -->
                    <div class="flex gap-5 text-white items-center">
                        <!-- Recherche -->
                        <a-button
                            type="text"
                            size="large"
                            class="!p-2 !rounded-lg !outline !outline-1 !w-10 !h-10 !outline-offset-[-1px] !outline-white/30 inline-flex justify-center items-center"
                            @click="openDrawer = true"
                        >
                            <font-awesome-icon icon="fa-magnifying-glass" class="w-5 h-5 text-white"/>
                        </a-button>

                      <!-- Bouton pour ouvrir le chat Messages  -->
                      <a-badge count="2" class="cursor-pointer custom-badge">
                        <a-button
                            type="text"
                            size="large"
                            class="!p-2 !rounded-md !outline !outline-1 !w-10 !h-10 !outline-offset-[-1px] !outline-white/30 inline-flex justify-center items-center"
                            @click="openChatMessage = true"
                        >
                          <font-awesome-icon icon="fa-solid fa-envelope" class="w-5 h-5 text-white"/>
                        </a-button>
                      </a-badge>

                        <!-- Notifications Badge -->
                        <a-badge :count="totalDemandesConges" class="cursor-pointer" @click="openDrawerListeDemandeConge = true">
                            <a-button
                                type="text"
                                size="large"
                                class="!p-2 !rounded-md !outline !outline-1 !w-10 !h-10 !outline-offset-[-1px] !outline-white/30 inline-flex justify-center items-center"
                                >
                                 <font-awesome-icon icon="fa-solid fa-bell" class="w-5 h-5 text-white"/>
                            </a-button>
                        </a-badge>

                        <!-- Avatar Utilisateur -->
                        <main-avatar/>
                    </div>
                </div>
            </a-affix>

            <div :class="['flex flex-col flex-1', !props.noPadding && 'px-4 lg:px-8 py-6']">
                <slot />
            </div>
        </a-layout-content>
    </a-layout>

    <Drawer v-model:open="openDrawer"></Drawer>
    </div>
</template>

<style scoped>

.affixed {
    @apply motion-safe:bg-primary z-50 motion-safe:shadow-md motion-safe:p-3 motion-safe:rounded-none transition-all -ml-2 duration-300;
}

.ant-layout {
    @apply !bg-gray-100 -z-0

}

.ant-layout {
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
    position: relative;
}

.ant-layout::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: url('/img/Menu_principal.jpg');
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
    opacity: calc(100% - 80%);
    z-index: -1;
}

.affixed {
    @apply motion-safe:bg-primary motion-safe:shadow-md motion-safe:p-3 motion-safe:rounded-none transition-all -ml-2 duration-300;
}

</style>

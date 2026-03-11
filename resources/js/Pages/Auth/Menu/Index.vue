<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import {getMenuData} from "@/Layouts/menu-data.js";
import {router} from "@inertiajs/vue3";
import {can} from "@/Utils/functions.js";


const handleSelectMenu = (menu) => {
    // Si le menu a une route directe, utiliser celle-ci
    if (menu.route) {
        router.get(route(menu.route));
        return;
    }

    // Sinon, chercher le premier child autorisé
    const allowedChildren = (menu?.childrens || []).filter(ch => can(ch.key));
    const child = allowedChildren.length ? allowedChildren[0] : null;

    if (child && child.route) {
        router.get(route(child.route));
    }
}

</script>

<template>
    <AuthenticatedLayout title="Accueil">
<!--        <div class="w-full max-w-screen-2xl mx-auto px-4 py-6 sm:px-6 sm:py-8 md:px-8 md:py-10 lg:px-12 lg:py-12 xl:px-32 xl:py-8">-->
        <div class="w-full max-w-screen-2xl mx-auto my-auto sm:px-4 2xl:px-4 xl:px-32 xl:py-6">
            <div class="mb-6 flex items-center gap-2">
                <font-awesome-icon icon="fa-solid fa-table-cells-large" class="!size-6 text-gray-400"/>
                <span class="!font-normal text-2xl !text-gray-400">Menu principal</span>
            </div>

            <div class="relative w-full bg-primary h-72 mx-auto z-0 rounded-md mb-6 overflow-hidden">
              <!-- Image de fond -->
              <div class="absolute inset-0 bg-[url('/img/bg_banner.jpg')] bg-cover bg-center bg-no-repeat z-0"></div>

              <!-- Gradient overlay -->
              <div class="absolute inset-0 bg-gradient-to-r from-primary via-[#4CB944] to-[#4CB944] opacity-85 z-10"></div>

              <!-- Container flexbox contenu + images -->
              <div class="relative z-20 h-full flex items-center w-full gap-0 container mx-auto px-12">
                <!-- Colonne gauche 1/2 -->
                <div class="w-1/2 h-full flex items-center">
                  <div class="text-white text-left p-4 md:p-6 xl:p-8 flex flex-col justify-between">
                    <div class="typewriter">
                        <h2 class="text-2xl xl:text-3xl uppercase font-light mb-3">Plateforme <span class="font-bold text-[#8DD234]">Collaborative !</span></h2>
                    </div>
                    <p class="text-base md:text-lg leading-relaxed">
                        Accédez rapidement à toutes vos applications et fonctionnalités pour une gestion efficace de vos projets, vous permettant de maximiser votre productivité et d'optimiser vos ressources.
                    </p>
                  </div>
                </div>

                <!-- Colonne droite 1/2 -->
                <div class="hidden lg:flex w-1/2 h-full items-center justify-end pr-8">
                  <div class="h-full w-80 bg-[url('/img/right_banner.png')] bg-contain bg-center bg-no-repeat pointer-events-none"></div>
                </div>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <div v-for="(item, index) in getMenuData()" :key="index">
                    <a-card
                        class="cursor-pointer text-center !border-none p-0 rounded-sm shadow-md hover:shadow-lg hover:scale-105 transition-all duration-300 overflow-hidden"
                        :style="{ backgroundColor: item.color }"
                        @click="handleSelectMenu(item)"
                        :disabled="can(item.key)"
                    >
                        <div class="text-white text-4xl py-4">
                            <font-awesome-icon :icon="item.icon" />
                        </div>
                        <template #actions>
                            <div
                                :style="{ backgroundColor: item.color }"
                                style="filter: brightness(80%)"
                                class="text-white text-base font-normal py-2 px-4"
                            >
                                {{ item.title }}
                            </div>
                        </template>
                    </a-card>
                </div>
            </div>

        </div>
    </AuthenticatedLayout>
</template>

<style>
.ant-card .ant-card-actions {
    @apply !rounded-b-sm !border-none
}

.ant-card .ant-card-actions>li {
    @apply !my-0 !text-left
}

@keyframes typing {
    from { width: 0; }
    to { width: 100%; }
}

@keyframes blink-caret {
    from, to { border-color: transparent; }
    50% { border-color: transparent; }
}

.typewriter h2 {
    overflow: hidden;
    border-right: 3px solid white;
    white-space: nowrap;
    width: 0;
    animation: typing 4s steps(40, end) forwards, blink-caret 0.75s step-end infinite;
}

</style>

<script setup>
import {computed, defineProps, onBeforeUnmount, onMounted, ref, watch, watchEffect} from 'vue';
import {router} from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {getMenuData} from '@/Layouts/menu-data.js';
import {can} from "@/Utils/functions.js";

const props = defineProps({
    title: {
        type: String,
        required: true,
    },
    selectedMenu: {
        type: String,
        required: true,
    },
    noPadding: {
        type: Boolean,
        default: false,
    },
    showNavigation: {
        type: Boolean,
        default: true
    }
});

const currentMenu = ref({});
const isModalOpen = ref(false);
const currentPage = ref(0);
const itemsPerPage = 9;
const slideDirection = ref('next');

// Appel initial lors du montage
onMounted(() => {
    const allMenus = getMenuData();
    currentMenu.value = allMenus.find(menu => {
        if (!menu.childrens) return false;
        return menu.childrens.some(child => child.route === props.selectedMenu || child.key === props.selectedMenu);
    });
    document.addEventListener('keydown', handleKeyDown);
});

onBeforeUnmount(() => {
    document.removeEventListener('keydown', handleKeyDown);
});

const handleKeyDown = (e) => {
    if (e.key === 'Escape' && isModalOpen.value) {
        closeModal();
    }
};

// Toggle du modal avec animation
const toggleModal = () => {
    isModalOpen.value = !isModalOpen.value;
    if (isModalOpen.value) {
        document.body.style.overflow = 'hidden';
    } else {
        document.body.style.overflow = '';
        setTimeout(() => currentPage.value = 0, 300);
    }
};

// Fermer le modal
const closeModal = () => {
    isModalOpen.value = false;
    document.body.style.overflow = '';
    setTimeout(() => currentPage.value = 0, 300);
};

// Navigation vers une route
const navigateTo = (smenu) => {
    router.get(route(smenu.route, smenu.param));
    closeModal();
};

// Obtenir tous les boutons du menu (en excluant ceux avec hideInModal)
const allMenuButtons = computed(() => {
    const childrens = currentMenu.value?.childrens || [];
    return childrens.filter(child => !child.hideInModal);
});

const totalPages = computed(() => {
    return Math.ceil(allMenuButtons.value.length / itemsPerPage);
});

const paginatedMenuButtons = computed(() => {
    const start = currentPage.value * itemsPerPage;
    const end = start + itemsPerPage;
    return allMenuButtons.value.slice(start, end);
});

const nextPage = () => {
    if (currentPage.value < totalPages.value - 1) {
        slideDirection.value = 'next';
        currentPage.value++;
    }
};

const prevPage = () => {
    if (currentPage.value > 0) {
        slideDirection.value = 'prev';
        currentPage.value--;
    }
};

const goToPage = (page) => {
    slideDirection.value = page > currentPage.value ? 'next' : 'prev';
    currentPage.value = page;
};
</script>

<template>
    <AuthenticatedLayout :title="title" :no-padding="noPadding">
        <div class="overflow-hidden flex flex-col flex-1 gap-2">
            <div class="flex-1 flex flex-col">
                <transition name="slide-fade" appear>
                    <div class="mb-0">
                        <div v-if="$slots.top" class="mb-2">
                            <slot name="top"/>
                        </div>
                        <div class="bg-white rounded-md overflow-hidden" :class="{ 'p-0': noPadding }"
                             style="min-height: calc(100vh - 170px)">
                            <slot></slot>
                        </div>
                    </div>
                </transition>
            </div>

            <!-- Barre de navigation du bas avec l'icône au centre -->
            <div class="fixed bottom-0 h-16 left-0 w-full z-50 pointer-events-none" v-if="$page.props.auth.user">

                <div v-if="showNavigation"
                     class="absolute inset-0 bg-white pointer-events-auto
                [-webkit-mask:radial-gradient(circle_45px_at_50%_50%,transparent_98%,black_100%)]
                [mask:radial-gradient(circle_30px_at_50%_10%,transparent_98%,black_100%)]"
                >
                </div>

                <div class="flex justify-center -mt-12">
                    <div class="relative menu-button-container bg-gradient-to-t from-primary to-yellow-500 rounded-full p-2 pointer-events-auto">
                        <button @click="toggleModal"Sous
                                class="nav-button bg-white rounded-full p-2 hover:scale-105 transition-transform duration-300 shadow-lg outline-none focus:outline-none">
                            <svg class="text-primary w-6 h-6 lg:h-6 lg:w-6" viewBox="0 0 24 24" fill="currentColor">
                                <rect x="3" y="3" width="8" height="8" rx="1"></rect>
                                <rect x="14" y="3" width="8" height="8" rx="1"></rect>
                                <rect x="3" y="14" width="8" height="8" rx="1"></rect>
                                <rect x="14" y="14" width="8" height="8" rx="1"></rect>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Modal pour les options du menu avec fond flouté -->
            <transition name="modal-fade">
                <div v-if="isModalOpen" class="fixed inset-0 flex items-end justify-center z-50" @click="closeModal">
                    <div class="absolute inset-0 bg-black bg-opacity-60 backdrop-blur-sm"></div>
                    <div class="relative w-full max-w-md mb-24" @click.stop>
                        <transition
                            enter-active-class="transition-all duration-300 ease-out"
                            enter-from-class="transform translate-y-full opacity-0"
                            enter-to-class="transform translate-y-0 opacity-100"
                            leave-active-class="transition-all duration-200 ease-in"
                            leave-from-class="transform translate-y-0 opacity-100"
                            leave-to-class="transform translate-y-full opacity-0"
                        >
                            <div v-if="isModalOpen"
                                 class="bg-gradient-to-b from-primary to-green-800 w-full max-w-md rounded-3xl p-4 shadow-2xl border-t-2 border-white">
                                <!-- Indicateur de défilement -->
                                <div class="flex justify-center mb-4">
                                    <div class="w-12 h-1 bg-white rounded-full opacity-100"></div>
                                </div>

                                <div class="flex justify-between items-center mb-6">
                                    <h3 class="text-white font-semibold text-lg">Navigation</h3>
                                    <button
                                        @click="closeModal"
                                        class="bg-transparent hover:bg-white/15 text-white p-2 rounded-full transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-primary"
                                    >
                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd"
                                                  d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                  clip-rule="evenodd"/>
                                        </svg>
                                    </button>
                                </div>

                                <div class="relative">
                                    <button v-if="totalPages > 1 && currentPage > 0" @click="prevPage"
                                            class="absolute left-0 top-1/2 -translate-y-1/2 z-20 bg-white/10 hover:bg-white/30 rounded-full p-2 text-white transition-colors focus:outline-none">
                                        <font-awesome-icon icon="fa-solid fa-chevron-left" class="h-5 w-5"/>
                                    </button>
                                    <button v-if="totalPages > 1 && currentPage < totalPages - 1" @click="nextPage"
                                            class="absolute right-0 top-1/2 -translate-y-1/2 z-20 bg-white/10 hover:bg-white/30 rounded-full p-2 text-white transition-colors focus:outline-none">
                                        <font-awesome-icon icon="fa-solid fa-chevron-right" class="h-5 w-5"/>
                                    </button>

                                    <div class="overflow-hidden rounded-xl bg-[#004B27] flex items-start">
                                        <transition :name="slideDirection === 'next' ? 'slide-left' : 'slide-right'"
                                                    mode="out-in">
                                            <div :key="currentPage" class="grid grid-cols-3 gap-4 p-4 w-full">
                                                <button
                                                    v-for="smenu in paginatedMenuButtons"
                                                    :key="smenu.key"
                                                    @click="navigateTo(smenu)"
                                                    class="group flex flex-col items-center justify-center py-4 px-2 rounded-xl transition-all duration-300 focus:outline-none group hover:-translate-y-1 hover:shadow-lg"
                                                    :class="{
                              'bg-gradient-to-b from-yellow-600 to-primary text-white scale-105 shadow-lg': smenu.key === selectedMenu,
                              'bg-white text-black hover:bg-gradient-to-b hover:from-yellow-600 hover:to-primary hover:text-white': smenu.key !== selectedMenu
                            }"
                                                >
                          <span
                              class="mb-2 w-11 h-11 rounded-full flex items-center justify-center transition-all duration-300"
                              :class="{
                                'bg-white bg-opacity-20 ': smenu.key === selectedMenu,
                                'bg-primary group-hover:bg-white group-hover:bg-opacity-20': smenu.key !== selectedMenu
                              }"
                          >
                            <font-awesome-icon
                                :icon="smenu.icon ?? 'fa-solid fa-house'"
                                class="text-lg text-white transition-all duration-300"
                            />
                          </span>

                                                    <span
                                                        class="text-md font-medium text-center line-clamp-2 px-2 w-20 "
                                                        :class="{
                              'text-white': smenu.key === selectedMenu,
                              'text-black group-hover:text-white': smenu.key !== selectedMenu
                            }"
                                                    >
                            {{ smenu.title }}
                          </span>
                                                </button>
                                            </div>
                                        </transition>
                                    </div>
                                </div>

                                <div v-if="totalPages > 1" class="flex justify-center items-center pt-4 pb-1 space-x-2">
                                    <button
                                        v-for="page in totalPages"
                                        :key="page"
                                        @click="goToPage(page - 1)"
                                        class="w-2 h-2 rounded-full transition-all duration-300"
                                        :class="[currentPage === page - 1 ? 'bg-white scale-125' : 'bg-white bg-opacity-50 hover:bg-opacity-75']"
                                    ></button>
                                </div>
                            </div>

                        </transition>
                    </div>
                </div>
            </transition>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.slide-fade-enter-active,
.slide-fade-leave-active {
    transition: all 600ms cubic-bezier(0.22, 1, 0.36, 1);
}

.slide-fade-enter-from,
.slide-fade-leave-to {
    opacity: 0;
    transform: translateX(100px);
}

.menu-button-container {
    position: relative;
    top: 18px; /* Légèrement plus bas pour accommoder le bouton plus grand */
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.nav-button {
    transition: all 0.3s ease;
}

.nav-button:active {
    transform: scale(0.95);
}

/* Transition rapide pour l'apparition du modal */
.modal-fade-enter-active {
    transition: opacity 0.2s ease;
}

/* Transition plus lente pour la disparition du modal */
.modal-fade-leave-active {
    transition: opacity 0.4s ease;
}

.modal-fade-enter-from,
.modal-fade-leave-to {
    opacity: 0;
}

/* Transition rapide pour l'apparition du menu */
.slide-up-enter-active {
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

/* Transition plus lente pour la disparition du menu */
.slide-up-leave-active {
    transition: transform 0.45s cubic-bezier(0.16, 1, 0.3, 1);
}

.slide-up-enter-from,
.slide-up-leave-to {
    transform: translateY(100%);
}

.icon-container {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    width: 44px; /* Plus grand */
    height: 44px; /* Plus grand */
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.menu-item {
    background: rgba(255, 255, 255, 0.05);
    position: relative;
    overflow: hidden;
}

.menu-item:hover {
    background: rgba(255, 255, 255, 0.1);
    transform: translateY(-3px);
}

.menu-item:hover .icon-container {
    background: rgba(255, 255, 255, 0.2);
}

.menu-item-active {
    background: linear-gradient(145deg, rgba(139, 92, 246, 0.3), rgba(79, 70, 229, 0.3));
    box-shadow: 0 4px 12px rgba(139, 92, 246, 0.2);
}

.menu-item-active .icon-container {
    background: rgba(255, 255, 255, 0.2);
}

.menu-item-inactive {
    opacity: 0.8;
}

.slide-left-enter-active,
.slide-left-leave-active,
.slide-right-enter-active,
.slide-right-leave-active {
    transition: all 300ms ease-in-out;
}

.slide-left-enter-from {
    opacity: 0;
    transform: translateX(30px);
}

.slide-left-leave-to {
    opacity: 0;
    transform: translateX(-30px);
}

.slide-right-enter-from {
    opacity: 0;
    transform: translateX(-30px);
}

.slide-right-leave-to {
    opacity: 0;
    transform: translateX(30px);
}
</style>

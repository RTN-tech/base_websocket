<template>
    <div class="relative">
        <!-- Avatar principal avec preview -->
        <a-dropdown
            :trigger="['click']"
            placement="topRight"
            arrow
            :getPopupContainer="triggerNode => triggerNode.parentNode"
        >
            <div
                class="h-12 cursor-pointer flex items-center gap-3 group relative
                 md:border md:border-white/20
                 md:bg-white/20 md:hover:bg-white/30
                 py-1 px-3 rounded-lg transition-all duration-200"
            >
                <!-- Avatar toujours visible -->
                <a-avatar
                    shape="circle"
                    :size="28"
                    class="bg-gray-300 text-primary font-bold ring-2 ring-white"
                >
                    {{ userInitial }}
                </a-avatar>

                <!-- Infos utilisateur (cachées sur mobile, visibles dès md:) -->
                <div class="hidden md:block text-white">
                    <div class="capitalize font-medium text-base">
                        {{ userName }}
                    </div>
                    <div class="truncate text-xs text-white/50">
                        {{ userType }}
                    </div>
                </div>

                <!-- Chevron (caché sur mobile, visible dès md:) -->
                <div class="hidden md:inline-flex w-6 h-6 justify-center items-center rounded-full bg-white/50">
                    <font-awesome-icon
                        icon="fa-solid fa-chevron-down"
                        class="text-primary rotate-0 group-hover:rotate-180 transition-all duration-300"
                    />
                </div>
            </div>


            <template #overlay>
                <a-menu
                    class="w-auto !text-gray-800 !bg-white border border-gray-200 !rounded-lg !p-0 !shadow-2xl overflow-hidden">
                    <!-- Header utilisateur -->

                    <!-- Actions -->
                    <div class="py-2">
                        <a-menu-item key="profile"
                                     class="group !text-gray-700 hover:!text-primary hover:font-meduim hover:!bg-gray-100 transition-colors duration-150 !mx-2 !rounded-md">
                            <Link :href="route('profile.edit')" class="flex items-center space-x-3 py-1">
                                <font-awesome-icon icon="fa-solid fa-user"
                                                   class="text-gray-500 group-hover:text-primary w-4 transition-colors duration-150"/>
                                <span>Mon Profil</span>
                            </Link>
                        </a-menu-item>

                        <a-menu-item key="settings"
                                     class="group !text-gray-700 hover:!text-primary hover:font-meduim hover:!bg-gray-100 transition-colors duration-150 !mx-2 !rounded-md">
                            <div class="flex items-center space-x-3 py-1 cursor-pointer">
                                <font-awesome-icon icon="fa-solid fa-cog"
                                                   class="text-gray-500 group-hover:text-primary w-4 transition-colors duration-150"/>
                                <span>Paramètres</span>
                            </div>
                        </a-menu-item>

                        <a-menu-item key="help"
                                     class="group !text-gray-700 hover:!text-primary hover:font-meduim hover:!bg-gray-100 transition-colors duration-150 !mx-2 !rounded-md">
                            <div class="flex items-center space-x-3 py-1 cursor-pointer">
                                <font-awesome-icon icon="fa-solid fa-question-circle"
                                                   class="text-gray-500 group-hover:text-primary w-4 transition-colors duration-150"/>
                                <span>Aide & Support</span>
                            </div>
                        </a-menu-item>

                        <!-- Séparateur -->
                        <a-menu-divider class="!my-2 border-t border-gray-200"/>

                        <!-- Logout -->
                        <a-menu-item key="logout"
                                     class="group !text-gray-700 hover:!text-secondary hover:font-meduim hover:!bg-gray-100 transition-colors duration-150 !mx-2 !rounded-md">
                            <Link :href="route('logout')" method="post" as="fetch"
                                  class="flex items-center space-x-3 py-1">
                                <font-awesome-icon icon="fa-solid fa-right-from-bracket"
                                                   class="text-secondary group-hover:text-secondary w-4 transition-colors duration-150"/>
                                <span>Déconnexion</span>
                            </Link>
                        </a-menu-item>
                    </div>
                </a-menu>
            </template>
        </a-dropdown>
    </div>
</template>

<script setup>
import {Link, usePage} from '@inertiajs/vue3'
import {ref, computed} from 'vue'

const page = usePage()
const userInitial = computed(() => {
    const name = page.props.auth?.user?.nom
    return name ? name.substring(0, 1) : '?'
})
const userName = computed(() => page.props.auth?.user?.nom || '')
const userType = computed(() => page.props.auth?.user?.role || '')
</script>

<style>

/* Flèche dropdown claire */
.ant-dropdown .ant-dropdown-arrow::before {
    @apply !bg-white;
}
</style>

<script setup>
import {onMounted, ref, watch, defineModel} from 'vue';
import {Link} from "@inertiajs/vue3";
import {getMenuData} from "@/Layouts/menu-data.js";

const openDrawer = defineModel('open', { type: Boolean })
const menuItems = ref([])
const search = ref('')

const refreshList = (filter = "") => {
    menuItems.value = [];

    try {
        const data = getMenuData();
        if (Array.isArray(data)) {
            data.forEach((menu) => {
                if (menu.childrens && Array.isArray(menu.childrens)) {
                    const filtered = menu.childrens.filter((sm) => {
                        if (!filter.trim()) return true;
                        return sm.title?.toLowerCase()?.includes(filter.toLowerCase());
                    });
                    menuItems.value.push(...filtered);
                }
            });
        }
    } catch (error) {
        console.error('Error loading menu data:', error);
    }
}

watch(search, (newValue) => {
    refreshList(newValue);
})

onMounted(() => {
    refreshList();
});
</script>

<template>
    <a-drawer
        v-model:open="openDrawer"
        class="drawer-menu !bg-[#1D1D1D] !text-white"
        root-class-name="root-class-name"
        :root-style="{ color: 'blue' }"
        title="RECHERCHE"
        placement="right"
    >
        <a-space direction="vertical" class="w-full px-6 py-3">
            <a-typography-title :level="5" class="!font-normal !text-[#BABABA]">Applications</a-typography-title>
            <div class="components-input-demo-presuffix" id="parent_input_search">
                <a-input v-model:value="search" placeholder="Rechercher" class="bg-[#ECEFF1] border-[#B0BEC5]">
                    <template #prefix>
                        <font-awesome-icon class="text-gray-500 text-sm me-2 border-0" :icon="['fas', 'search']"/>
                    </template>
                </a-input>
            </div>
        </a-space>

        <div style="height: inherit; max-height: calc(100% - 100px)" class="main-scrool !overflow-y-auto">
            <a-menu
                theme="dark"
                mode="inline"
                class="bg-transparent"
            >
                <a-menu-item v-for="item in menuItems" :key="item.key">
                    <Link :href="route(item.route)" class="flex items-center">
                        <font-awesome-icon :icon="item.icon ?? 'fa-solid fa-house'" class="!me-2 p-3 bg-red-600" />
                        <span>{{ item.title }}</span>
                    </Link>
                </a-menu-item>
            </a-menu>
        </div>
        <slot name="content"></slot>

    </a-drawer>
</template>

<style>
.drawer-menu .ant-drawer-body {
    @apply !pt-2 !pb-0 !px-0
}

.drawer-menu .ant-drawer-title {
    @apply !text-white
}

.drawer-menu .ant-drawer-close {
    @apply !text-gray-400 hover:!text-white
}


.drawer-menu .ant-menu-item {
    @apply relative px-3 py-7 m-0 mb-2 w-full rounded-none flex items-center leading-6 text-sm hover:bg-primary hover:rounded-none hover:shadow transition-all duration-300;
}

.drawer-menu .ant-menu-dark .ant-menu-item-selected {
    @apply !bg-red-600
}
</style>

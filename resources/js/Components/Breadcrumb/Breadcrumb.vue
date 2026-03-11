<template>
    <div class="flex flex-col">
        <!-- Title dynamique -->
        <h1 class="text-xl font-bold text-white tracking-tight">
            {{ pageTitle }}
        </h1>

        <!-- Breadcrumb avec ligne de séparation -->
        <a-breadcrumb separator="|" class="-mt-2.5">
<!--            <a-breadcrumb-item v-for="(item, index) in breadcrumbItems" :key="index">
                <span v-if="!item.href" class="text-white font-medium">{{ item.label }}</span>
                <Link v-else :href="item.href" class="!text-white/70 hover:text-primary hover:underline transition-colors font-medium">
                    {{ item.label }}
                </Link>
            </a-breadcrumb-item>-->
        </a-breadcrumb>
    </div>
</template>

<script setup>
import { computed } from "vue";
import { Link, usePage } from "@inertiajs/vue3";
import { getMenuData, getChildrensOfParent, getParentMenu, getMenuItemsByGroup, getMenuItemGroup } from "@/Layouts/menu-data.js";

const props = defineProps({
    otherTitle: {
        required: false,
        type: String,
        default: '',
    }
})

const page = usePage();
const currentRoute = page.props.routeName;
const menus = getMenuData();

function findActiveMenu(route) {
    for (let menu of menus) {
        if (menu.childrens) {
            for (let child of menu.childrens) {
                if (child.route === route) return { parent: menu, child };
            }
        } else if (menu.route === route || (Array.isArray(menu.route) && menu.route.includes(route))) {
            return { parent: null, child: menu };
        }
    }
    return { parent: null, child: null };
}

const activeMenu = findActiveMenu(currentRoute);

// Trouver le groupe de l'élément actif
const currentGroup = getMenuItemGroup(currentRoute);

// Détermine le titre principal
const pageTitle = computed(() => {
    if (props.otherTitle) return props.otherTitle;
    const parent = getParentMenu(currentRoute);
    return parent ? parent.title : "Home";
});

// Construire le breadcrumb dynamiquement
const breadcrumbItems = computed(() => {
    const items = [];

    if (activeMenu.parent) {
        if (currentGroup) {
            // Récupérer uniquement les éléments du même groupe
            const groupItems = getMenuItemsByGroup(activeMenu.parent.key, currentGroup);
            groupItems.forEach(item => {
                items.push({
                    label: item.title,
                    href: item.route === currentRoute ? null : route(item.route),
                });
            });
        } else {
            // Si pas de groupe défini, afficher tous les sous-menus
            const siblings = getChildrensOfParent(activeMenu.parent.key);
            siblings.forEach(sib => {
                items.push({
                    label: sib.title,
                    href: sib.route === currentRoute ? null : route(sib.route),
                });
            });
        }
    } else if (activeMenu.child) {
        // Si c'est un menu principal sans parent
        items.push({
            label: activeMenu.child.title,
            href: null
        });
    }

    return items;
});
</script>

<style scoped>
:deep(.ant-breadcrumb a) {
    text-decoration: none;
}

:deep(.ant-breadcrumb .ant-breadcrumb-separator) {
    @apply !text-white/50;
}
</style>

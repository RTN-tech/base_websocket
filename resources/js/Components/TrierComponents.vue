<template>
    <div class="relative flex justify-end">
        <a-dropdown v-model:open="isDropdownOpen" trigger="click">
            <a-button>
                Trier
                <DownOutlined />
            </a-button>

            <template #overlay>
                <div class="p-4 w-72 bg-white shadow-lg rounded-md" @click.stop>
                    <form-item label="Choisir">
                        <a-select v-model:value="selectedSortBy" :options="formattedOptions" size="large" show-search
                            class="w-full" @change="updateSortBy" :allowClear="true"/>
                    </form-item>

                    <form-item label="Trier par" class="mt-2">
                        <a-select v-model:value="selectedOrder" :options="Tri" size="large" class="w-full"
                            @change="updateOrder" allow-clear/>
                    </form-item>

                    <div class="mt-4 text-right">
                        <a-button type="primary" @click="applyFilter">
                            Appliquer
                        </a-button>
                    </div>
                </div>
            </template>
        </a-dropdown>
    </div>
</template>

<script setup>
import { computed, ref, watch } from "vue";
import { DownOutlined } from "@ant-design/icons-vue";
import FormItem from "@/Components/FormItem.vue";
import { reloadPage } from "@/Utils/functions.js";

const props = defineProps({
    data: {
        type: Array,
        default: () => []
    },
    filters: {
        type: Object,
        default: () => ({ sort_by: null, order: null })
    }
});

// Gère l'ouverture du dropdown
const isDropdownOpen = ref(false);

// Variables réactives pour stocker les valeurs des selects
const selectedSortBy = ref(props.filters.sort_by);
const selectedOrder = ref(props.filters.order);

// Options de tri
const Tri = ref([
    { label: "A-Z", value: "asc" },
    { label: "Z-A", value: "desc" },
]);

// Formatage des options pour le sélecteur
const formattedOptions = computed(() => {
    return props.data
        .filter(item => item.show) // Vérifie si `show` est true pour afficher l'option
        .map(item => ({
            label: item.title,
            value: item.key,
            parent: item.parent
        }));
});

// Met à jour `sort_by`
const updateSortBy = (value) => {
    selectedSortBy.value = value;
};

// Met à jour `order`
const updateOrder = (value) => {
    selectedOrder.value = value;
};

// Appliquer les filtres sélectionnés
const applyFilter = () => {
    isDropdownOpen.value = false; // Ferme le dropdown après l’application

    // Recherche la colonne parente si elle existe
    const parentColumn = props.data.find(col => col.key === selectedSortBy.value)?.parent || null;

    // Mise à jour des filtres
    const updatedFilters = {
        ...props.filters,
        sort_by: selectedSortBy.value,
        order: selectedOrder.value,
        parent: parentColumn
    };

    // Recharge la page avec les nouveaux filtres
    reloadPage(updatedFilters);
};

</script>

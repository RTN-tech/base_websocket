<template>
    <div class="fixed bottom-0 w-full bg-white border-t border-gray-200 px-8 h-16 flex items-center z-10">
        <div class="flex items-center justify-between w-full">
            <div class="text-sm text-gray-600">
                Total : <span class="font-semibold">{{ pagination.total }}</span>
            </div>

            <div class="flex items-center gap-6">
                <div class="flex items-center gap-3">
                    <span class="text-sm text-gray-600">Afficher :</span>
                    <a-select
                        :value="pagination.per_page"
                        style="width: 80px"
                        placement="topRight"
                        @change="onPageSizeChange"
                    >
                        <a-select-option :value="10">10</a-select-option>
                        <a-select-option :value="25">25</a-select-option>
                        <a-select-option :value="50">50</a-select-option>
                        <a-select-option :value="100">100</a-select-option>
                    </a-select>
                </div>

                <span class="text-sm text-gray-600">
                    Affiche de {{ pagination.from || 0 }} à {{ pagination.to || 0 }} sur {{ pagination.total }}
                </span>

                <div>
                    <a-pagination
                        v-model:current="currentPage"
                        :total="pagination.total"
                        :page-size="pagination.per_page"
                        :show-total="false"
                        :show-size-changer="false"
                        size="small"
                        @change="onPageChange"
                    />
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import {ref, watch} from 'vue';

const props = defineProps({
    pagination: {
        type: Object,
        required: true
    }
});

const emit = defineEmits(['change', 'pageSizeChange']);

// 1. On crée une ref locale initialisée par la prop
const currentPage = ref(props.pagination.current_page);

// 2. IMPORTANT : On surveille si la prop change (quand Inertia répond)
// pour synchroniser notre ref locale
watch(() => props.pagination.current_page, (newVal) => {
    currentPage.value = newVal;
});

const onPageChange = (page) => {
    // La valeur de currentPage change déjà grâce au v-model
    emit('change', page);
};

const onPageSizeChange = (size) => {
    emit('pageSizeChange', size);
};
</script>
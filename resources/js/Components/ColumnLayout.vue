<script setup>
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import { ref, onMounted, onUnmounted, watch } from "vue";
import { apiRequest } from "@/Utils/FiltreUtils";

const props = defineProps({
    title: String,
    items: { type: Array, default: () => [] },
    routeName: String,
    searchField: { type: String, default: 'search' },
    currentPage: Number,
    lastPage: Number,
    loading: { type: Boolean, default: false },
    emptyIcon: String,
    emptyTitle: String,
    emptyMessage: String,
    showParentMessage: Boolean,
    selectParentMessage: String,
    searchPlaceholder: { type: String, default: 'Rechercher...' },
    borderColor: { type: String, default: '#1890ff' }
});

const emit = defineEmits(['load-more', 'search']);

const localSearch = ref('');
const showSearch = ref(false);
const scrollContainer = ref(null);
const sentinel = ref(null);
let observer = null;
let debounceTimer = null;

watch(localSearch, (newVal) => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        emit('search', { [props.searchField]: newVal });
    }, 400);
});

const handleLoadMore = () => {
    if (props.currentPage < props.lastPage && !props.loading) {
        emit('load-more');
    }
};

onMounted(() => {
    observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
            handleLoadMore();
        }
    }, {
        root: scrollContainer.value,
        rootMargin: '50px',
        threshold: 0.1
    });

    if (sentinel.value) {
        observer.observe(sentinel.value);
    }
});

onUnmounted(() => {
    if (observer) observer.disconnect();
    if (debounceTimer) clearTimeout(debounceTimer);
});

const toggleSearch = () => {
    showSearch.value = !showSearch.value;
    if (!showSearch.value) {
        localSearch.value = '';
        emit('search', { [props.searchField]: '' });
    }
};
</script>

<template>
    <div class="h-full flex flex-col rounded-2xl border border-gray-100 shadow-sm overflow-hidden" :style="{ backgroundColor: borderColor }">
        <!-- Header Section -->
        <div class="px-6 py-3 flex items-center justify-between" :style="{ borderBottom: `3px solid ${borderColor}` }">
           <div class="flex-1 flex items-center gap-2">
             <span class="flex-shrink-0 w-3 h-3 rounded-full bg-white"></span>
             <span class="font-bold text-white text-lg truncate">{{ title }}</span>
           </div>
            <button
                @click="toggleSearch"
                class="w-8 h-8 rounded-full flex items-center justify-center transition-all duration-200 text-white"
                :style="{ backgroundColor: showSearch ? borderColor : '#ffffff', color: showSearch ? 'white' : '#9ca3af' }"
            >
                <font-awesome-icon icon="fa-solid fa-magnifying-glass" class="text-sm" />
            </button>
        </div>

        <!-- Search Bar -->
        <transition name="search-slide">
            <div v-if="showSearch" class="px-4 py-2">
                <div class="relative">
                    <a-input
                        v-model:value="localSearch"
                        :placeholder="searchPlaceholder"
                        allow-clear
                        size="large"
                        class="!rounded-lg !border-gray-200 hover:!border-primary focus:!border-primary transition-colors"
                    />
                    <font-awesome-icon
                        icon="fa-solid fa-magnifying-glass"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"
                    />
                </div>
            </div>
        </transition>

        <!-- Content Section -->
        <div ref="scrollContainer" class="flex-1 overflow-y-auto bg-gray-100 p-6 rounded-t-2xl">
            <div v-if="showParentMessage" class="h-full flex flex-col items-center justify-center opacity-40">
                <font-awesome-icon icon="fa-solid fa-arrow-pointer" class="text-4xl mb-3 text-gray-300" />
                <p class="text-sm text-gray-500 font-medium">{{ selectParentMessage }}</p>
            </div>

            <div v-else class="space-y-3">
                <slot :items="items"></slot>

                <!-- Empty State -->
                <div v-if="items.length === 0 && !loading" class="py-16 text-center">
                    <div class="flex justify-center mb-4">
                        <font-awesome-icon :icon="emptyIcon" class="text-5xl text-gray-200" />
                    </div>
                    <p class="font-semibold text-gray-700 text-sm">{{ emptyTitle }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ emptyMessage }}</p>
                </div>

                <!-- Loading Sentinel -->
                <div
                    ref="sentinel"
                    class="h-12 flex items-center justify-center"
                    v-show="currentPage < lastPage || loading"
                >
                    <div v-if="loading" class="flex items-center gap-2">
                        <div class="animate-spin rounded-full h-4 w-4 border-2 border-gray-300 border-t-primary"></div>
                        <span class="text-xs text-gray-400 font-medium">Chargement...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.search-slide-enter-active, .search-slide-leave-active {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.search-slide-enter-from, .search-slide-leave-to {
    opacity: 0;
    transform: translateY(-8px);
    max-height: 0;
}

.search-slide-enter-to, .search-slide-leave-from {
    opacity: 1;
    transform: translateY(0);
    max-height: 70px;
}

:deep(.ant-input) {
    transition: all 0.2s ease;
}

:deep(.ant-input:hover) {
    border-color: var(--primary) !important;
}

:deep(.ant-input-focused) {
    box-shadow: 0 0 0 2px rgba(var(--primary-rgb), 0.1);
}
</style>

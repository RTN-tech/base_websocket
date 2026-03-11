<script setup>
import { defineProps, defineEmits, ref } from 'vue';
import ContextMenu from '@/Components/ContextMenu.vue';

const props = defineProps({
  items: {
    type: Array,
    default: () => []
  },
  gridColsClass: {
    type: String,
    default: 'grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-7'
  },
  isFileSelected: {
    type: Function,
    default: () => false
  }
});

const emit = defineEmits(['menu-click', 'context-menu', 'toggle-select']);

const showContextMenu = ref(false);
const contextMenuX = ref(0);
const contextMenuY = ref(0);
const selectedFile = ref(null);

const handleContextMenu = (e, item = null) => {
  e.preventDefault();
  selectedFile.value = item;
  contextMenuX.value = e.x;
  contextMenuY.value = e.y;
  showContextMenu.value = true;
  emit('context-menu', { x: e.x, y: e.y, item });
};

const handleMenuClick = (payload) => {
  const { action, file } = payload;
  selectedFile.value = file;
  emit('menu-click', { action, file });
};

const handleToggleSelect = (itemId) => {
  emit('toggle-select', itemId);
};
</script>

<template>
  <div class="flex-1 overflow-y-auto p-6" @contextmenu.right.prevent="handleContextMenu">
    <div :class="['grid', gridColsClass, 'gap-5 pb-12']">
      <!-- Slot pour les items -->
      <slot :items="items" :onContextMenu="handleContextMenu" :isFileSelected="props.isFileSelected" :onToggleSelect="handleToggleSelect">
        <!-- Fallback: Si aucun slot fourni -->
        <div v-if="items.length === 0" class="col-span-full text-center py-12 text-gray-500">
          Aucun élément
        </div>
      </slot>
    </div>

    <!-- Context Menu -->
    <ContextMenu
        :show="showContextMenu"
        @update:show="showContextMenu = $event"
        :x="contextMenuX"
        :y="contextMenuY"
        :selected-file="selectedFile"
        @menu-click="handleMenuClick"
    />
  </div>
</template>

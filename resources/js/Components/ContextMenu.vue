<template>
  <a-dropdown
    :trigger="['contextmenu']"
    @openChange="(val) => !val && closeMenu()"
    :open="show"
  >
    <slot />

    <template #overlay>
      <a-menu @click="handleMenuClick" class="min-w-[200px]">
        <template v-for="(item, index) in menuItems" :key="index">
          <!-- Separator -->
          <a-menu-divider v-if="item.separator" />

          <!-- Menu item -->
          <a-menu-item v-else :key="item.action">
            <template #icon>
              <font-awesome-icon
                :icon="item.icon"
                :class="['text-sm', item.iconColor]"
              />
            </template>
            <span :class="item.isDanger ? 'text-red-600' : ''">{{ item.label }}</span>
          </a-menu-item>
        </template>
      </a-menu>
    </template>
  </a-dropdown>
</template>

<script setup>
import { defineProps, defineEmits, computed } from 'vue';

const props = defineProps({
  show: Boolean,
  selectedFile: Object,
  itemType: {
    type: String,
    default: 'folder'
  }
});

const emit = defineEmits(['update:show', 'menu-click']);

const menuItems = computed(() => {
  const isFolder = props.itemType === 'folder';

  return [
    {
      action: 'Dossier',
      icon: 'fa-solid fa-folder',
      iconColor: 'text-primary',
      label: isFolder ? 'Dossier le dossier' : 'Dossier'
    },
    {
      action: 'renommer',
      icon: 'fa-solid fa-pen-to-square',
      iconColor: 'text-orange-500',
      label: 'Renommer'
    },
    {
      action: 'Nouveau',
      icon: 'fa-solid fa-plus',
      iconColor: 'text-primary',
      label: isFolder ? 'Nouveau le dossier' : 'Ajouter à un dossier'
    },
    {
      action: 'partager',
      icon: 'fa-solid fa-share-nodes',
      iconColor: 'text-blue-600',
      label: 'Partager'
    },
    { separator: true },
    {
      action: 'supprimer',
      icon: 'fa-solid fa-trash-can',
      iconColor: 'text-red-600',
      label: 'Supprimer',
      isDanger: true
    }
  ];
});

const handleMenuClick = (e) => {
  emit('menu-click', { action: e.key, file: props.selectedFile });
  closeMenu();
};

const closeMenu = () => {
  emit('update:show', false);
};
</script>

<style scoped>
:deep(.ant-dropdown-menu) {
  animation: fadeIn 0.15s ease-in-out;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: scale(0.95);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}
</style>

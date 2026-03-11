<script setup>
import { computed } from 'vue';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';

const props = defineProps({
  item: Object,
  fileIcon: String,
  getInfoLabel: Function,
  canPaste: Boolean,
  isPublicContext: {
    type: Boolean,
    default: false
  }
});

const emit = defineEmits([
  'open', 'new-folder', 'download', 'rename', 'copy', 'paste', 
  'share-user', 'share-group', 'share-public', 'organize-move', 
  'archive', 'info-details', 'info-properties', 'info-history', 
  'info-permissions', 'info-share', 'delete'
]);

const mainMenuItems = computed(() => {
  const items = [];

  // 0. Ouvrir (Toujours dispo si on voit l'élément)
  items.push({
    type: 'item',
    key: 'open',
    label: (props.item?.type === 'dossier' || props.item?.type === 'folder') ? 'Ouvrir le dossier' : 'Ouvrir / Voir',
    icon: 'fa-solid fa-folder-open',
    iconColor: 'text-primary',
    hoverBg: 'hover:!bg-green-50'
  });

  // 1. Télécharger (Si autorisé en public ou si contexte privé)
  const canDownload = !props.isPublicContext || props.item?.public_permissions?.includes('telecharger');
  if (canDownload) {
    items.push({
      type: 'item',
      key: 'download',
      label: 'Télécharger',
      icon: 'fa-solid fa-download',
      iconColor: 'text-blue-600',
      hoverBg: 'hover:!bg-blue-50'
    });
  }

  // --- ACTIONS RÉSERVÉES AU MODE PRIVÉ ---
  if (!props.isPublicContext) {
    if (props.item && (props.item.type === 'folder' || props.item.type === 'dossier')) {
        items.push({
            type: 'item',
            key: 'new-folder',
            label: 'Nouveau dossier',
            icon: 'fa-solid fa-folder-plus',
            iconColor: props.item?.is_protected ? 'text-gray-400' : 'text-green-600',
            hoverBg: props.item?.is_protected ? '' : 'hover:!bg-green-50',
            disabled: props.item?.is_protected
        });
    }

    items.push({
        type: 'item',
        key: 'rename',
        label: 'Renommer',
        icon: 'fa-solid fa-pen-to-square',
        iconColor: props.item?.is_protected ? 'text-gray-400' : 'text-orange-500',
        hoverBg: props.item?.is_protected ? '' : 'hover:!bg-orange-50',
        disabled: props.item?.is_protected
    });

    items.push({ type: 'divider' });

    items.push({
        type: 'submenu',
        key: 'share',
        label: 'Partager',
        icon: 'fa-solid fa-share-nodes',
        iconColor: 'text-primary',
        hoverBg: 'hover:!bg-green-50',
        children: [
            {key: 'share-user', label: 'Partager avec un utilisateur', icon: 'fa-solid fa-user-plus'},
            {key: 'share-group', label: 'Partager avec un groupe', icon: 'fa-solid fa-users'},
            {key: 'share-public', label: 'Lien public', icon: 'fa-solid fa-link'}
        ]
    });

    items.push({
        type: 'submenu',
        key: 'organize',
        label: 'Organiser',
        icon: 'fa-solid fa-folder-open',
        iconColor: props.item?.is_protected ? 'text-gray-400' : 'text-primary',
        hoverBg: props.item?.is_protected ? '' : 'hover:!bg-green-50',
        disabled: props.item?.is_protected,
        children: [
            {key: 'organize-move', label: 'Déplacer', icon: 'fa-solid fa-arrow-right'},
            {key: 'copy', label: 'Copier (Ctrl+C)', icon: 'fa-solid fa-copy'},
            {
                key: 'archive', 
                label: props.item?.is_archive ? 'Désarchiver' : 'Archiver', 
                icon: props.item?.is_archive ? 'fa-solid fa-box-open' : 'fa-solid fa-archive',
                iconColor: props.item?.is_archive ? 'text-amber-600' : 'text-primary'
            }
        ]
    });

    // Ajouter l'action Coller si possible
    if (props.canPaste && (props.item?.type === 'folder' || props.item?.type === 'dossier')) {
        items.push({
            type: 'item',
            key: 'paste',
            label: 'Coller ici (Ctrl+V)',
            icon: 'fa-solid fa-paste',
            iconColor: props.item?.is_protected ? 'text-gray-400' : 'text-primary',
            hoverBg: props.item?.is_protected ? '' : 'hover:!bg-green-50',
            disabled: props.item?.is_protected
        });
    }
  }

  items.push({ type: 'divider' });

  // 6. Information (Disponible en public aussi)
  const infoChildren = [
    {key: 'info-properties', label: 'Propriétés', icon: 'fa-solid fa-sliders'},
    {key: 'info-history', label: 'Historique', icon: 'fa-solid fa-history'},
  ];

  if (props.item?.is_mine) {
    infoChildren.push({key: 'info-share', label: 'Partages', icon: 'fa-solid fa-share-nodes'});
  }

  infoChildren.push({key: 'info-permissions', label: 'Permissions', icon: 'fa-solid fa-lock'});

  items.push({
    type: 'submenu',
    key: 'info',
    label: props.getInfoLabel ? props.getInfoLabel() : 'Informations',
    icon: props.fileIcon,
    iconColor: 'text-gray-600',
    hoverBg: 'hover:!bg-gray-50',
    children: infoChildren
  });

  // 7. Supprimer (Privé uniquement)
  if (!props.isPublicContext) {
    items.push({ type: 'divider' });
    items.push({
        type: 'item',
        key: 'delete',
        label: 'Supprimer',
        icon: 'fa-solid fa-trash',
        iconColor: props.item?.is_protected ? 'text-gray-400' : 'text-red-500',
        hoverBg: props.item?.is_protected ? '' : 'hover:!bg-red-50',
        disabled: props.item?.is_protected
    });
  }

  return items;
});

const handleMenuClick = (key, disabled = false) => {
  if (disabled) return;
  emit(key);
};
</script>

<template>
  <a-menu class="border-0" @click="(e) => handleMenuClick(e.key, e.item.disabled)">
    <template v-for="menuItem in mainMenuItems" :key="menuItem.key || `divider-${Math.random()}`">
      <a-menu-item 
        v-if="menuItem.type === 'item'" 
        :key="menuItem.key" 
        :disabled="menuItem.disabled"
        :class="[
          '!py-2 !text-slate-700',
          menuItem.disabled ? '!cursor-not-allowed opacity-50' : menuItem.hoverBg
        ]"
      >
        <template #icon>
          <font-awesome-icon :icon="menuItem.icon" :class="`w-4 h-4 ${menuItem.iconColor}`" />
        </template>
        <span>{{ menuItem.label }}</span>
      </a-menu-item>

      <a-divider v-else-if="menuItem.type === 'divider'" class="!my-0" />

      <a-sub-menu 
        v-else-if="menuItem.type === 'submenu'" 
        :key="menuItem.key" 
        :disabled="menuItem.disabled"
        :class="[
          '!py-2',
          menuItem.disabled ? '!cursor-not-allowed opacity-50' : menuItem.hoverBg
        ]">
        <template #title>
          <font-awesome-icon :icon="menuItem.icon" :class="`w-4 h-4 ${menuItem.iconColor} !me-2`" />
          <span class="!text-slate-700">{{ menuItem.label }}</span>
        </template>
        <a-menu-item 
          v-for="child in menuItem.children" 
          :key="child.key" 
          :class="`!py-2 ${menuItem.hoverBg} !text-slate-700 hover:!bg-transparent`"
        >
          <template #icon>
            <font-awesome-icon :icon="child.icon" :class="`w-4 h-4 ${menuItem.iconColor} !me-2`" />
          </template>
          <span>{{ child.label }}</span>
        </a-menu-item>
      </a-sub-menu>
    </template>
  </a-menu>
</template>

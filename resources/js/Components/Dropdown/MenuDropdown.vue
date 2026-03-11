<script setup>
import {FontAwesomeIcon} from '@fortawesome/vue-fontawesome';
import FileActionMenuContent from './FileActionMenuContent.vue';

const props = defineProps({
  item: Object,
  fileIcon: String,
  showDropdown: Boolean,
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
  'info-permissions', 'info-share', 'delete', 'update:showDropdown'
]);

const handleDropdownChange = (open) => {
  emit('update:showDropdown', open);
};

const handleMenuAction = (action) => {
  emit(action);
};
</script>

<template>
  <a-dropdown
      placement="bottomRight"
      @openChange="handleDropdownChange"
      :overlayClassName="'!p-0'"
      trigger="click">

    <button class="js-menu-dropdown absolute top-2 right-2 p-1 text-gray-400 hover:text-gray-600 z-10 hover:bg-gray-100 rounded flex items-center justify-center w-6 h-6 transition-all" :class="{ 'bg-gray-100 text-gray-600': showDropdown }">
      <font-awesome-icon icon="fa-solid fa-ellipsis-vertical" class="w-5 h-5 text-gray-700" />
    </button>

    <template #overlay>
      <FileActionMenuContent
        :item="item"
        :fileIcon="fileIcon"
        :getInfoLabel="getInfoLabel"
        :canPaste="canPaste"
        :isPublicContext="isPublicContext"
        @open="handleMenuAction('open')"
        @download="handleMenuAction('download')"
        @new-folder="handleMenuAction('new-folder')"
        @rename="handleMenuAction('rename')"
        @share-user="handleMenuAction('share-user')"
        @share-group="handleMenuAction('share-group')"
        @share-public="handleMenuAction('share-public')"
        @organize-move="handleMenuAction('organize-move')"
        @copy="handleMenuAction('copy')"
        @archive="handleMenuAction('archive')"
        @info-properties="handleMenuAction('info-properties')"
        @info-history="handleMenuAction('info-history')"
        @info-share="handleMenuAction('info-share')"
        @info-permissions="handleMenuAction('info-permissions')"
        @delete="handleMenuAction('delete')"
      />
    </template>
  </a-dropdown>
</template>

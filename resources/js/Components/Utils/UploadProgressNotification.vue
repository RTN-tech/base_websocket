<script setup>
import { ref, computed, watch } from 'vue';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';

const props = defineProps({
  uploads: {
    type: Array,
    default: () => []
  }
});

const emit = defineEmits(['close']);

const isExpanded = ref(true);
const isVisible = computed(() => props.uploads.length > 0);

// Auto-minimize after a delay if all are successful
watch(() => props.uploads, (newUploads) => {
  const allFinished = newUploads.length > 0 && newUploads.every(u => u.status === 'success' || u.status === 'error');
  if (allFinished) {
    // Optionally auto-close or minimize
  }
}, { deep: true });

const toggleExpand = () => {
  isExpanded.value = !isExpanded.value;
};

const getStatusIcon = (status) => {
  switch (status) {
    case 'uploading': return 'fa-solid fa-spinner';
    case 'success': return 'fa-solid fa-circle-check';
    case 'error': return 'fa-solid fa-circle-xmark';
    default: return 'fa-solid fa-cloud-arrow-up';
  }
};

const getStatusClass = (status) => {
  switch (status) {
    case 'uploading': return 'text-primary animate-spin';
    case 'success': return 'text-green-500';
    case 'error': return 'text-red-500';
    default: return 'text-gray-400';
  }
};

const activeUploadsCount = computed(() => props.uploads.filter(u => u.status === 'uploading').length);
const totalUploads = computed(() => props.uploads.length);
const finishedUploads = computed(() => props.uploads.filter(u => u.status === 'success').length);
</script>

<template>
  <div v-if="isVisible" 
       class="fixed bottom-6 right-6 z-[2000] w-80 bg-white rounded-t-xl shadow-2xl border border-gray-200 overflow-hidden transition-all duration-300 transform"
       :class="isExpanded ? 'translate-y-0' : 'translate-y-[calc(100%-48px)]'">
    
    <!-- Header -->
    <div @click="toggleExpand" 
         class="h-12 bg-gray-900 text-white flex items-center justify-between px-4 cursor-pointer select-none">
      <span class="text-sm font-medium">
        <template v-if="activeUploadsCount > 0">
          Importation de {{ totalUploads }} élément(s)...
        </template>
        <template v-else-if="finishedUploads === totalUploads">
          {{ totalUploads }} importation(s) terminée(s)
        </template>
        <template v-else>
          Importation
        </template>
      </span>
      <div class="flex items-center gap-3">
        <font-awesome-icon :icon="isExpanded ? 'fa-solid fa-chevron-down' : 'fa-solid fa-chevron-up'" class="text-xs" />
        <button @click.stop="$emit('close')" class="hover:text-red-400 transition-colors">
          <font-awesome-icon icon="fa-solid fa-xmark" />
        </button>
      </div>
    </div>

    <!-- Body (Upload List) -->
    <div class="max-h-80 overflow-y-auto bg-white">
      <div v-for="upload in uploads" :key="upload.id" class="p-4 border-b border-gray-50 last:border-0">
        <div class="flex items-center gap-3 mb-2">
          <div class="w-8 h-8 rounded bg-gray-50 flex items-center justify-center shrink-0">
            <font-awesome-icon :icon="getStatusIcon(upload.status)" :class="getStatusClass(upload.status)" />
          </div>
          <div class="flex-1 min-w-0">
            <div class="text-xs font-semibold text-gray-800 truncate" :title="upload.fileName">
              {{ upload.fileName }}
            </div>
            <div class="text-[10px] text-gray-500">
              <template v-if="upload.status === 'uploading'">{{ upload.progress }}% • Chargement...</template>
              <template v-else-if="upload.status === 'success'">Terminé</template>
              <template v-else-if="upload.status === 'error'">Échec : {{ upload.errorMsg }}</template>
            </div>
          </div>
        </div>
        
        <!-- Progress Bar -->
        <div v-if="upload.status === 'uploading'" class="w-full h-1 bg-gray-100 rounded-full overflow-hidden">
          <div class="h-full bg-primary transition-all duration-300" :style="{ width: `${upload.progress}%` }"></div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
/* Scrollbar custom for the list */
::-webkit-scrollbar {
  width: 4px;
}
::-webkit-scrollbar-track {
  background: #f1f1f1;
}
::-webkit-scrollbar-thumb {
  background: #ccc;
  border-radius: 10px;
}
::-webkit-scrollbar-thumb:hover {
  background: #999;
}
</style>

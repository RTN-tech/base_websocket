<template>
  <div v-if="isVisible" 
       class="fixed bottom-6 right-6 z-[9999] w-80 bg-white rounded-t-xl shadow-2xl border border-gray-200 overflow-hidden transition-all duration-300 transform"
       :class="isExpanded ? 'translate-y-0' : 'translate-y-[calc(100%-48px)]'">
    
    <!-- Header -->
    <div @click="toggleExpand" 
         class="h-12 bg-gray-900 text-white flex items-center justify-between px-4 cursor-pointer select-none">
      <span class="text-sm font-medium">
        <template v-if="isGlobalLoading && activeUploadsCount === 0">
          Chargement en cours...
        </template>
        <template v-else-if="activeUploadsCount > 0">
          Traitement de {{ activeUploadsCount }} élément(s)...
        </template>
        <template v-else-if="totalUploads > 0 && finishedUploads === totalUploads">
          {{ totalUploads }} opération(s) terminée(s)
        </template>
        <template v-else>
          Activités GED
        </template>
      </span>
      <div class="flex items-center gap-3">
        <font-awesome-icon :icon="isExpanded ? 'fa-solid fa-chevron-down' : 'fa-solid fa-chevron-up'" class="text-xs" />
        <button v-if="!isGlobalLoading && activeUploadsCount === 0" @click.stop="closeWidget" class="hover:text-red-400 transition-colors">
          <font-awesome-icon icon="fa-solid fa-xmark" />
        </button>
      </div>
    </div>

    <!-- Body (List) -->
    <div class="max-h-80 overflow-y-auto bg-white">
      <!-- General Navigation Loader -->
      <div v-if="isGlobalLoading" class="p-4 border-b border-gray-50 flex items-center gap-3">
        <div class="w-8 h-8 rounded bg-blue-50 flex items-center justify-center shrink-0">
          <font-awesome-icon icon="fa-solid fa-spinner" class="text-blue-500 animate-spin" />
        </div>
        <div class="flex-1 min-w-0">
          <div class="text-xs font-semibold text-gray-800">Synchronisation...</div>
          <div class="text-[10px] text-gray-500">Mise à jour des données en cours</div>
        </div>
      </div>

      <!-- Uploads List -->
      <div v-for="upload in gedStore.activeUploads" :key="upload.id" class="p-4 border-b border-gray-50 last:border-0">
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

<script setup>
import { ref, computed, watch } from 'vue';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { gedStore } from '@/Stores/GedStore';

const isExpanded = ref(true);
const isGlobalLoading = computed(() => window.isGlobalLoading?.value);

const isVisible = computed(() => {
    return isGlobalLoading.value || gedStore.activeUploads.length > 0;
});

const activeUploadsCount = computed(() => gedStore.activeUploads.filter(u => u.status === 'uploading').length);
const totalUploads = computed(() => gedStore.activeUploads.length);
const finishedUploads = computed(() => gedStore.activeUploads.filter(u => u.status === 'success').length);

const toggleExpand = () => {
  isExpanded.value = !isExpanded.value;
};

const closeWidget = () => {
    gedStore.activeUploads = [];
};

// Auto-close logic: when all finished, wait 4s then clear
watch([isGlobalLoading, () => gedStore.activeUploads], ([loading, uploads]) => {
    const hasActiveUploads = uploads.some(u => u.status === 'uploading');
    const hasFinishedUploads = uploads.length > 0 && !hasActiveUploads;

    if (!loading && hasFinishedUploads) {
        setTimeout(() => {
            // Re-check state before closing to ensure no new activity started
            const stillNoLoading = !window.isGlobalLoading?.value;
            const stillNoActiveUploads = gedStore.activeUploads.every(u => u.status !== 'uploading');
            
            if (stillNoLoading && stillNoActiveUploads) {
                closeWidget();
            }
        }, 4000);
    }
}, { deep: true });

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

// Open automatically when activities start
watch(isVisible, (newVal) => {
    if (newVal) isExpanded.value = true;
});
</script>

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

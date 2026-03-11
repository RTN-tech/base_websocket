<script setup>
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

defineProps({
  ptm: {
    type: Object,
    required: true
  },
  getInitials: {
    type: Function,
    required: true
  },
  getRandomColor: {
    type: Function,
    required: true
  }
});

defineEmits(['edit', 'createTask', 'delete']);
</script>

<template>
  <div class="bg-white rounded-lg border border-gray-200 shadow-sm hover:shadow-md transition-all overflow-hidden">

    <!-- Card Header -->
    <div class="p-3 border-b border-gray-200 flex items-start justify-between gap-2">
      <div class="flex-1">
        <h4 class="text-sm font-bold text-gray-900 line-clamp-1">{{ ptm.titre_ptm }}</h4>
        <span class="text-xs text-gray-500">PTM</span>
      </div>
      <a-dropdown :trigger="['click']" @click.stop>
        <button class="p-1 hover:bg-gray-100 rounded transition-colors flex-shrink-0">
          <font-awesome-icon icon="fa-solid fa-ellipsis-vertical" class="text-gray-600 text-sm"/>
        </button>
        <template #overlay>
          <a-menu>
            <a-menu-item @click.stop="$emit('edit')">
              <font-awesome-icon icon="fa-solid fa-pen-to-square" class="mr-2"/>
              Modifier
            </a-menu-item>
            <a-menu-item @click.stop="$emit('createTask')">
              <font-awesome-icon icon="fa-solid fa-tasks" class="mr-2"/>
              Créer Tâches
            </a-menu-item>
            <a-menu-divider/>
            <a-menu-item danger @click.stop="$emit('delete')">
              <font-awesome-icon icon="fa-solid fa-trash-can" class="mr-2"/>
              Supprimer
            </a-menu-item>
          </a-menu>
        </template>
      </a-dropdown>
    </div>

    <!-- Card Body -->
    <div class="p-3 space-y-2">
      <!-- Dates Row -->
      <div class="flex justify-between items-center text-xs">
        <span class="text-gray-600 font-medium">Début</span>
        <p class="text-gray-900 font-medium">{{ ptm.date_debut_ptm }}</p>
      </div>
      <div class="flex justify-between items-center text-xs">
        <span class="text-gray-600 font-medium">Fin</span>
        <p class="text-gray-900 font-medium">{{ ptm.date_fin_ptm }}</p>
      </div>

      <!-- Description Row -->
      <div v-if="ptm.description_ptm" class="text-xs">
        <span class="text-gray-600 font-medium block mb-1">Description</span>
        <p class="text-gray-700 line-clamp-2 text-xs">{{ ptm.description_ptm }}</p>
      </div>

      <!-- Responsables Row -->
      <div v-if="ptm.responsables?.length" class="flex justify-between items-start text-xs pt-1">
        <span class="text-gray-600 font-medium">Responsables</span>
        <a-avatar-group :max-count="3" :size="24">
          <template v-for="user in ptm.responsables" :key="user.id">
            <a-tooltip :title="user.nom" placement="top">
              <a-avatar v-if="user.avatar_url" :src="user.avatar_url"/>
              <a-avatar v-else :style="{ backgroundColor: getRandomColor(user.nom) }">
                {{ getInitials(user.nom) }}
              </a-avatar>
            </a-tooltip>
          </template>
        </a-avatar-group>
      </div>
    </div>
  </div>
</template>

<style scoped>
.line-clamp-1 {
  display: -webkit-box;
  -webkit-line-clamp: 1;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>

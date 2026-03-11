<script setup>
import {FontAwesomeIcon} from "@fortawesome/vue-fontawesome";

defineProps({
  ptba: {
    type: Object,
    required: true
  },
  isSelected: {
    type: Boolean,
    default: false
  }
});

defineEmits(['select', 'add']);

const getProgressColor = (percent) => {
  if (percent <= 25) return '#52c41a';
  if (percent <= 50) return '#1890ff';
  if (percent <= 75) return '#faad14';
  return '#f5222d';
};
</script>

<template>
  <div
      class="group bg-white rounded-lg border border-gray-200 shadow-sm hover:shadow-md transition-all overflow-hidden cursor-pointer"
      @click="$emit('select', ptba)"
      :class="[
        isSelected
          ? 'border-green-200'
          : 'border-gray-200'
      ]">

    <!-- Card Header -->
    <div class="px-4 py-2 border-b border-gray-200 flex items-start justify-between gap-2">

      <!-- Title & Code -->
      <div class="flex-1 min-w-0">
        <span class="text-sm font-medium text-gray-900 truncate">{{ ptba.nom_ptba }}</span>
      </div>


      <a-tag :color="ptba.statut === 'Actif' ? 'green' : 'orange'"
             class="rounded-full px-3 py-0.5 text-sm font-semibold flex-shrink-0">
        {{ ptba.statut }}
      </a-tag>

      <button
          @click.stop="$emit('add', ptba)"
          class="w-6 h-6 rounded-full bg-gray-200 hover:bg-blue-600 text-white flex items-center justify-center transition-colors flex-shrink-0"
          title="Créer un nouveau Projet">
        <font-awesome-icon icon="fa-solid fa-plus" class="text-sm text-gray-400"/>
      </button>
    </div>

    <!-- Card Body -->
    <div class="px-4 py-4 flex items-center justify-between gap-6">

      <!-- Left Side: Data -->
      <div class="flex-1 space-y-3">
        <!-- Budget -->
        <div>
          <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-0.5">
            Budget
          </div>
          <div class="text-sm font-bold text-gray-900">
            {{ Number(ptba.budget_previsionnel).toLocaleString('fr-FR') }}
            <span class="text-xs font-semibold text-gray-500">Ar</span>
          </div>
        </div>

        <!-- Code -->
        <div>
          <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-0.5">
            Code
          </div>
          <div class="text-sm font-bold text-gray-700 font-mono">
            {{ ptba.code_ptba }}
          </div>
        </div>
      </div>

      <!-- Right Side: Circular Progress -->
      <div class="flex flex-col items-center justify-center flex-shrink-0">
        <a-progress
            :size="80"
            type="circle"
            :percent="ptba.depense_utilisee_percent"
            :stroke-color="getProgressColor(ptba.depense_utilisee_percent)"
            :format="percent => `${percent}%`"
        />
        <span class="text-xs text-gray-500 mt-2">Suivi</span>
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
</style>

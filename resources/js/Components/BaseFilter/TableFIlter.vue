<script setup>
import {ref, computed, watch} from 'vue'

const props = defineProps({
  title: {
    type: String,
    default: 'Liste'
  },
  searchPlaceholder: {
    type: String,
    default: 'Rechercher...'
  },
  modelValue: {
    type: String,
    default: ''
  },

  showSearch: {
    type: Boolean,
    default: true
  },
  showFilter: {
    type: Boolean,
    default: true
  },
  showImportButton: {
    type: Boolean,
    default: true
  },
  showAddButton: {
    type: Boolean,
    default: true
  },
  showMoreActions: {
    type: Boolean,
    default: false
  },

  filters: {
    type: Object,
    default: () => ({})
  },
  filterOptions: {
    type: Object,
    default: () => ({})
  }
})

const emit = defineEmits([
  'update:modelValue',
  'filter-change',
  'reset-click',
  'apply-click',
  'click-button' // pour bouton "Nouveau"
])

/// Search
const searchText = ref(props.modelValue)
watch(() => props.modelValue, val => searchText.value = val)
const updateSearch = (value) => {
  searchText.value = value
  emit('update:modelValue', value)
}

// Dropdown filtre
const filterDropdownOpen = ref(false)
const filterKeys = computed(() => Object.keys(props.filterOptions || {}))
const tempFilters = ref({})
const appliedFilters = ref({})

const initializeFilters = () => {
  const empty = Object.fromEntries(filterKeys.value.map(k => [k, undefined]))
  tempFilters.value = { ...empty, ...props.filters }
  appliedFilters.value = { ...empty, ...props.filters }
}

initializeFilters()
watch(() => props.filterOptions, () => initializeFilters())

const handleApplyFilters = () => {
  appliedFilters.value = { ...tempFilters.value }
  emit('filter-change', appliedFilters.value)
  emit('apply-click', appliedFilters.value)
  filterDropdownOpen.value = false
}

const handleClearFilters = () => {
  const empty = Object.fromEntries(filterKeys.value.map(k => [k, undefined]))
  tempFilters.value = { ...empty }
  appliedFilters.value = { ...empty }
  emit('filter-change', appliedFilters.value)
  emit('reset-click')
}

const handleFilterDropdownChange = (open) => {
  filterDropdownOpen.value = open
  if (open) tempFilters.value = { ...appliedFilters.value }
}

const filterOptionsComputed = computed(() => {
  return Object.keys(props.filterOptions).length ? props.filterOptions : {}
})
</script>

<template>
  <div class="bg-white border-b border-gray-200 px-6 py-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <h1 class="text-lg font-medium text-gray-900">{{ title }}</h1>

      <div class="flex flex-wrap items-center gap-3">
        <!-- Search -->
        <a-input
            v-if="showSearch"
            v-model:value="searchText"
            :placeholder="searchPlaceholder"
            class="w-80 sm:w-96"
            size="large"
        >
          <template #prefix>
            <font-awesome-icon icon="fa-solid fa-search" class="text-gray-400" />
          </template>
        </a-input>

        <!-- Filter Dropdown -->
        <a-dropdown
            v-if="showFilter"
            placement="bottomRight"
            :open="filterDropdownOpen"
            @openChange="handleFilterDropdownChange"
            trigger="click"
            arrow
        >
          <a-button size="large" class="!border-primary !text-primary hover:!bg-green-50 !rounded-md flex items-center gap-2">
            <font-awesome-icon icon="fa-solid fa-filter" />
            <span>Filter</span>
          </a-button>

          <template #overlay>
            <div class="bg-white rounded-xl shadow-lg min-w-96 p-4 border border-gray-100">
              <!-- Slot pour contenu du filtre -->
              <slot name="filter-content"></slot>

              <!-- Slot pour actions supplémentaires -->
              <slot name="extra-actions"></slot>

              <div class="flex gap-3 mt-4">
                <a-button
                    size="large"
                    class="flex-1 border-2 border-gray-300 text-gray-700 rounded-lg hover:border-gray-400 hover:bg-gray-50"
                    @click="handleClearFilters"
                >
                  <font-awesome-icon icon="fa-solid fa-redo" class="mr-2" />
                  Réinitialiser
                </a-button>
                <a-button
                    type="primary"
                    size="large"
                    class="flex-1 bg-gradient-to-r from-primary to-green-700 hover:!bg-green-700 rounded-lg"
                    @click="handleApplyFilters"
                >
                  <font-awesome-icon icon="fa-solid fa-check" class="mr-2" />
                  Appliquer
                </a-button>
              </div>
            </div>
          </template>
        </a-dropdown>

        <!-- Bouton Importer -->
        <a-button
            v-if="showImportButton"
            size="large"
            class="border-2 !border-orange !bg-[#FFECCC] !text-orange hover:!bg-orange hover:!text-white !rounded-md flex items-center gap-2 transition-all duration-300"
        >
          <font-awesome-icon icon="fa-solid fa-download" />
          <span>Importer</span>
        </a-button>

        <!-- Slot pour bouton(s) extra (Importer / Exporter / etc) -->
        <slot name="button-extra"></slot>

        <!-- Bouton Ajouter / Nouveau -->
        <a-button
            v-if="showAddButton"
            size="large"
            type="primary"
            class="bg-primary hover:bg-green-700 !rounded-md flex items-center gap-2"
            @click="$emit('click-button')"
        >
          <font-awesome-icon icon="fa-solid fa-plus" />
          <span>Nouveau</span>
        </a-button>
      </div>
    </div>
  </div>
</template>

<style scoped>
</style>
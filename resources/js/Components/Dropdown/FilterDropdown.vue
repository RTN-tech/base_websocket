<template>
  <div class="w-72">
    <!-- Content -->
    <div class="space-y-4">
      <slot :filters="localFilters" />
    </div>

    <!-- Footer -->
    <div class="flex justify-end gap-2 pt-3 mt-4 border-t">
      <a-button size="small" @click="cancel">
        Annuler
      </a-button>

      <a-button
          size="small"
          type="primary"
          class="bg-green-600 hover:bg-green-700"
          @click="apply"
      >
        Appliquer
      </a-button>
    </div>
  </div>
</template>

<script setup>
import { reactive, watch } from 'vue'

const props = defineProps({
  modelValue: { type: Object, required: true }
})

const emit = defineEmits(['update:modelValue', 'apply', 'close'])

const localFilters = reactive({ ...props.modelValue })

watch(
    () => props.modelValue,
    v => Object.assign(localFilters, v),
    { deep: true }
)

const cancel = () => {
  Object.keys(localFilters).forEach(k => delete localFilters[k])
  emit('update:modelValue', {})
  emit('close')
}

const apply = () => {
  emit('update:modelValue', { ...localFilters })
  emit('apply', { ...localFilters })
  emit('close')
}
</script>

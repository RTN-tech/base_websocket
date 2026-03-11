<script setup>
import { computed } from 'vue'

const props = defineProps({
  modelValue: {
    type: [String, Number, Array],
    default: null
  },
  width: {
    type: String,
    default: '120px'
  },
  disabled: Boolean,
  loading: Boolean,
})

const emit = defineEmits(['update:modelValue', 'change', 'focus'])

const value = computed({
  get: () => props.modelValue,
  set: (val) => emit('update:modelValue', val)
})
</script>

<template>
  <a-select
      v-model:value="value"
      :style="{ width }"
      :disabled="disabled"
      :loading="loading"
      @change="$emit('change', $event)"
      @focus="$emit('focus', $event)"
  >
    <!-- Slot pour les options -->
    <slot />

    <!-- Slot optionnel pour placeholder -->
    <template #placeholder>
      <slot name="placeholder" />
    </template>
  </a-select>
</template>

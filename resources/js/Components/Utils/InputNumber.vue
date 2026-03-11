<script setup>
import FormItem from "@/Components/FormItem.vue";
import { defineProps, defineEmits } from "vue";

const props = defineProps({
    label: String,
    value: Number,  // Changé de modelValue à value pour v-model:value
    error: String,
    required: {
        type: Boolean,
        default: false,
    },
    placeholder: String,
    size: {
        type: String,
        default: 'large',
    },
    min: Number,  // Nouvelle prop pour valeur minimale
    max: Number,  // Nouvelle prop pour valeur maximale
    step: {       // Nouvelle prop pour l'incrément
        type: Number,
        default: 1
    },
    inputClass: {
        type: String,
        default: 'hover:border-blue-500 focus:border-purple-600 focus:ring-purple-600',
    },
});

const emit = defineEmits(['update:value']);  // Changé pour update:value

const handleChange = (value) => {
    emit('update:value', value);
};
</script>

<template>
    <form-item
        :label="label"
        :help="error"
        :required="required"
    >
        <a-input-number
            :value="value"
            @change="handleChange"
            :size="size"
            :placeholder="placeholder"
            :min="min"
            :max="max"
            :step="step"
            :class="inputClass"
            style="width: 100%"
        />
    </form-item>
</template>

<style scoped>
/* Styles personnalisés si nécessaire */
.ant-input-number {
    width: 100% !important;
}
</style>

<script setup>
import FormItem from "@/Components/FormItem.vue";
import { defineProps, defineEmits } from "vue";

const props = defineProps({
    label: String,
    value: [String, Number],  // Utilisation de 'value' pour correspondre à v-model:value
    error: String,
    required: {
        type: Boolean,
        default: false,
    },
    options: {
        type: Array,
        default: () => [],
    },
    placeholder: String,
    size: {
        type: String,
        default: 'large',
    },
    selectClass: {
        type: String,
        default: 'hover:border-blue-500 focus:border-purple-600 focus:ring-purple-600',
    },
});

const emit = defineEmits(['update:value']);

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
        <a-select
        :value="value"
        @change="handleChange"
        :options="options"
        :placeholder="placeholder"
        :size="size"
        show-search
        allow-clear
        option-filter-prop="label"
        :class="selectClass"
        class="w-full"
        />
    </form-item>
</template>

<style scoped>
</style>

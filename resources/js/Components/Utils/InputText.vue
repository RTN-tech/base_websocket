<script setup>
import FormItem from "@/Components/FormItem.vue";
import { defineProps, defineEmits } from "vue";

const props = defineProps({
    label: String,
    value: [String, Number],  // Changé de modelValue à value pour correspondre à v-model:value
    error: String,
    required: {
        type: Boolean,
        default: false,
    },
    disabled: {
        type: Boolean,
        default: false,
    },
    placeholder: String,
    size: {
        type: String,
        default: 'middle',
    },
    type: {
        type: String,
        default: 'text',
    },
    inputClass: {
        type: String,
        default: 'hover:border-emerald-300 focus:border-emerald-500',
    },
});

const emit = defineEmits(['update:value']);  // Changé pour correspondre à v-model:value

const handleInput = (e) => {
    emit('update:value', e.target.value);
};
</script>

<template>
    <form-item
        :label="label"
        :help="error"
        :required="required"
        class="mb-2"
    >
        <a-input
            :disabled="disabled"
            :value="value"
            @input="handleInput"
            :size="size"
            :placeholder="placeholder"
            :type="type"
            allow-clear
            :class="inputClass"
        />
    </form-item>
</template>

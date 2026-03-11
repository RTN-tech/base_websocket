<script setup>
import FormItem from "@/Components/FormItem.vue";
import { defineProps, defineEmits } from "vue";

const props = defineProps({
    label: String,
    value: String,  // Changé de modelValue à value
    error: String,
    required: {
        type: Boolean,
        default: false,
    },
    rows: {
        type: Number,
        default: 4,
    },
    placeholder: {
        type: String,
        default: 'Entrez un texte...',
    },
    size: {
        type: String,
        default: 'large',
    },
    textareaClass: {
        type: String,
        default: 'hover:border-primary focus:border-primary focus:primary',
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
    >
        <a-textarea
            :value="value"
            @input="handleInput"
            :rows="rows"
            :size="size"
            :placeholder="placeholder"
            :class="textareaClass"
            class="w-full"
        />
    </form-item>
</template>

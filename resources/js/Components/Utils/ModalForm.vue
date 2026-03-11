<template>
    <a-modal
        :visible="visible"
        :title="title"
        @cancel="emits('close')"
        @ok="emits('submit')"
    >
        <slot />
        <template #footer>
            <a-button @click="emits('close')">Retour</a-button>
            <a-button type="primary" @click="emits('submit')">OK</a-button>
        </template>
    </a-modal>
</template>

<script setup>
import { defineProps, defineEmits } from 'vue';

const props = defineProps({
    visible: {
        type: Boolean,
        required: true,
    },
    title: {
        type: String,
        default: 'Modal Title',
    },
});
const open = defineModel('open')
const emits = defineEmits(['close', 'submit'])

const handleClose = () => {
    emits('update:visible', false);
};

const handleOk = () => {
    emits('update:visible', false);
};
</script>

<style scoped>
/* Add styles if necessary */
</style>

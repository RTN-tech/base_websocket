<script setup>

import {computed} from "vue";

const props = defineProps({
    loading: {
        type: Boolean,
        default: false
    },
    okText: {
        type: String,
        default: () => 'Enrégistrer'
    },
    show: {
        type: Boolean,
        default: () => true
    },
    show_champ_obligatoir: {
        type: Boolean,
        require: false,
        default: () => false
    },
    size: {
        type: String,
        default: 'md',
        validator: (v) => ['sm', 'md', 'lg', 'xl', 'full'].includes(v)
    },
    titre: {
        type: String,
        required: true,
    },
})
const open = defineModel('open')
const emits = defineEmits(['close', 'submit']);


// Mapping des tailles -> width
const modalWidth = computed(() => {
    switch (props.size) {
        case 'sm': return '400px'
        case 'md': return '600px'
        case 'lg': return '800px'
        case 'xl': return '1000px'
        case 'full': return '100%' // prend tout l’écran
        default: return '600px'
    }
})
</script>

<template>
    <a-modal
        v-model:open="open"
        @close="emits('close')"
        class="main-modal custom-modal customer_drawer"
        @cancel="emits('close')"
        @ok="emits('submit')"
        :ok-text="okText"
        centered
        cancel-text="Fermer"
        :confirm-loading="loading"
        :mask-closable="false"
        :closable="!loading"
        :cancel-button-props="{disabled: loading}"
        :width="modalWidth"
        :wrap-class-name="size === 'full_screen' ? 'full-modal' : ''"
    >
        <template #title>
            <div class="modal-header bg-primary text-white">
                <slot name="title">
                    {{ titre }}
                </slot>
            </div>
        </template>
        <a-alert type="warning" class="border-none mx-6 my-7" v-if="show_champ_obligatoir">
            <template #message>
                Les champs marqués par <b class="text-red-600">*</b> sont obligatoires.
            </template>
        </a-alert>

        <a-form layout="vertical" class="px-4">
            <slot />
        </a-form>
    </a-modal>
</template>


<style scoped>
.full-modal .ant-modal {
    @apply max-w-full top-0 pb-0 m-0 h-screen;
}

.full-modal .ant-modal-content {
    @apply flex flex-col h-screen;
}

.full-modal .ant-modal-body {
    @apply flex-1 overflow-auto px-6 py-4;
}

.modal-header {
  @apply !flex items-center !h-6 !px-4;

}

/* Bouton de fermeture blanc */
.ant-modal-close {
    color: white !important;
}
.ant-modal-close:hover {
    color: rgba(255, 255, 255, 0.8) !important;
}

/* Pied de modal fixe */
.ant-modal-footer {
    position: sticky;
    bottom: 0;
    background: white !important;
    z-index: 1;
    padding: 16px 24px;
    border-top: 1px solid #f0f0f0;
    margin: 0 -24px -16px -24px;
}
</style>


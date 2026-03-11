<template>
    <a-modal
        v-model:open="open"
        @close="emits('close')"
        class="custom-modal rounded-none"
        :wrap-class-name="wrapClassName"
        @cancel="emits('close')"
        @ok="emits('submit')"
        :ok-text="okText"
        :centered="true"
        cancel-text="Fermer"
        :confirm-loading="loading"
        :mask-closable="true"
        :closable="!loading"
        :cancel-button-props="{ disabled: loading }"
        :width="modalWidths[size]"
        :footer="showFooter ? undefined : null"
        :body-style="size === 'full_screen' ? { height: 'calc(100vh - 120px)', overflow: 'auto' } : {}"
    >
        <template #title>
            <div class="">
                <slot name="title">
                    {{ titre }}
                </slot>
            </div>
        </template>
        <a-alert
            type="warning"
            class="border-none !mb-3 py-3 !rounded-none"
            v-if="show_champ_obligatoir"
        >
            <template #message>
                Les champs marqués par <b class="text-red-600">*</b> sont
                obligatoires.
            </template>
        </a-alert>

        <a-form layout="vertical">
            <slot />
        </a-form>

        <template #footer>
            <slot name="footer" />
        </template>
    </a-modal>
</template>

<script setup>
import { computed, ref } from "vue";

const props = defineProps({
    loading: {
        type: Boolean,
        default: false,
    },
    okText: {
        type: String,
        default: () => "Enrégistrer",
    },
    show: {
        type: Boolean,
        default: () => true,
    },
    show_champ_obligatoir: {
        type: Boolean,
        require: false,
        default: () => false,
    },
    size: {
        type: String,
        default: "md",
        validator: (value) => ["sm", "md", "lg","xl", "2xl", "3xl", "full_screen"].includes(value),
    },
    titre: {
        type: String,
        required: true,
    },
    showFooter: {
        type: Boolean,
        default: true,
        required: false,
    },
});

const open = defineModel("open");
const emits = defineEmits(["close", "submit"]);
const modalWidths = {
    sm: "600px",
    md: "800px",
    lg: "1000px",
    xl: "1140px",
    "2xl": "1400px",
    "3xl": "1800px",
    full_screen: "100%",
};

// Always apply primary-modal; add full-modal when size is full_screen
const wrapClassName = computed(() =>
    props.size === 'full_screen' ? 'primary-modal full-modal' : 'primary-modal'
);
</script>



<style >
/* Styles globaux  pour le full-screen */
.full-modal .ant-modal {
    max-width: 100vw !important;
    max-height: 100vh !important;
    width: 100vw !important;
    height: 100vh !important;
    top: 0 !important;
    left: 0 !important;
    padding: 0 !important;
    margin: 0 !important;
}

</style>

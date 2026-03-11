<script setup>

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
    }
})
const open = defineModel('open')
const emits = defineEmits(['close', 'submit'])

</script>

<template>
    <a-drawer v-model:open="open" @close="emits('close')" class="customer_drawer">
        <h1 v-if="show" class="text-red-600 !text-uppercase mb-3">NB: Les champs avec <span class="text-black">*</span>
            sont obligatoires </h1>
        <template #extra>

        </template>
        <template #footer>
            <a-space class="float-right">
                <a-button class="uppercase border-secondary text-secondary hover:border-red-600 hover:text-red-600" @click="emits('close')">Fermer</a-button>
                <a-button class="uppercase bg-secondary hover:bg-red-600 border-secondary hover:border-red-600 text-white" @click="emits('submit')" :loading="loading">
                    &nbsp;&nbsp; {{ okText }}
                </a-button>
            </a-space>
        </template>

        <a-form layout="vertical">
            <slot/>
        </a-form>

    </a-drawer>
</template>

<style>
.customer_drawer .ant-drawer-header {
    @apply bg-secondary;
    border-bottom: 2px solid #ff0000;
}

.customer_drawer .ant-drawer-title {
    @apply !text-white
}

.customer_drawer .ant-drawer-close {
    @apply !text-white hover:!text-red-600
}

.customer_drawer .ant-menu-item {
    @apply relative px-3 py-7 m-0 mb-2 w-full rounded-none flex items-center leading-6 text-sm hover:bg-primary hover:rounded-none hover:shadow transition-all duration-300;
}

.customer_drawer .ant-menu-dark .ant-menu-item-selected {
    @apply !bg-red-600
}
</style>

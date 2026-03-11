<template>
    <a-button
        :type="type"
        :size="size"
        :disabled="disabled"
        :loading="loading"
        :html-type="htmlType"
        class="w-full !bg-gradient-to-r !from-primary !to-green-500 !text-white !font-semibold !rounded-lg !border-0 !shadow-md hover:!shadow-xl transition-all duration-300 !transform hover:!scale-105 hover:-translate-y-1"
    >
        <slot />
    </a-button>
</template>

<script setup>
defineProps({
    type: {
        type: String,
        default: 'primary'
    },
    size: {
        type: String,
        default: 'large'
    },
    disabled: {
        type: Boolean,
        default: false
    },
    loading: {
        type: Boolean,
        default: false
    },
    htmlType: {
        type: String,
        default: 'button'
    }
});
</script>

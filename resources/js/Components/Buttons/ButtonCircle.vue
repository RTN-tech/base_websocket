<template>
    <a-tooltip :title="title">
        <Link
            :href="href"
            :external="external"
            v-bind="$attrs"
        >
            <a-button
                size="large"
                shape="circle"
                class="w-10 h-10 !border-none !bg-white !bg-opacity-30 hover:!bg-secondary !text-white !duration-300 !transition-all !transform hover:!scale-110"
            >
                <font-awesome-icon :icon="icon" class="w-5 h-5"/>
            </a-button>
        </Link>
    </a-tooltip>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    icon: {
        type: [String, Array],
        required: true
    },
    href: {
        type: String,
        default: '#'
    },
    title: {
        type: String,
        default: ''
    },
    external: {
        type: Boolean,
        default: false
    }
});
</script>

<script setup>
const props = defineProps({
    text: String,
    width: {
        type: String,
        default: () => "400px"
    }
});
</script>

<template>
    <a-popover>
        <template #content>
            <div class="whitespace-pre-wrap" :style="`width: ${width}`">
                {{text}}
            </div>
        </template>

        <span :class="`cursor-pointer line-clamp-1`">
            {{ text }}
        </span>
    </a-popover>
</template>

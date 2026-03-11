<script setup>

const props = defineProps({
    text: String,
    icon: String,
    disabled: {
        type: Boolean,
        default: false
    }
})

</script>

<template>
    <a-button class="text-gray-600 bg-white border-0 !shadow !py-3 hover:bg-gray-200" :disabled="disabled">
        <div class="flex gap-2 items-center">
            <font-awesome-icon :icon="icon"/>
            <span v-if="text" class="uppercase line-clamp-1" style="line-height: normal;">{{text}}</span>
        </div>
    </a-button>
</template>

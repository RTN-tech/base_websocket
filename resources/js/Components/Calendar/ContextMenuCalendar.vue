<template>
    <Transition name="scale-in">
        <div
            v-if="visible"
            ref="menuRef"
            class="fixed z-[9999] min-w-[200px] bg-white rounded-xl shadow-2xl border border-gray-200 py-2 overflow-hidden"
            :style="{ top: `${y}px`, left: `${x}px` }"
        >
            <div class="px-4 py-2 text-[11px] font-bold text-gray-400 uppercase tracking-widest flex items-center">
                <CalendarOutlined class="mr-2" />
                Actions Agenda
            </div>

            <div class="h-[1px] bg-gray-100 my-1"></div>

            <button @click="handleAction('edit')" class="menu-item group">
                <div class="flex items-center">
                    <EditOutlined class="mr-3 text-lg text-blue-500 group-hover:scale-110 transition-transform" />
                    <span class="font-medium">Modifier l'élément</span>
                </div>
            </button>

            <button @click="handleAction('delete')" class="menu-item group text-red-600 hover:bg-red-50">
                <div class="flex items-center">
                    <DeleteOutlined class="mr-3 text-lg group-hover:scale-110 transition-transform" />
                    <span class="font-medium text-red-600">Supprimer l'élément</span>
                </div>
            </button>
        </div>
    </Transition>
</template>

<script setup>
import {ref, onMounted, onUnmounted} from 'vue';
import {EditOutlined, DeleteOutlined, CalendarOutlined} from '@ant-design/icons-vue';

const props = defineProps({
    x: {type: Number, default: 0},
    y: {type: Number, default: 0},
    visible: {type: Boolean, default: false},
    eventData: {type: Object, default: null}
});

const emit = defineEmits(['close', 'action']);
const menuRef = ref(null);

const handleAction = (type) => {
    emit('action', {type, event: props.eventData});
    emit('close');
};

// Fermeture au clic extérieur
const handleClickOutside = (e) => {
    if (props.visible && menuRef.value && !menuRef.value.contains(e.target)) {
        emit('close');
    }
};

onMounted(() => document.addEventListener('pointerdown', handleClickOutside));
onUnmounted(() => document.removeEventListener('pointerdown', handleClickOutside));
</script>

<style scoped>
.menu-item {
    @apply w-full flex items-center justify-between px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 transition-all duration-200 text-left;
}

.scale-in-enter-active, .scale-in-leave-active {
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.scale-in-enter-from, .scale-in-leave-to {
    opacity: 0;
    transform: scale(0.95) translateY(-10px);
}
</style>
<template>
    <a-input
        :value="q"
        @input="updateValue"
        @keyup.enter="emitEnter"
        placeholder="Rechercher"
        size="large"
        allow-clear
        class="ms-auto py-2 px-5 rounded-lg text-gray-500"
    >
        <template #prefix>
            <font-awesome-icon
                class="text-gray-500 text-sm me-2 border-0"
                :icon="['fas', 'search']"
            />
        </template>
    </a-input>
</template>

<script setup>
import { ref, watch } from "vue";

const emit = defineEmits(['update:value', 'keyEnter']);

const props = defineProps({
    value: {
        type: String,
        default: ''
    }
});

// valeur interne
const q = ref(props.value);

// sync avec parent si props change
watch(() => props.value, (v) => {
    q.value = v;
});

// mettre à jour le parent quand on tape
const updateValue = (event) => {
    emit('update:value', event.target.value);
};

// envoyer l’événement Enter
const emitEnter = () => {
    emit('keyEnter');
};
</script>

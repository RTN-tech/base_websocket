<script setup>
import FormItem from "@/Components/FormItem.vue";
import { defineProps, defineEmits, watch, ref } from "vue";

// Props
const props = defineProps({
    label: String,
    value: [String, Number],
    error: String,
    required: { type: Boolean, default: false },
    disabled: { type: Boolean, default: false },
    placeholder: String,
    size: { type: String, default: 'middle' },
    inputClass: { type: String, default: 'hover:border-emerald-300 focus:border-emerald-500' },
});

const emit = defineEmits(['update:value']);

// Local input display
const formattedValue = ref('');

// Fonction pour formater le montant
function formatNumber(value) {
    if (value == null || value === '') return '';
    const number = parseFloat(value.toString().replace(/\s/g, '').replace(/[^\d]/g, ''));
    if (isNaN(number)) return '';
    return number.toLocaleString('fr-FR'); // espace tous les 3 chiffres
}

// Fonction pour extraire le vrai nombre sans format
function parseNumber(value) {
    return value.toString().replace(/\s/g, '');
}

// À chaque changement de prop externe
watch(() => props.value, (newVal) => {
    formattedValue.value = formatNumber(newVal);
}, { immediate: true });

// Gérer l'entrée utilisateur
function handleInput(e) {
    const raw = parseNumber(e.target.value);
    emit('update:value', raw);
    formattedValue.value = formatNumber(raw);
}
</script>

<template>
    <form-item
        :label="label"
        :help="error"
        :required="required"
        class="mb-2"
    >
        <a-input
            :value="formattedValue"
            @input="handleInput"
            :disabled="disabled"
            :size="size"
            :placeholder="placeholder"
            allow-clear
            :class="inputClass"
            suffix="Ar"
        />
    </form-item>
</template>

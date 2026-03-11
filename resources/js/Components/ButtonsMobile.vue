<template>
    <div ref="wrapper" class="relative block md:hidden">
        <div class="w-full flex items-center justify-between gap-2">
            <a-tooltip title="Rechercher" v-if="rechercheInputMobile">
                <a-button
                    class="w-full flex items-center justify-center !text-sm !bg-blue-600 !text-white border !border-blue-600 hover:!bg-blue-700 transition duration-200"
                    @click="toggleSearchInput"
                >
                    <font-awesome-icon icon="fa-solid fa-search" class="!me-0"/>
                </a-button>
            </a-tooltip>

            <a-tooltip title="Rechercher" v-if="rechercheInputMobileButtom">
                <a-button
                    class="w-full flex items-center justify-center !text-sm !bg-blue-600 !text-white border !border-blue-600 hover:!bg-blue-700 transition duration-200"
                    @click="toggleSearchInputButtom"
                >
                    <font-awesome-icon icon="fa-solid fa-search" class="!me-0"/>
                </a-button>
            </a-tooltip>

            <a-tooltip title="Selectionner date" v-if="selectDateInputMobile">
                <a-button
                    class="w-full flex items-center justify-center !text-sm !bg-[#DB1A24] !text-white border !border-red-600 hover:!bg-red-700 transition duration-200"
                    @click="toggleDatePicker"
                >
                    <font-awesome-icon icon="fa-solid fa-calendar" class="!me-0"/>
                </a-button>
            </a-tooltip>

            <a-tooltip title="Selectionner suift" v-if="selectInputButtonSufMobile">
                <a-button
                    class="w-full flex items-center justify-center !text-sm !bg-[#DB1A24] !text-white border !border-red-600 hover:!bg-red-700 transition duration-200"
                    @click="toggleSearchInput"
                >
                    <font-awesome-icon icon="fa-solid fa-sun" class="!me-0"/>
                </a-button>
            </a-tooltip>

            <a-tooltip title="Selectionner box" v-if="selectInputButtonBoxMobile">
                <a-button
                    class="w-full flex items-center justify-center !text-sm !bg-blue-600 !text-white border !border-blue-600 hover:!bg-blue-700 transition duration-200"
                    @click="toggleDatePicker"
                >
                    <font-awesome-icon icon="fa-solid fa-industry" class="!me-0"/>
                </a-button>
            </a-tooltip>

            <a-tooltip title="Selectionner date" v-if="selectDateSimpleInputMobile">
                <a-button
                    class="w-full flex items-center justify-center !text-sm !bg-[#DB1A24] !text-white border !border-red-600 hover:!bg-red-700 transition duration-200"
                    @click="toggleDatePicker"
                >
                    <font-awesome-icon icon="fa-solid fa-calendar" class="!me-0"/>
                </a-button>
            </a-tooltip>

            <a-tooltip title="Actualiser" v-if="actualiserButtonMobile">
                <a-button @click="emit('onActualiser')"
                          class="w-full flex items-center justify-center  !text-sm !bg-green-600 !text-white border border-green-600 hover:bg-green-700 transition duration-200">
                    <font-awesome-icon icon="fa-solid fa-refresh" class="!me-0"/>
                </a-button>
            </a-tooltip>

            <a-tooltip title="Filter" v-if="FilterButtonMobile">
                <a-button type="primary" @click="emit('onFilter')"
                          class="w-full flex items-center justify-center !text-sm">
                    <font-awesome-icon icon="fa-solid fa-filter" class="!me-0"/>
                </a-button>
            </a-tooltip>

            <a-tooltip title="Nouveau" v-if="NouveauButtonMobile">
                <a-button type="primary" @click="emit('onNouveau')"
                          class="w-full flex items-center justify-center !text-sm">
                    <font-awesome-icon icon="fa-solid fa-plus" class="!me-0"/>
                </a-button>
            </a-tooltip>

            <a-tooltip title="Imprimer" v-if="ImprimerButtonMobile">
                <a-button type="primary" @click="emit('onPrint')"
                          class="w-full flex items-center justify-center !text-sm">
                    <font-awesome-icon icon="fa-solid fa-print" class="!me-0"/>
                </a-button>
            </a-tooltip>
        </div>

        <!-- Show search input if searchActive is true -->
        <transition name="slide-fade" appear v-if="rechercheInputMobileButtom">
            <div v-if="searchButtomActive" class="mt-4">
                <a-input-search ref="inputRef" class="max-w-md" placeholder="Rechercher..." size="large" v-model:value="searchInputModelButtom"
                                @search="emit('onActualiser')"  allow-clear/>
            </div>
        </transition>

        <!-- Show search input if searchActive is true -->
        <transition name="slide-fade" appear v-if="rechercheInputMobile">
            <div v-if="searchActive" class="mt-4">
                <RechercheInput v-model:value="searchInputModel" @keyup="reload()" class="mb-2"/>
            </div>
        </transition>

        <!-- Show date picker if dateActive is true -->
        <transition name="slide-fade" appear v-if="selectDateInputMobile">
            <div v-if="dateActive" class="mt-4">
                <a-range-picker
                    v-model:value="dateInputModel"
                    :placeholder="['Début jour', 'Fin jour']"
                    class="w-full"
                    value-format="YYYY-MM-DD"
                    format="DD-MM-YYYY"
                />
            </div>
        </transition>
        <!-- Show Simple date picker if dateActive is true -->
        <transition name="slide-fade" appear v-if="selectDateSimpleInputMobile">
            <div v-if="dateActive" class="mt-4">
                <a-date-picker class="w-full" placeholder="Date de depart" value-format="YYYY-MM-DD" format="DD/MM/YYYY" placement="bottomLeft" v-model:value="SimpledateInputModel" size="large" @search="reload"/>
            </div>
        </transition>

        <!-- Show Simple date picker if dateActive is true -->
        <transition name="slide-fade" appear v-if="selectInputButtonSufMobile">
            <div v-if="searchActive" class="mt-4">
                <a-select allowClear class="w-full" :options="SelectOption" v-model:value="selectInputSufModel" option-filter-prop="label" show-search size="large" placeholder="Shift"/>
            </div>
        </transition>
        <!-- Show Simple date picker if dateActive is true -->
        <transition name="slide-fade" appear v-if="selectInputButtonBoxMobile">
            <div v-if="dateActive" class="mt-4">
                <a-select allowClear  class="w-full" :options="SelectBoxOption" v-model:value="selectInputBoxModel" option-filter-prop="label" show-search size="large" placeholder="Numero de box"/>

            </div>
        </transition>
    </div>
</template>
<script setup>
import RechercheInput from "@/Components/Buttons/RechercheInput.vue";
import {onBeforeUnmount, onMounted, ref} from "vue";

const searchActive = ref(false);
const searchButtomActive = ref(false);
const dateActive = ref(false);



const props = defineProps({
    selectDateInputMobile: {
        type: Boolean,
        default: false
    },
    selectDateSimpleInputMobile: {
        type: Boolean,
        default: false
    },

    selectInputButtonSufMobile: {
        type: Boolean,
        default: false
    },

    selectInputButtonBoxMobile: {
        type: Boolean,
        default: false
    },
    actualiserButtonMobile: {
        type: Boolean,
        default: false
    },
    filterButtonMobile: {
        type: Boolean,
        default: false
    },
    rechercheInputMobile: {
        type: Boolean,
        default: false
    },
    rechercheInputMobileButtom: {
        type: Boolean,
        default: false
    },
    NouveauButtonMobile: {
        type: Boolean,
        default: false
    },
    ImprimerButtonMobile: {
        type: Boolean,
        default: false
    },
    FilterButtonMobile: {
        type: Boolean,
        default: false
    },

    SelectOption : {
        type: Array,
        default: []
    },

    SelectBoxOption : {
        type: Array,
        default: []
    }
})

const inputRef = ref(null);

const dateInputModel = defineModel('dateInputModel')
const SimpledateInputModel = defineModel('SimpledateInputModel')
const selectInputSufModel = defineModel('selectInputSufModel')
const selectInputBoxModel = defineModel('selectInputBoxModel')
const searchInputModel = defineModel('searchInputModel')
const searchInputModelButtom = defineModel('searchInputModelButtom')

const emit = defineEmits(['onActualiser', 'onPrint', 'onFilter','onNouveau'])

// Toggle search input visibility

const toggleSearchInputButtom = () => {
    searchButtomActive.value = !searchButtomActive.value;
    dateActive.value = false;
    // if (inputRef) {
    //     inputRef.value.focus();
    // }
};
const toggleSearchInput = () => {
    searchActive.value = !searchActive.value;
    dateActive.value = false; // Hide date picker if search is active
    searchButtomActive.value = false;
};

// Toggle date picker visibility
const toggleDatePicker = () => {
    dateActive.value = !dateActive.value;
    searchActive.value = false; // Hide search input if date picker is active
    searchButtomActive.value = false;
};
const handleClickOutside = (event) => {
    const wrapper = document.querySelector('.relative');
    if (wrapper && !wrapper.contains(event.target)) {
        searchActive.value = false;
        dateActive.value = false;
        searchButtomActive.value = false;
    }
};

// Listen for outside click
onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

// Cleanup on unmount
onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>

<style>

</style>

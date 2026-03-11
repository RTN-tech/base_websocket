<script setup>
    import printJS from "print-js";
    import {ref} from "vue";
    import {router} from "@inertiajs/vue3";

    const props = defineProps({
        params: {
            type: Object,
            default: null
        },
    })

    const open = defineModel("openFiltreListesTables");
    const closeModal = () => {
        open.value = false;
    };

    const openPDFListes = () => {

        printJS({
            printable: route('employee.print_listes', {
                fonction: fonction.value,
                affectation:affectation.value,
                heure_travail:heure_travail.value,
                station:station.value,
            }),
            type: 'pdf',
            showModal: true,
            modalMessage: 'Un moment s\'il vous plait...'
        });

        console.log("fonction",fonction)
        console.log("affectation",affectation)
        console.log("station",station)
        console.log("heure_travail",heure_travail)

        // router.get(route('employee.print_listes', {
        //     fonction: fonction.value,
        //     affectation:affectation.value,
        //     heure_travail:heure_travail.value,
        //     station:station.value,
        //
        // }),{
        //     preserveScroll: true,
        //         onSuccess: page => {
        //     }
        // })

    };
    const heure_travail = ref([]);
    const fonction = ref([]);
    const affectation = ref([]);
    const station = ref([]);
</script>

<template>
    <a-modal ok-text="Imprimer la liste" v-model:open="open" width="450px" title="Choisissez les fonctions et les tables à affichées" @ok="openPDFListes()">

        <div class="grid grid-cols-1 mt-4 ">

            <form-item class="!mt-2" has-feedback>
                <a-select class="w-full" v-model:value="heure_travail"  :options="props.params.heure_travails"
                          mode="multiple" :field-names="{ label: 'designation', value: 'id' }" placeholder="Heure de travail" allow-clear/>
            </form-item>

            <form-item class="!mt-2" has-feedback>
                <a-select class="w-full " v-model:value="fonction"
                          mode="multiple" :options="props.params.fonctions" :field-names="{ label: 'nom_fonction', value: 'id' }"
                          placeholder="Fonction" allow-clear />
            </form-item>

            <form-item class="!mt-2" has-feedback>
                <a-select class="w-full" v-model:value="affectation"
                          mode="multiple" :options="props.params.affectations" :field-names="{ label: 'nom_affectation', value: 'id' }"
                          placeholder="Affectation" allow-clear />
            </form-item>

            <form-item class="!mt-2" has-feedback>
                <a-select class="w-full" v-model:value="station"
                          mode="multiple" :options="props.params.stations" :field-names="{ label: 'nom_station', value: 'id' }"
                          placeholder="Station" allow-clear />
            </form-item>

        </div>
    </a-modal>
</template>

<style scoped>

</style>

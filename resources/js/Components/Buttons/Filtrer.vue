<script setup>
import {computed, onMounted, ref} from 'vue';
import { router } from '@inertiajs/vue3'
import {getPageParams} from "@/Utils/functions.js";

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    params: {
        type: Object,
        default: null
    },
    campagnes: {
        type: String,
    },
    campagnes_current: {
        type: Array,
        default: []
    },
    fonction: {
        type: Number,
    },
    jour_travail: {
        type: Number,
    },
    affectation: {
        type: Number,

    },
    station: {
        type: Number,

    },
    heure_travail: {
        type: Number,

    },
    blouse: {
        type: String,
    },
    sexe: {
        type: String,
    },
    statut_employe: {
        type: String,
    },
    notation: {
        type: String,
    },
})

// const open = ref(false);
const open = defineModel("open");
const closeModal = () => {
    open.value = false;
};

const campagnes = ref(props.campagnes);
const reloadcampagnes = () => {
    router.reload({ data: { campagnes: campagnes.value, search_etat: 1 } });
    selectedCampagne.value = value;
};

const jour_travail = ref(props.jour_travail);
const reloadjour_travail = () => {
    router.reload({ data: { jour_travail: jour_travail.value, search_etat: 1 } });
    selectedJour_travail.value = value;
};

const fonction = ref(props.fonction);
const reloadfonction = () => {
    router.reload({ data: { fonction: fonction.value, search_etat: 1 } });
    selectedFonction.value = value;
};

const affectation = ref(props.affectation);
const reloadaffectation = () => {
    router.reload({ data: { affectation: affectation.value, search_etat: 1 } });

};
const station = ref(props.station);
const reloadstation = () => {
    router.reload({ data: { station: station.value, search_etat: 1 } });

};
const heure_travail = ref(props.heure_travail);
const reloadheuretravail = () => {
    router.reload({ data: { heure_travail: heure_travail.value, search_etat: 1 } });

};
const blouse = ref(props.blouse);
const reloadblouse = () => {
    router.reload({ data: { blouse: blouse.value, search_etat: 1 } });

};
const sexe = ref(props.sexe);
const reloadsexe = () => {
    router.reload({ data: { sexe: sexe.value, search_etat: 1 } });

};
// const statut_employe = ref(props.statut_employe);
const statut_employe = ref('ACTIF');

const reloadstatut_employe = () => {
    console.log("statut_employe",statut_employe.value)
    router.reload({ data: { statut_employe: statut_employe.value, search_etat: 1 } });

};
const notation = ref(props.notation);
const reloadnotation = () => {
    router.reload({ data: { notation: notation.value, search_etat: 1 } });

};

onMounted(() => {
    if ((props.params.campagnes) && (props.params.campagnes.length > 0)) {
        // const date = new Date();
        // let day = date.getDate();
        // let month = date.getMonth() + 1;
        // let year = date.getFullYear();
        //
        // props.params.campagnes.forEach(element => {
        //     if(element.annee_campagne = year) campagnes.value = element.id;
        // });

        campagnes.value = props.params.campagnes[0].id;

    }
    if ((props.show) && (props.params.jour_travails) && (props.params.jour_travails.length > 0)) {
        jour_travail.value = props.params.jour_travails[0].jour_key;
    }

    // reloadcampagnes();
});

const filter = computed(() => getPageParams())

</script>


<template>
    <a-modal v-model:open="open" width="350px" title="Recherche avancée" @ok="closeModal()">

        <div class="grid grid-cols-1 mt-4 ">
            <!-- <form-item class="!mt-2" has-feedback>
                <a-select class="w-full" v-model:value="campagnes" @change="reloadcampagnes()"
                    :options="props.params.campagnes" :field-names="{ label: 'annee_campagne', value: 'id' }"
                    placeholder="Campagnes" />
            </form-item> -->

            <form-item class="!mt-2" has-feedback>
                <a-select class="w-full" v-model:value="heure_travail" @change="reloadheuretravail()" :options="props.params.heure_travails"
                          :field-names="{ label: 'designation', value: 'id' }" placeholder="Heure de travail (Jour / Nuit)" allow-clear/>
            </form-item>

            <form-item class="!mt-2" has-feedback v-if="props.show">
                <a-select class="w-full " v-model:value="jour_travail" @change="reloadjour_travail()"
                    :options="props.params.jour_travails" :field-names="{ label: 'nom_jour', value: 'jour_key' }"
                    placeholder="Jour" allow-clear />
            </form-item>

            <form-item class="!mt-2" has-feedback>
                <a-select class="w-full " v-model:value="fonction" @change="reloadfonction()"
                    :options="props.params.fonctions" :field-names="{ label: 'nom_fonction', value: 'id' }"
                    placeholder="Fonction" allow-clear />
            </form-item>

            <form-item class="!mt-2" has-feedback>
                <a-select class="w-full" v-model:value="affectation" @change="reloadaffectation()"
                    :options="props.params.affectations" :field-names="{ label: 'nom_affectation', value: 'id' }"
                    placeholder="Affectation" allow-clear />
            </form-item>

            <form-item class="!mt-2" has-feedback>
                <a-select class="w-full" v-model:value="station" @change="reloadstation()"
                    :options="props.params.stations" :field-names="{ label: 'nom_station', value: 'id' }"
                    placeholder="Station" allow-clear />
            </form-item>



<!--            <form-item class="!mt-2" has-feedback>-->
<!--                <a-select class="w-full" v-model:value="heure_travail" @change="reloadheuretravail()"-->
<!--                    :options="[{ label: 'JOUR', value: 'id' }, { label: 'NUIT', value: 'NUIT' }]"-->
<!--                    placeholder="Heure de travail" allow-clear />-->
<!--            </form-item>-->
            <form-item class="!mt-2" has-feedback>
                <a-select class="w-full" v-model:value="blouse" @change="reloadblouse()"
                    :options="[{ label: 'OUI', value: 'OUI' }, { label: 'NON', value: 'NON' }]"
                    placeholder="Avec blouse" allow-clear />
            </form-item>
            <form-item class="!mt-2" has-feedback>
                <a-select class="w-full" v-model:value="sexe" @change="reloadsexe()"
                    :options="[{ label: 'Féminin', value: 'Féminin' }, { label: 'Masculin', value: 'Masculin' }]"
                    placeholder="Sexe" allow-clear />
            </form-item>
            <form-item class="!mt-2"  has-feedback>
                <a-select class="w-full" @change="reloadstatut_employe()" v-model:value="statut_employe"
                          :options="[{ label: 'ACTIF', value: 'ACTIF' }, { label: 'NON ACTIF', value: 'NON ACTIF' }]"
                    placeholder="Status employé" allow-clear />
            </form-item>
            <form-item class="!mt-2"  has-feedback>
                <a-select class="w-full" @change="reloadnotation()" v-model:value="notation"
                          :options="[{ label: 'A', value: 'A' }, { label: 'B', value: 'B' }, { label: 'C', value: 'C' }]"
                    placeholder="Note de l'employé" allow-clear />
            </form-item>
        </div>
    </a-modal>
</template>
<style></style>

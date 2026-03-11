<script setup>
import SousMenuLayout from "@/Layouts/SousMenuLayout.vue";
import { ref, watch } from "vue";
import { router } from "@inertiajs/vue3";
import RechercheInput from "@/Components/Buttons/RechercheInput.vue"
import NouveauButton from "@/Components/Buttons/NouveauButton.vue"
import ActualiserButton from "@/Components/Buttons/ActualiserButton.vue"
import ListUser from "./Partials/ListUser.vue";
import UsersForm from "./Partials/UsersForm.vue";


const props = defineProps({
    users: {
        type: Array,
        default: []
    },
    roles: {
        type: Array,
        default: []
    },
    q: {
        type: String,
        default: ''
    }
})
const openForm = ref(false)
const selectedUser = ref()
const q = ref(props.q)

watch(openForm, newValue => {
    if (!newValue) selectedUser.value = null
})

const reload = () => {
    router.get(route('user.gestion.user.index'), { q: q.value }, { preserveState: true, preserveScroll: true })
}

const handleUpdate = (record) => {
    selectedUser.value = record
    openForm.value = true
}

</script>

<template>
    <SousMenuLayout title="Utilisateurs & Sécurité" selected-menu="gestion-users">
        <div class="flex flex-col gap-4">
            <div class="flex gap-3 items-center p-4">
                <RechercheInput v-model:value="q" @keyEnter="reload" />
                <ActualiserButton @click="q = ''; reload()"/>
                <div class="ms-auto">
                    <NouveauButton @click="openForm = true" />
                </div>
            </div>

            <ListUser @onUpdate="handleUpdate" :users="users" />
        </div>
    </SousMenuLayout>

    <UsersForm :roles="roles" :user="selectedUser" v-model:open="openForm" />
</template>

<style scoped></style>

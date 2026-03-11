<script setup>
import { defineEmits } from 'vue';
import { router } from '@inertiajs/vue3'
import { Modal, message } from "ant-design-vue";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

const emit = defineEmits(['onUpdate'])
const props = defineProps({
    users: {
        type: Array,
        default: () => []
    }
})

const openFormModal = (record) => {
    emit('onUpdate', record)
}

const handleDelete = (record) => {
    Modal.confirm({
        title: `Êtes-vous sûr de vouloir supprimer l'utilisateur ${record.name || record.nom} ?`,
        okText: 'CONTINUER',
        cancelText: 'ANNULER',
        okType: 'primary',
        okButtonProps: {class: '!bg-red-500'},
        class: 'main-modal-wrap',
        icon: null,
        onOk() {
            return new Promise((resolve, reject) => {
                router.delete(route('user.gestion.user.destroy', {user: record.id}), {
                    preserveScroll: true,
                    onSuccess: page => {
                        resolve()
                        message.success("Utilisateur supprimé");
                    },
                    onError: err => {
                        reject()
                    }
                })
            });
        }
    });
}

</script>

<template>
    <div class="p-6 bg-white shadow rounded-lg overflow-x-auto">
        <table class="min-w-full border-collapse border border-gray-200">
            <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-2 text-center text-sm font-semibold text-gray-700 border w-20">Photo</th>
                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 border">Nom complet</th>
                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 border">Pseudo</th>
                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 border">Email</th>
                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 border">Rôles</th>
                <th class="px-4 py-2 text-center text-sm font-semibold text-gray-700 border w-24">Actions</th>
            </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
            <tr
                v-for="row in users"
                :key="row.id"
                class="bg-white hover:bg-blue-50 transition-colors duration-150 group"
            >
                <td class="px-4 py-2 border text-center">
                    <div class="flex items-center justify-center">
                        <a-avatar :size="40" :src="row?.image_url" icon="user" />
                    </div>
                </td>

                <td class="px-4 py-2 border text-sm text-gray-900 font-bold">
                    {{ row.nom }}
                </td>

                <td class="px-4 py-2 border text-sm text-gray-600">
                    {{ row.pseudo }}
                </td>

                <td class="px-4 py-2 border text-sm text-gray-600">
                    {{ row.email }}
                </td>

                <td class="px-4 py-2 border text-sm text-gray-600">
                    <div class="flex flex-wrap gap-1">
                        <a-tag color="blue" v-for="role in row.roles" :key="role.id" class="rounded-full">
                            {{ role.name }}
                        </a-tag>
                        <span v-if="!row.roles?.length" class="text-gray-400 italic text-xs">Aucun rôle</span>
                    </div>
                </td>

                <td class="px-4 py-2 border text-center">
                    <a-dropdown placement="bottomRight" :trigger="['click']">
                        <button class="text-gray-400 hover:text-gray-600 transition-transform hover:scale-110">
                            <font-awesome-icon icon="fa-solid fa-ellipsis-vertical" />
                        </button>
                        <template #overlay>
                            <a-menu>
                                <a-menu-item @click="openFormModal(row)">
                                    <font-awesome-icon icon="edit" class="mr-2" /> Modifier
                                </a-menu-item>
                                <a-menu-item @click="handleDelete(row)" class="!text-red-500">
                                    <font-awesome-icon icon="trash" class="mr-2" /> Supprimer
                                </a-menu-item>
                            </a-menu>
                        </template>
                    </a-dropdown>
                </td>
            </tr>

            <tr v-if="!users || users.length === 0">
                <td colspan="6" class="text-center py-10 text-gray-500 italic">
                    Aucun utilisateur trouvé
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</template>

<style scoped></style>

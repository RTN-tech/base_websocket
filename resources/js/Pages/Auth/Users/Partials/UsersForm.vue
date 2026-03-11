<script setup>
import {defineModel, defineProps, ref, watch} from 'vue';
import FormItem from "@/Components/FormItem.vue";
import {useForm, usePage} from '@inertiajs/vue3';
import {message} from "ant-design-vue";
import FormModal from "@/Components/FormModal.vue";

const open = defineModel('open');
const props = defineProps({
    user: {
        type: Object,
        default: null
    },
    roles: {
        type: Array,
        default: []
    }
})

const photoPreview = ref(null)
const fileList = ref([])

let form = useForm({})
watch(open, (value) => {
    if (value) {
        form = useForm({
            _method: props.user?.id ? 'put' : 'post',
            nom: props.user?.nom ?? '',
            pseudo: props.user?.pseudo ?? '',
            email: props.user?.email ?? '',
            role: props.user?.roles?.[0]?.name ?? '',
            password: '',
            password_confirmation: '',
            photo: null,
        })
        // Afficher l'aperçu de la photo existante
        if (props.user?.image_url) {
            photoPreview.value = props.user.image_url
            fileList.value = [{
                uid: '-1',
                name: 'photo-profil',
                status: 'done',
                url: props.user.image_url,
            }]
        } else {
            photoPreview.value = null
            fileList.value = []
        }
    } else {
        photoPreview.value = null
        fileList.value = []
    }
})

const beforeUpload = (file) => {
    form.photo = file
    const reader = new FileReader()
    reader.onload = (event) => {
        photoPreview.value = event.target.result
        fileList.value = [{
            uid: file.uid,
            name: file.name,
            status: 'done',
            url: event.target.result,
        }]
    }
    reader.readAsDataURL(file)
    return false // Empêcher l'upload automatique
}

const handleRemove = () => {
    form.photo = null
    photoPreview.value = props.user?.image_url ?? null
    fileList.value = props.user?.image_url ? [{
        uid: '-1',
        name: 'photo-profil',
        status: 'done',
        url: props.user.image_url,
    }] : []
}

const submit = e => {
    form.clearErrors()
    if (props.user?.id)
        form.post(route('user.gestion.user.update', {user: props.user.id}), {
            preserveScroll: true,
            onSuccess: page => {
                open.value = false;
                message.success("Utilisateur mis à jour");
            },
            onFinish: () => form.reset('password', 'password_confirmation'),
        })
    else
        form.post(route('user.gestion.user.store'), {
            preserveScroll: true,
            onSuccess: page => {
                open.value = false;
                message.success("Utilisateur créé");
            },
            onFinish: () => form.reset('password', 'password_confirmation'),
        })
};

</script>

<template>
    <FormModal
        v-model:open="open"
        :title="user?.id ? 'Modification des informations de l\'utilisateur' : 'Nouveau utilisateur'"
        :loading="form.processing"
        @submit="submit"
    >
        <a-form layout="vertical" class="max-w-xl" @submit.prevent="submit">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <form-item :rules="[{ required: true }]" has-feedback label="Nom complet" :help="form.errors.nom">
                    <a-input v-model:value="form.nom" size="large"/>
                </form-item>

                <form-item has-feedback label="Pseudo" :help="form.errors.pseudo">
                    <a-input v-model:value="form.pseudo" size="large" placeholder="Entrez un pseudo (optionnel)"/>
                </form-item>

                <form-item :rules="[{ required: true }]" has-feedback label="E-mail" :help="form.errors.email">
                    <a-input v-model:value="form.email" size="large"/>
                </form-item>

                <form-item required has-feedback label="Rôle / Groupe" :help="form.errors.role">
                    <a-select
                        :options="roles.map(r => ({ label: r.name, value: r.name }))"
                        v-model:value="form.role"
                        size="large"
                        placeholder="Sélectionner un rôle"
                    />
                </form-item>
            </div>

            <form-item label="Photo de profil" :help="form.errors.photo">
                <div class="flex gap-6">
                    <!-- Upload zone -->
                    <a-upload
                        :file-list="fileList"
                        :before-upload="beforeUpload"
                        :max-count="1"
                        :show-upload-list="false"
                        accept=".png,.jpg,.jpeg,.svg"
                    >
                        <div class="flex flex-col items-center justify-center w-36 h-36 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 hover:border-blue-400 transition-all duration-200">
                            <font-awesome-icon icon="fa-solid fa-cloud-arrow-up" class="text-2xl mb-2 text-gray-400" />
                            <p class="text-xs text-gray-500 font-medium text-center px-2">Cliquez pour uploader</p>
                            <p class="text-[10px] text-gray-400 mt-1">PNG, JPG, SVG</p>
                        </div>
                    </a-upload>

                    <!-- Aperçu -->
                    <div class="flex flex-col items-center">
                        <div class="w-36 h-36 rounded-lg border-2 border-dashed border-gray-300 bg-white flex items-center justify-center overflow-hidden">
                            <template v-if="photoPreview">
                                <div class="relative group">
                                    <a-avatar :size="120" :src="photoPreview" shape="circle" class="shadow-sm" />
                                    <button
                                        type="button"
                                        @click="handleRemove"
                                        class="absolute -top-1 -right-1 w-6 h-6 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center text-xs shadow-md transition-colors opacity-0 group-hover:opacity-100"
                                    >
                                        <font-awesome-icon icon="fa-solid fa-times" />
                                    </button>
                                </div>
                            </template>
                            <template v-else>
                                <div class="text-center text-gray-400">
                                    <font-awesome-icon icon="fa-solid fa-image" class="text-2xl mb-1" />
                                    <p class="text-xs">Aperçu</p>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </form-item>

            <template v-if="!user?.id">
                <form-item required has-feedback label="Mot de passe" :help="form.errors.password">
                    <a-input-password v-model:value="form.password" size="large"/>
                    <ul class="mt-3 ms-2 text-gray-600 text-xs">
                        <li>- Le mot de passe doit comporter au moins 8 caractères.</li>
                    </ul>
                </form-item>

                <form-item required has-feedback label="Confirmer mot de passe" :help="form.errors.password_confirmation">
                    <a-input-password v-model:value="form.password_confirmation" size="large"/>
                </form-item>
            </template>
        </a-form>

        <template #footer>
            <a-button style="margin-right: 8px" @click="()=>{open = false}">Annuler</a-button>
            <a-button type="primary" @click="submit" :loading="form.processing">Enrégistrer</a-button>
        </template>

    </FormModal>
</template>

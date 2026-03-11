<script lang="js">
import {ref} from 'vue';

const columns = ref([
    {dataIndex: 'name', title: "Nom du groupe",},
    {dataIndex: 'actions', title: '-', align: 'right', width: '100px'}
]);
const DEFAULT_DATA = () => ({
    id: null,
    name: '',
    privileges: ['dashboard'],
});
</script>

<script lang="js" setup>
import SousMenuLayout from "@/Layouts/SousMenuLayout.vue";
import DataTable from "@/Components/DataTable.vue";
import {useForm, router} from '@inertiajs/vue3';
import {ref, reactive, computed} from 'vue';
import {confirm_save, confirm_delete} from "@/Utils/ConfirmationModal";
import ButtonOption from "@/Components/Buttons/ButtonOption.vue";

const props = defineProps({
    data: {
        default: () => ({})
    },
    flash: {
        default: () => ({})
    },
    extra: {
        default: () => ({
            privileges: []
        })
    }
});

const searchParams = reactive({
    search: ''
});
const form = useForm(DEFAULT_DATA);
const modal_title = ref('');
const visible_modal = ref(false);

const clearForm = () => {
    form.clearErrors();
    form.reset();
}

// Methods
const addRow = () => {
    clearForm();
    visible_modal.value = true;
    modal_title.value = "Nouveau groupe d'utilisateurs";
}
const closeModal = () => {
    visible_modal.value = false;
}
const editRow = (rowData) => {
    clearForm();
    visible_modal.value = true;
    modal_title.value = "Editer un groupe d'utilisateurs";

    router.visit(`${route('guser.show', rowData.id)}`, {
        preserveState: true, preserveScroll: true,
        only: ['flash'],
        onSuccess: () => {
            Object.keys(props.flash.data).forEach(key => {
                form[key] = props.flash.data[key];
            });
            if (!Array.isArray(form.privileges)) {
                form.privileges = [];
            }
        },
    });
}
const deleteRow = (rowData) => {
    confirm_delete(() => {
        router.delete(`${route('guser.destroy', rowData.id)}`, {
            preserveScroll: true,
        });
    })
}
const onSearch = () => {
    router.reload({
        preserveState: true,
        preserveScroll: true,
        data: searchParams
    })
}
const onSubmit = () => {
    confirm_save(() => {
        if (!(form.id > 0)) {
            form.post(route('guser.store'), {
                preserveScroll: true,
                onSuccess: () => {
                    closeModal();
                }
            });
        } else {
            form.put(route('guser.update', form.id), {
                preserveScroll: true,
                preserveState: true,
                onSuccess: () => {
                    closeModal();
                }
            });
        }
    })
}

const flattenTree = (nodes) => {
    if (!nodes) return [];
    return nodes.reduce((acc, node) => {
        acc.push(node);
        if (node.children) {
            acc.push(...flattenTree(node.children));
        }
        return acc;
    }, []);
}

const allPrivilegeNodes = computed(() => {
    if (!props.extra.privileges) return [];
    return props.extra.privileges.flatMap(group => flattenTree(group.children));
});


const onCheck = (checkedKeys) => {
    // si checkedKeys est un objet, on prend la propriété .checked
    const keys = Array.isArray(checkedKeys) ? checkedKeys : checkedKeys.checked;

    const checkedNodes = allPrivilegeNodes.value.filter(node => keys.includes(node.key));

    const newPrivileges = ['dashboard'];
    checkedNodes.forEach(function (node) {
        if (!node.disableCheckbox) {
            if (!newPrivileges.includes(node.key)) newPrivileges.push(node.key)
            if (node.with) {
                newPrivileges.push(...node.with.filter((w) => !newPrivileges.includes(w)))
            }
        }
    })
    form.privileges = newPrivileges;
}


const getKeysFromNodes = (nodes) => {
    if (!nodes) return [];
    let keys = [];
    for (const node of nodes) {
        if (!node.disableCheckbox) {
            keys.push(node.key);
        }
        if (node.children) {
            keys.push(...getKeysFromNodes(node.children));
        }
    }
    return keys;
}

const onCheckAllChange = (group, e) => {
    const checked = e.target.checked;
    const keysInGroup = getKeysFromNodes(group.children);

    const privileges = Array.isArray(form.privileges) ? form.privileges : [];
    let currentChecked = [...privileges];
    if (checked) {
        keysInGroup.forEach(key => {
            if (!currentChecked.includes(key)) {
                currentChecked.push(key);
            }
        });
    } else {
        currentChecked = currentChecked.filter(key => !keysInGroup.includes(key));
    }

    onCheck(currentChecked);
};

const getCheckAllState = (group) => {
    const nodeKeysInGroup = getKeysFromNodes(group.children);
    if (nodeKeysInGroup.length === 0) return {checked: false, indeterminate: false};

    const privileges = Array.isArray(form.privileges) ? form.privileges : [];
    const checkedKeysInGroup = privileges.filter(key => nodeKeysInGroup.includes(key));

    if (checkedKeysInGroup.length === 0) {
        return {checked: false, indeterminate: false};
    }
    if (checkedKeysInGroup.length === nodeKeysInGroup.length) {
        return {checked: true, indeterminate: false};
    }
    return {checked: false, indeterminate: true};
};


</script>

<template>
    <SousMenuLayout title="Accès et securités" selected-menu="guser">

        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">

            <div class="gap-3 justify-end hidden md:flex mb-4">
                <ButtonOption @click="addRow()" text="Nouveau" icon="fa-solid fa-plus"
                              class="!bg-secondary hover:!bg-red-600 !text-white hover:!text-white"/>
            </div>

            <DataTable :columns="columns" :data="props.data" v-slot="{ column, record, text }" :scroll="{ x: 500 }">
                <template v-if="column.dataIndex === 'actions'">
                    <div class="flex flex-wrap flex-row items-center justify-center gap-1 w-full">
                        <a-tooltip title="Editer cette ligne">
                            <a-button type="default" size="small"
                                      @click="editRow(record)"
                                      class="text-secondary hover:text-red-600 border-secondary hover:border-red-600">
                                <font-awesome-icon icon="fa-solid fa-edit"/>
                            </a-button>
                        </a-tooltip>
                        <a-tooltip title="Supprimer cette ligne">
                            <a-button size="small"
                                      @click="deleteRow(record)"
                                      class="text-red-600 hover:text-red-700 border-red-600 hover:border-red-700">
                                <font-awesome-icon icon="fa-solid fa-trash"/>
                            </a-button>
                        </a-tooltip>
                    </div>
                </template>
            </DataTable>
        </div>

        <a-drawer
            :title="modal_title"
            v-model:open="visible_modal"
            placement="right"
            width="100%"
            :header-style="{
                color: '#f8fafc',
                borderBottom: '2px solid #ff0000'
              }"
            :body-style="{
                backgroundColor: '#f8fafc'
              }"
        >

            <template #footer>
                <a-space size="large" class="float-right">
                    <a-button @click="closeModal"
                              class="border-secondary text-secondary hover:border-red-600 hover:text-red-600">
                        Annuler
                    </a-button>

                    <a-button :loading="form.processing" @click="onSubmit" type="primary"
                              class="bg-secondary hover:bg-red-600 border-secondary hover:border-red-600 text-white">
                        Enregistrer
                    </a-button>
                </a-space>
            </template>

            <a-form layout="vertical">
                <a-form-item label="Nom du groupe" :required="true">
                    <a-input v-model:value="form.name" placeholder="Nom du groupe"
                             class="focus:border-secondary"/>
                    <a-alert v-if="form.errors.name" type="error" :message="form.errors.name" closable
                             class="border-red-500 text-red-700"/>
                </a-form-item>

                <a-form-item label="Authorisation">
                    <a-row :gutter="[16, 16]">
                        <a-col :xs="24" :sm="12" :md="8" v-for="group in extra.privileges" :key="group.key">
                            <a-card :title="group.title" size="small"
                                    class="h-full shadow-sm hover:shadow-md transition-shadow"
                                    :head-style="{
                                        backgroundColor: '#001c47',
                                        color: 'white',
                                        borderBottom: '2px solid #ff0000',
                                        fontWeight: '600'
                                    }"
                                    :body-style="{
                                        maxHeight: '400px',
                                        overflowY: 'auto',
                                        padding: '10px',
                                        backgroundColor: 'white'
                                    }"
                            >
                                <template #extra>
                                    <a-checkbox
                                        :checked="getCheckAllState(group).checked"
                                        :indeterminate="getCheckAllState(group).indeterminate"
                                        @change="onCheckAllChange(group, $event)"
                                        class="text-white"
                                    >
                                        Tout cocher
                                    </a-checkbox>
                                </template>
                                <a-tree
                                    v-model:checkedKeys="form.privileges"
                                    checkable
                                    default-expand-all
                                    auto-expand-parent
                                    check-strictly
                                    :tree-data="group.children"
                                    @check="onCheck"
                                    class="privilege-tree"
                                />
                            </a-card>
                        </a-col>
                    </a-row>
                </a-form-item>
            </a-form>
        </a-drawer>

    </SousMenuLayout>
</template>

<style scoped>

.privilege-tree :deep(.ant-tree-checkbox-checked .ant-tree-checkbox-inner) {

    background-color: #001c47;

    border-color: #001c47;

}


.privilege-tree :deep(.ant-tree-checkbox-indeterminate .ant-tree-checkbox-inner::after) {

    background-color: #001c47;

}


.privilege-tree :deep(.ant-tree-node-selected) {

    background-color: rgba(255, 0, 0, 0.1);

}


.privilege-tree :deep(.ant-tree-checkbox-wrapper:hover .ant-tree-checkbox-inner),
.privilege-tree :deep(.ant-tree-checkbox:hover .ant-tree-checkbox-inner) {

    border-color: #001c47;

}


:deep(.ant-drawer-title) {

    color: white !important;

}


:deep(.ant-drawer-close) {

    color: white !important;

}


:deep(.ant-drawer-close:hover) {

    color: #ff0000 !important;

    background-color: rgba(255, 255, 255, 0.1);

}

.ant-drawer .ant-drawer-title {
    flex: 1;
    margin: 0;
    color: white !important;
    font-weight: 600;
    font-size: 16px;
    line-height: 1.5;
}

.ant-drawer-title {
    color: white !important;
}

</style>

<script setup lang="js">
import {defineProps, computed} from 'vue';


const props = defineProps({
    label: {
        default: ''
    },
    columns: {
        default: []
    },
    title: {
        default: ''
    },
    url: {
        default: '',
    },
    excel: {
        default: false,
    },
    pdf: {
        default: false,
    },
    csv: {
        default: false,
    },
    filter: {
        default: () => ({})
    }
})

const get_url_params = () => {
    const params = new URLSearchParams();
    let exportable = {};
    props.columns.forEach(column => {
        if (column.exportable !== false && column.dataIndex !== 'actions') {
            if(column.exportIndex){
                exportable[column.exportIndex] = column.title;
            }else{
                exportable[column.dataIndex] = column.title;
            }

        }
    });
    params.append('exportable', JSON.stringify(exportable));
    params.append('filter', JSON.stringify(props.filter));
    params.append('search', props.filter.search);

    if(props.filter.reserve)
        params.append('reserve', props.filter.reserve);

    return params;
}

const url_export_pdf = computed(() => {
    const params = get_url_params();
    params.append('type_export', 'pdf');
    return `${props.url}?${params.toString()}`;
})

const url_export_excel = computed(() => {
    const params = get_url_params();
    params.append('type_export', 'xlsx');
    return `${props.url}?${params.toString()}`;
})

const url_export_csv = computed(() => {
    const params = get_url_params();
    params.append('type_export', 'csv');
    return `${props.url}?${params.toString()}`;
})

const initColumnsExportable = () => {
    props.columns.forEach(column => {
        if (column.dataIndex !== 'actions') {
            column.exportable = true;
        }
    })
}

initColumnsExportable();
</script>

<template>
    <a-dropdown v-if="excel || pdf || csv" placement="bottomLeft" :trigger="['click']">
        <!-- <a-button size="large" :title="!props.title ? 'Exporter' : props.title">
            {{ props.label }}
            <template #icon>
                <font-awesome-icon
                    icon="fa-solid fa-file-download"
                    class="mr-2"
                />
            </template>
        </a-button> -->

        <a-tooltip :title="!props.title ? 'Exporter' : props.title" >
            <a-button type="primary" size="large" class="!bg-green-600 hover:!bg-green-700">
                    <font-awesome-icon icon="fa-solid fa-file-download" />
            </a-button>
        </a-tooltip>
        <template #overlay>
            <a-menu>
                <a-menu-item v-if="excel">
                    <a :href="url_export_excel" target="_blank">
                        <font-awesome-icon icon="fa-solid fa-file-excel" />
                        Exporter en Excel</a
                    >
                </a-menu-item>
                <a-menu-item v-if="pdf">
                    <a :href="url_export_pdf" target="_blank">
                        <font-awesome-icon icon="fa-solid fa-file-pdf" />
                        Exporter en PDF</a
                    >
                </a-menu-item>
                <a-menu-item v-if="csv" :disabled="!props.filter.reserve">
                    <a :href="url_export_csv" target="_blank">
                        <font-awesome-icon icon="fa-solid fa-file-pdf" />
                        CSV standardisé de l'EPMP</a
                    >
                </a-menu-item>
                <a-menu-divider />
                <a-menu-item disabled>Paramètre export</a-menu-item>
                <a-menu-divider />
                <a-sub-menu key="exportable" title="Colonne Exportable">
                    <a-menu-item
                        v-for="col in props.columns.filter((c) => c.dataIndex !== 'actions')"
                        :key="col.dataIndex"
                    >
                        <a-checkbox
                            v-model:checked="col.exportable"
                        ></a-checkbox>
                        {{ col.title }}
                    </a-menu-item>
                </a-sub-menu>
            </a-menu>
        </template>
    </a-dropdown>
</template>

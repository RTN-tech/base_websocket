<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { DatePicker, Select, Card, Button, Tag, Descriptions, Typography } from 'ant-design-vue';
import SousMenuLayout from "@/Layouts/SousMenuLayout.vue";
import DataTable from "@/Components/DataTable.vue";
import dayjs from 'dayjs';
import 'dayjs/locale/fr';

dayjs.locale('fr');

const props = defineProps({
    logs: Object,
    filters: Object,
    users: Array,
    actions: Array,
    tables: Array,
});

const userMenuVisible = ref()

const localFilters = ref({
    action: props.filters.action || undefined,
    user_id: props.filters.user_id ? Number(props.filters.user_id) : undefined,
    table_name: props.filters.table_name || undefined,
    date_start: props.filters.date_start || undefined,
    date_end: props.filters.date_end || undefined,
});

const dateRange = ref([
    props.filters.date_start ? dayjs(props.filters.date_start) : null,
    props.filters.date_end ? dayjs(props.filters.date_end) : null,
]);

const onDateChange = (dates, dateStrings) => {
    localFilters.value.date_start = dateStrings[0] || undefined;
    localFilters.value.date_end = dateStrings[1] || undefined;
};

const applyFilters = () => {
    const query = Object.fromEntries(
        Object.entries(localFilters.value).filter(([, value]) => value !== undefined && value !== null && value !== '')
    );
    router.get('/activity-logs', query, {
        preserveState: true,
        preserveScroll: true,
    });
};

const resetFilters = () => {
    localFilters.value = {
        action: undefined,
        user_id: undefined,
        table_name: undefined,
        date_start: undefined,
        date_end: undefined,
    };
    dateRange.value = [null, null];
    applyFilters();
    userMenuVisible.value = false;
};

const columns = [
    { title: 'Utilisateur', dataIndex: 'user_name', key: 'user' },
    { title: 'Action', dataIndex: 'action', key: 'actionss' },
    { title: 'Entité', dataIndex: 'table_name', key: 'table_name' },
    { title: 'ID Entité', dataIndex: 'record_id', key: 'record_id' },
    { title: 'Adresse IP', dataIndex: 'ip_address', key: 'ip_address' },
    { title: 'Date', dataIndex: 'created_at', key: 'created_at' },
];

const formatDate = (date) => dayjs(date).format('DD/MM/YYYY à HH:mm');

const actionColors = {
    creation: 'success',
    modification: 'processing',
    suppression: 'error',
    login: 'cyan',
    logout: 'warning',
    printed: 'purple',
};

const getActionColor = (action) => actionColors[action] || 'default';

const expandedRowKeys = ref([]);
const handleExpand = (expanded, record) => {
    if (expanded) {
        expandedRowKeys.value = [record.id];
    } else {
        expandedRowKeys.value = [];
    }
};

const beautifyKey = (key) => {
    if (!key) return '';
    return key
        .replace(/_/g, ' ')
        .replace(/id/gi, 'ID')
        .replace(/(?:^|\s)\S/g, a => a.toUpperCase());
};

const formatValue = (value) => {
    if (value === null || value === undefined) {
        return 'N/A';
    }
    if (typeof value === 'boolean') {
        return value ? 'Oui' : 'Non';
    }
    if (typeof value === 'string' && /^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}/.test(value)) {
        try {
            const d = dayjs(value);
            if (d.isValid()) return d.format('DD/MM/YYYY à HH:mm:ss');
        } catch(e) { /* fall through */ }
    }
    if (typeof value === 'object') {
        return JSON.stringify(value, null, 2);
    }
    return value;
};

const allChangedKeys = (oldV, newV) => {
    const o = oldV || {};
    const n = newV || {};
    const allKeys = [...new Set([...Object.keys(o), ...Object.keys(n)])].sort();
    return allKeys.filter(key => JSON.stringify(o[key]) !== JSON.stringify(n[key]));
};

</script>

<template>
    <SousMenuLayout title="Historique des Activités" selected-menu="historique">
        <div class="space-y-4">
            <div class="flex items-start justify-between gap-4 w-full p-5">

                <!-- Titre Filtres -->
                <div class="flex items-center gap-4">
                    <font-awesome-icon icon="fa-solid fa-filter" class="mr-2"/>
                    <span class="font-semibold text-lg">Filtres</span>
                </div>

                <!-- Filtres + Boutons -->
<!--                <div class="flex items-end gap-3">-->

<!--                    &lt;!&ndash; Grille des filtres &ndash;&gt;-->
<!--                    <div class="grid grid-cols-1 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 gap-4">-->

<!--                        &lt;!&ndash; Select utilisateur &ndash;&gt;-->
<!--                        <Select-->
<!--                            class="!w-64"-->
<!--                            v-model:value="localFilters.user_id"-->
<!--                            placeholder="Filtrer par utilisateur"-->
<!--                            allowClear-->
<!--                            show-search-->
<!--                            :filter-option="(input, option) => option.children[0].children.toLowerCase().indexOf(input.toLowerCase()) >= 0"-->
<!--                        >-->
<!--                            <Select.Option v-for="u in users" :key="u.id" :value="u.id">-->
<!--                                {{ u.nom }} ({{ u.email }})-->
<!--                            </Select.Option>-->
<!--                        </Select>-->

<!--                        &lt;!&ndash; Select action &ndash;&gt;-->
<!--                        <Select-->
<!--                            class="!w-52"-->
<!--                            v-model:value="localFilters.action"-->
<!--                            placeholder="Filtrer par action"-->
<!--                            allowClear-->
<!--                        >-->
<!--                            <Select.Option v-for="a in actions" :key="a" :value="a">-->
<!--                                {{ a }}-->
<!--                            </Select.Option>-->
<!--                        </Select>-->

<!--                        &lt;!&ndash; Select entité &ndash;&gt;-->
<!--                        <Select-->
<!--                            class="!w-52"-->
<!--                            v-model:value="localFilters.table_name"-->
<!--                            placeholder="Filtrer par entité"-->
<!--                            allowClear-->
<!--                        >-->
<!--                            <Select.Option v-for="t in tables" :key="t" :value="t">-->
<!--                                {{ t }}-->
<!--                            </Select.Option>-->
<!--                        </Select>-->

<!--                        &lt;!&ndash; Date range &ndash;&gt;-->
<!--                        <DatePicker.RangePicker-->
<!--                            class="!w-72"-->
<!--                            v-model:value="dateRange"-->
<!--                            @change="onDateChange"-->
<!--                            :placeholder="['Date de début', 'Date de fin']"-->
<!--                            :ranges="{-->
<!--                    'Aujourd\'hui': [dayjs(), dayjs()],-->
<!--                    'Cette semaine': [dayjs().startOf('week'), dayjs().endOf('week')],-->
<!--                    'Ce mois-ci': [dayjs().startOf('month'), dayjs().endOf('month')],-->
<!--                }"-->
<!--                        />-->

<!--                    </div>-->

<!--                    &lt;!&ndash; Boutons &ndash;&gt;-->
<!--                    <div class="flex items-center gap-2">-->
<!--                        <Button @click="applyFilters" type="primary">Appliquer</Button>-->
<!--                        <Button @click="resetFilters">Réinitialiser</Button>-->
<!--                    </div>-->

<!--                </div>-->

                <a-dropdown
                    v-model:open="userMenuVisible"
                    placement="bottomRight"
                    :trigger="['click']"
                    class="!w-full"
                >
                    <a-button
                        @click.prevent
                        type="text"
                        class="w-full max-w-32 flex items-center justify-center gap-2 !text-sm  !bg-[#4F636D] !shadow hover:!bg-[#5a7481] hover: !text-white border-0"
                    >
                        <span>Filtre</span>
                        <font-awesome-icon icon="fa-solid fa-filter" class=""/>
                    </a-button>
                    <template #overlay>
                        <a-menu>
                            <a-menu-item key="user" class="hover:!bg-white">
                                <Select
                                    class="!w-full"
                                    v-model:value="localFilters.user_id"
                                    placeholder="Filtrer par utilisateur"
                                    allowClear
                                    show-search
                                    :filter-option="(input, option) => option.children[0].children.toLowerCase().indexOf(input.toLowerCase()) >= 0"
                                >
                                    <Select.Option v-for="u in users" :key="u.id" :value="u.id">
                                        {{ u.nom }} ({{ u.email }})
                                    </Select.Option>
                                </Select>
                            </a-menu-item>
                            <a-menu-item key="action" class="hover:!bg-white">
                                <Select
                                    class="!w-full"
                                    v-model:value="localFilters.action"
                                    placeholder="Filtrer par action"
                                    allowClear
                                >
                                    <Select.Option v-for="a in actions" :key="a" :value="a">
                                        {{ a }}
                                    </Select.Option>
                                </Select>
                            </a-menu-item>
                            <a-menu-item key="entite" class="hover:!bg-white">
                                <Select
                                    class="!w-full"
                                    v-model:value="localFilters.table_name"
                                    placeholder="Filtrer par entité"
                                    allowClear
                                >
                                    <Select.Option v-for="t in tables" :key="t" :value="t">
                                        {{ t }}
                                    </Select.Option>
                                </Select>
                            </a-menu-item>
                            <a-menu-item key="date" class="hover:!bg-white">
                                <DatePicker.RangePicker
                                    class="!w-full"
                                    v-model:value="dateRange"
                                    @change="onDateChange"
                                    :placeholder="['Date de début', 'Date de fin']"
                                    :ranges="{
                    'Aujourd\'hui': [dayjs(), dayjs()],
                    'Cette semaine': [dayjs().startOf('week'), dayjs().endOf('week')],
                    'Ce mois-ci': [dayjs().startOf('month'), dayjs().endOf('month')],
                }"
                                />
                            </a-menu-item>

                            <a-menu-divider />
                            <a-menu-item key="action" class="text-red-500 hover:text-red-600 hover:!bg-white" >
                                <div class="flex justify-between items-center gap-2">
                                    <Button @click="applyFilters" type="primary">Appliquer</Button>
                                    <Button @click="resetFilters">Réinitialiser</Button>

<!--                                    <a-button @click="userMenuVisible = false">Annuler</a-button>-->
                                </div>
                            </a-menu-item>
                        </a-menu>
                    </template>
                </a-dropdown>
            </div>



            <DataTable
                :columns="columns"
                :data="logs"
                :rowKey="record => record.id"
                v-model:expandedRowKeys="expandedRowKeys"
                @expand="handleExpand"
            >
                <template #bodyCell="{ column, record, text }">
                    <template v-if="column.key === 'user'">
                        <span>{{ text }}</span>
                        <span>{{ record.email_str ?? '' }}</span>
                    </template>
                    <template v-if="column.key === 'action'">
                        <Tag :color="getActionColor(text)" class="capitalize">{{ text }}</Tag>
                    </template>
                    <template v-if="column.key === 'table_name'">
                        <Tag color="geekblue" v-if="text">{{ text }}</Tag>
                    </template>
                    <template v-if="column.key === 'created_at'">
                        {{ formatDate(text) }}
                    </template>
                </template>

                <template #expandedRowRender="{ record }">
                    <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded-md">
                        <Descriptions bordered size="small" :column="1">
                            <Descriptions.Item label="Agent utisateur">{{ record.user_agent || 'N/A' }}</Descriptions.Item>
                        </Descriptions>

                        <!-- For CREATED action -->
                        <div v-if="record.action === 'creation' && record.new_values" class="mt-4">
                            <Typography.Title :level="5">Données créées</Typography.Title>
                            <Descriptions bordered size="small" :column="1">
                                <Descriptions.Item v-for="(value, key) in record.new_values" :key="key" :label="beautifyKey(key)">
                                    <pre class="whitespace-pre-wrap break-all text-xs">{{ formatValue(value) }}</pre>
                                </Descriptions.Item>
                            </Descriptions>
                        </div>

                        <!-- For DELETE action -->
                        <div v-if="record.action === 'suppression' && record.old_values" class="mt-4">
                            <Typography.Title :level="5">Données supprimées</Typography.Title>
                            <Descriptions bordered size="small" :column="1">
                                <Descriptions.Item v-for="(value, key) in record.old_values" :key="key" :label="beautifyKey(key)">
                                    <pre class="whitespace-pre-wrap break-all text-xs">{{ formatValue(value) }}</pre>
                                </Descriptions.Item>
                            </Descriptions>
                        </div>

                        <!-- For UPDATE action -->
                        <div v-if="record.action === 'modification' && (record.old_values || record.new_values)" class="mt-4">
                            <Typography.Title :level="5">Modifications</Typography.Title>
                            <div v-if="allChangedKeys(record.old_values, record.new_values).length > 0" class="overflow-x-auto">
                                 <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                    <thead class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-400">
                                        <tr>
                                            <th scope="col" class="px-4 py-2">Champ</th>
                                            <th scope="col" class="px-4 py-2">Ancienne valeur</th>
                                            <th scope="col" class="px-4 py-2">Nouvelle valeur</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="key in allChangedKeys(record.old_values, record.new_values)" :key="key" class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                            <th scope="row" class="px-4 py-2 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                {{ beautifyKey(key) }}
                                            </th>
                                            <td class="px-4 py-2">
                                                <pre class="whitespace-pre-wrap break-all text-xs">{{ formatValue(record.old_values ? record.old_values[key] : undefined) }}</pre>
                                            </td>
                                            <td class="px-4 py-2">
                                                <pre class="whitespace-pre-wrap break-all text-xs">{{ formatValue(record.new_values ? record.new_values[key] : undefined) }}</pre>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div v-else>
                                <p>Aucune modification de données n'a été enregistrée pour cette action.</p>
                            </div>
                        </div>

                         <div v-if="!record.old_values && !record.new_values && !['login', 'logout'].includes(record.action)" class="mt-4">
                            <p>Aucun détail de modification disponible.</p>
                        </div>
                    </div>
                </template>
            </DataTable>
        </div>
    </SousMenuLayout>
</template>

<style>
.ant-descriptions-item-label {
    font-weight: bold;
}
</style>

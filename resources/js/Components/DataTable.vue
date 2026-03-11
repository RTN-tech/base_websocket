<script setup>
import {computed, onMounted, ref} from "vue";
import {router} from "@inertiajs/vue3";

/* =======================
   PROPS
======================= */
const props = defineProps({
    data: {type: Object, required: true},
    columns: {type: Array, required: true},
    actions: {type: Array, default: () => []},
    actionDisplayMode: {type: String, default: "dropdown"},
    rowKey: {type: String, default: "id"},
    showIndex: {type: Boolean, default: false},
    pagination: {type: Object, default: () => ({})},
    rowColor: {type: Function, default: null},
    filters: {type: Object, default: () => ({})},
    expandedRowKeys: {type: Array, default: () => []}
});

/* =======================
   STATE
======================= */
const expandedRowKeys = ref([...props.expandedRowKeys]);

/* =======================
   PAGINATION STATE
======================= */
const paginationState = computed(() => ({
    total: props.data.total ?? 0,
    current: props.data.current_page ?? 1,
    pageSize: props.data.per_page ?? 10,
    showTotal:
        props.pagination.showTotal ??
        ((total, range) => `${range[0]} - ${range[1]} sur ${total}`)
}));

/* =======================
   ROW HELPERS
======================= */
const handleActionVisible = (action, record) => {
    if (action.visible == null) return true;
    return typeof action.visible === "function"
        ? action.visible(record)
        : action.visible;
};

const handleActionDisabled = (action, record) => {
    if (action.disabled == null) return false;
    return typeof action.disabled === "function"
        ? action.disabled(record)
        : action.disabled;
};

const getRowStyle = (record, index) => {
    const color = props.rowColor?.(record, index);
    if (color) return {style: {backgroundColor: color}};
    return index % 2 === 1 ? {class: "table-striped"} : {};
};

/* =======================
   INERTIA NAVIGATION
======================= */
const navigate = (params) => {
    router.get(route(route().current()), params, {
        preserveState: true,
        preserveScroll: true,
        replace: true
    });
};

/* =======================
   SORT HANDLER (TABLE)
======================= */
const handleSortChange = (_pagination, _filters, sorter) => {
    const params = {
        page: paginationState.value.current,
        per_page: paginationState.value.pageSize,
        ...props.filters
    };

    if (sorter?.field) {
        params.sort_by = sorter.field;
        params.order =
            sorter.order === "ascend"
                ? "asc"
                : sorter.order === "descend"
                    ? "desc"
                    : null;
    }

    navigate(params);
};

/* =======================
   PAGINATION HANDLERS
======================= */
const handlePageChange = (page, pageSize) => {
    navigate({
        page,
        per_page: pageSize,
        ...props.filters
    });
};

const handlePageSizeChange = (_current, size) => {
    navigate({
        page: 1,
        per_page: size,
        ...props.filters
    });
};

/* =======================
   MOUNT
======================= */
onMounted(() => {
    if (props.showIndex && !props.columns.find(c => c.key === "index")) {
        props.columns.unshift({
            title: "#",
            key: "index",
            width: 60
        });
    }

    if (props.actions.length && !props.columns.find(c => c.key === "action")) {
        // On calcule une largeur plus grande si on affiche les boutons côte à côte
        const actionWidth = props.actionDisplayMode === 'tooltip'
            ? Math.max(80, props.actions.length * 45)
            : 50;

        props.columns.push({
            title: "Actions",
            key: "action",
            width: actionWidth,
            fixed: "right",
            align: "center"
        });
    }
});
</script>


<template>
    <div class="table-wrapper">
        <a-table
            class="main-table whitespace-nowrap"
            :data-source="data.data"
            :columns="columns"
            :pagination="false"
            :row-key="rowKey"
            :customRow="getRowStyle"
            :expanded-row-keys="expandedRowKeys"
            :scroll="{ x: 'auto', y: 'calc(100vh - 255px)' }"
            @change="handleSortChange"
            @expand="(expanded, record) => {
                const key = record[rowKey];
                expanded
                    ? !expandedRowKeys.includes(key) && expandedRowKeys.push(key)
                    : expandedRowKeys.splice(expandedRowKeys.indexOf(key), 1);
            }"
        >
            <template #emptyText>
                <slot name="emptyText" v-if="$slots.emptyText"/>
                <a-empty v-else description="Aucun résultat" class="my-10"/>
            </template>

            <template #bodyCell="{ column, record, text, index }">
                <slot name="bodyCell" :column="column" :record="record" :text="text" :index="index"/>

                <template v-if="column.key === 'index'">
                    {{ (data.current_page - 1) * data.per_page + index + 1 }}
                </template>

                <template v-if="column.key === 'action'">

                    <a-dropdown v-if="actionDisplayMode === 'dropdown'" placement="bottomRight" :trigger="['click']">
                        <a-button type="text" class="!p-0">
                            <font-awesome-icon icon="fa-solid fa-ellipsis"/>
                        </a-button>

                        <template #overlay>
                            <a-menu>
                                <template v-for="action in actions" :key="action.text">
                                    <hr v-if="action.text === '-'" class="my-1 border-gray-100"/>
                                    <a-menu-item
                                        v-else-if="handleActionVisible(action, record)"
                                        :disabled="handleActionDisabled(action, record)"
                                        @click="action.action(record)"
                                    >
                                        <font-awesome-icon
                                            v-if="action.icon"
                                            :icon="action.icon"
                                            class="me-2"
                                        />
                                        {{ action.text }}
                                    </a-menu-item>
                                </template>
                            </a-menu>
                        </template>
                    </a-dropdown>

                    <div v-else class="flex items-center justify-center gap-1">
                        <template v-for="action in actions" :key="action.text">
                            <template v-if="action.text !== '-' && handleActionVisible(action, record)">
                                <a-tooltip :title="action.text">
                                    <a-button
                                        type="text"
                                        size="small"
                                        :disabled="handleActionDisabled(action, record)"
                                        @click="action.action(record)"
                                        class="hover:bg-gray-100"
                                    >
                                        <font-awesome-icon
                                            v-if="action.icon"
                                            :icon="action.icon"
                                            :class="action.class || 'text-gray-600'"
                                        />
                                        <span v-else class="text-xs">{{ action.text.substring(0, 3) }}</span>
                                    </a-button>
                                </a-tooltip>
                            </template>
                        </template>
                    </div>

                </template>
            </template>

            <template #summary>
                <slot name="summary"/>
            </template>

            <template v-if="$slots.expandedRowRender" #expandedRowRender="{ record }">
                <slot name="expandedRowRender" :record="record"/>
            </template>
        </a-table>

        <div class="pagination-footer">
            <a-pagination
                :current="paginationState.current"
                :page-size="paginationState.pageSize"
                :total="paginationState.total"
                :show-total="paginationState.showTotal"
                show-quick-jumper
                show-size-changer
                :page-size-options="['10', '20', '50']"
                @change="handlePageChange"
                @showSizeChange="handlePageSizeChange"
            />
        </div>
    </div>
</template>

<style>
/* ... Styles identiques à votre code original ... */
.table-wrapper {
    @apply relative h-full bg-gray-100 flex flex-col pb-20;
}

.main-table {
    @apply flex-1
}

.main-table .ant-table-wrapper {
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.main-table .ant-table-container {
    overflow: auto;
    flex: 1;
}

.main-table .ant-table-thead {
    position: sticky;
    top: 0;
    z-index: 11;
    background: white;
}

.main-table .ant-table-thead .ant-table-cell {
    padding: 12px 16px;
    background-color: #D9D9DC;
    font-weight: 600;
    text-transform: uppercase;
    white-space: nowrap;
}

.main-table .ant-table-row .ant-table-cell {
    padding: 12px 16px;
}

.main-table .table-striped td {
    background-color: #fafafa;
}

.ant-table-cell-fix-right {
    background: white !important;
    z-index: 2;
}

.pagination-footer {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 80px;
    border-top: 1px solid #e0e0e0;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 50;
}
</style>
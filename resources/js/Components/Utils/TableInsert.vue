<script setup>
import { defineProps, defineEmits, computed, ref, watch } from 'vue';
import { Table, Input, Button } from 'ant-design-vue';
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import {confirm_delete} from "@/Utils/ConfirmationModal.js";

const ATable = Table;
const AInput = Input;
const AButton = Button;

const props = defineProps({
  modelValue: {
    type: Array,
    required: true,
  },
  columns: {
    type: Array,
    required: true,
    validator: (value) => {
      return value.every((col) => col.key && col.label);
    },
  },
  withActions: {
    type: Boolean,
    default: true,
  },
  defaultRow: {
    type: Object,
    default: () => ({}),
  },
  tableHeight: {
    type: String,
    default: '400px'
  }
});

const emit = defineEmits(['update:modelValue', 'row-added', 'row-removed']);

// Gestion de l'édition des cellules
const editingCell = ref(null);

const startEditing = (rowIndex, columnKey) => {
  editingCell.value = { rowIndex, columnKey };
};

const stopEditing = () => {
  editingCell.value = null;
};

// Calculer la hauteur de défilement en fonction de la hauteur du tableau
const scrollY = computed(() => {
  // Convertir la hauteur en nombre (enlever 'px')
  const heightValue = parseInt(props.tableHeight);
  // Réserver de l'espace pour l'en-tête et le padding
  return heightValue - 100;
});

// Transformation des colonnes pour Ant Design avec largeurs fixes
const tableColumns = computed(() => {
  const cols = props.columns.map(col => ({
    key: col.key,
    title: col.label,
    dataIndex: col.key,
    inputType: col.type || 'text',
    placeholder: col.placeholder || '',
    width: col.width || 'auto', // Utiliser la largeur spécifiée ou 'auto'
    ellipsis: true
  }));

  if (props.withActions) {
    cols.push({
      key: 'actions',
      title: '-',
      width: 80,
      align: 'center',
      fixed: 'right' // Fixer la colonne d'actions à droite
    });
  }

  return cols;
});

const removeRow = (index) => {
  confirm_delete(() => {
    const removedRow = props.modelValue[index];
    const newValue = [...props.modelValue];
    newValue.splice(index, 1);

    emit('update:modelValue', newValue);
    emit('row-removed', {row: removedRow, index});
  })
};
</script>
<template>
  <div class="w-full my-4">
    <!-- Conteneur pour le tableau Ant Design avec taille fixe -->
<!--    <div class="bg-white rounded-lg shadow-sm border border-gray-200" :style="{ height: tableHeight }">-->
      <a-table
          :dataSource="modelValue"
          :columns="tableColumns"
          :pagination="false"
          size="middle"
          class="ant-table-custom"
          :scroll="{ y: scrollY }"
      >
        <!-- En-têtes de colonnes personnalisées avec couleur #001c47 -->
        <template #headerCell="{ column }">
          <span class="text-xs !text-center font-medium text-white uppercase tracking-wider">
              {{ column.title }}
          </span>
        </template>

        <!-- Corps du tableau avec slots personnalisés -->
        <template #bodyCell="{ column, record, index }">
          <template v-if="column.key !== 'actions'">
            <slot
                :name="`cell-${column.key}`"
                :row="record"
                :rowIndex="index"
                :column="column"
            >
              <!-- Édition directe dans la cellule (sans input) -->
              <div
                  class="cell-content"
                  @click="startEditing(index, column.key)"
                  :class="{ 'editing': editingCell && editingCell.rowIndex === index && editingCell.columnKey === column.key }"
              >
                <template v-if="editingCell && editingCell.rowIndex === index && editingCell.columnKey === column.key">
                  <a-input
                      v-model:value="record[column.key]"
                      :type="column.inputType || 'text'"
                      @blur="stopEditing"
                      @keyup.enter="stopEditing"
                      autofocus
                      size="small"
                      class="cell-input"
                  />
                </template>
                <template v-else>
                  {{ record[column.key] }}
                </template>
              </div>
            </slot>
          </template>

          <!-- Colonne Actions -->
          <template v-else>
            <a-button
                @click="removeRow(index)"
                type="text"
                danger
                size="small"
                class="flex items-center justify-center"
                title="Supprimer cette ligne"
                :disabled="record.canDelete === false"
            >
              <template #icon>
                <font-awesome-icon icon="fas fa-trash" class="text-sm" />
              </template>
            </a-button>
          </template>
        </template>
      </a-table>
    </div>

    <!-- Compteur de lignes -->
    <div class="mt-2 text-sm text-gray-500 text-right">
      {{ modelValue?.length || 0 }} ligne{{ (modelValue?.length || 0) > 1 ? 's' : '' }}
    </div>
<!--  </div>-->
</template>



<style scoped>
.ant-table-custom :deep(.ant-table-thead > tr > th) {
  background-color: primary !important;
  padding: 12px 16px;
  border-bottom: 1px solid primary;
}

.ant-table-custom :deep(.ant-table-tbody > tr > td) {
  padding: 8px 16px; /* Réduction du padding vertical */
  border-bottom: 1px solid #f0f0f0;
  height: 40px; /* Réduction de la hauteur des lignes */
  vertical-align: middle; /* Centrage vertical du contenu */
}

.ant-table-custom :deep(.ant-table-tbody > tr:hover > td) {
  background-color: #f9fafb;
}

.ant-table-custom :deep(.ant-table) {
  border-radius: 8px;
}

.ant-table-custom :deep(.ant-table-container) {
  border: 1px solid #f0f0f0;
  border-radius: 8px;
}

.ant-table-custom :deep(.ant-table-thead > tr > th:not(:last-child):not(.ant-table-selection-column):not(.ant-table-row-expand-icon-cell):not([colspan])::before) {
  background-color: rgba(255, 255, 255, 0.3);
}

/* Style pour les cellules avec édition directe */
.cell-content {
  width: 100%;
  height: 20% !important;
  display: flex;
  align-items: center;
  min-height: 24px;
  cursor: text;
}

.cell-content.editing {
  padding: 0;
}

.cell-input {
  width: 100%;
  border: 1px solid #d9d9d9;
  border-radius: 4px;
}

.cell-input :deep(.ant-input) {
  padding: 2px 8px;
  height: 28px;
}
</style>

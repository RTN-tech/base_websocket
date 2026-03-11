<template>

<!--	<label for="" class="underline">Pièces jointes</label>-->
<!--	<div v-for="file in combinedFileList" :key="file.name || file" class="flex items-center justify-between gap-x-2">-->
<!--		<span class="text-xs" >-{{ cleanFileName(file.name || file) }}</span>-->
<!--		<span @click="removeFile(file)" type="link" danger class="!text-red-500 hover:cursor-pointer">-->
<!--			<font-awesome-icon icon="fa-solid fa-trash" />-->
<!--		</span>-->
<!--	</div>-->

	<a-upload
        :file-list="fileList"
        accept=".pdf"
        :before-upload="beforeUpload"
        @remove="handleRemove"
        :multiple="true">
        <a-button>
            <div class="flex items-top gap-x-2 text-gray-800 hover:!text-primary">
                <font-awesome-icon icon="fa-solid fa-upload" />
                <span>Choisir un fichier</span>
            </div>
        </a-button>
    </a-upload>

</template>

<script setup>
import { ref, defineEmits, defineProps, watch, onMounted } from 'vue';
import { message } from 'ant-design-vue';

const fileList = ref([]);
const emit = defineEmits(['onChange', 'onChangeUpload']);

const props = defineProps({
  url: {
    type: String,
  },
  data: {
    type: Array,
  },
  fileNamesArray: {
    type: Array,
    default: () => []
  },
  id: {
    type: Number,
  },
  default: {
    type: Number,
  }
});

const fileNamesArray = ref([]);
const combinedFileList = ref([]);

const cleanFileName = (fileName) => {
	return fileName.replace(/^\d+_/, '');
};

const updateCombinedFileList = () => {
  combinedFileList.value = [...fileNamesArray.value, ...fileList.value];
};

watch(() => props.url, (newUrl) => {
  if (newUrl) {
    fileNamesArray.value = newUrl.split(',').map(file => file.trim());
  } else {
    fileNamesArray.value = [];
  }
  updateCombinedFileList();
  emit('onChange', fileNamesArray.value.map(cleanFileName));
}, { immediate: true });

const handleRemove = file => {
  const index = fileList.value.indexOf(file);
  if (index !== -1) {
    fileList.value.splice(index, 1);
  }
  updateCombinedFileList();
  emit('onChangeUpload', fileList.value);
};

const beforeUpload = file => {
  fileList.value = [...fileList.value, file];
  updateCombinedFileList();
  emit('onChangeUpload', fileList.value);
  return false;
};

const removeFile = file => {
  const fileName = file.name || file;
  const indexInFileList = fileList.value.findIndex(f => f.name === fileName);
  const indexInFileNamesArray = fileNamesArray.value.indexOf(fileName);

  if (indexInFileList !== -1) {
    fileList.value.splice(indexInFileList, 1);
  } else if (indexInFileNamesArray !== -1) {
    fileNamesArray.value.splice(indexInFileNamesArray, 1);
  }

  updateCombinedFileList();
  emit('onChange', fileNamesArray.value);
  emit('onChangeUpload', fileList.value);
};

onMounted(updateCombinedFileList);
</script>

<style scoped>
/* Ajoutez des styles personnalisés ici, si nécessaire */
</style>

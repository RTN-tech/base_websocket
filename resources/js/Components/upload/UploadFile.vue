<script setup>
import { ref, watch, computed, onBeforeUnmount } from 'vue'
import {FontAwesomeIcon} from "@fortawesome/vue-fontawesome";

/**
 * PROPS
 */
const props = defineProps({
  modelValue: {
    type: Array,
    default: () => []
  },
  initialImages: {
    type: Array,
    default: () => []
  },
  height: {
    type: String,
    default: '300px'
  }
})

const emit = defineEmits(['update:modelValue'])

/**
 * STATES
 */
const isDragOver = ref(false)
const dragCounter = ref(0)
const images = ref([])

/**
 * INITIALIZE IMAGES
 */
const initializeImages = () => {
  const list = []

  // Static images
  props.initialImages.forEach((url, index) => {
    list.push({
      id: `static-${index}`,
      file: null,
      url,
      name: `Image ${index + 1}`,
      size: 0,
      uploading: false,
      progress: 100,
      error: null
    })
  })

  // Added files
  props.modelValue.forEach((file, index) => {
    list.push({
      id: `file-${Date.now()}-${index}`,
      file,
      url: URL.createObjectURL(file),
      name: file.name,
      size: file.size,
      uploading: false,
      progress: 0,
      error: null
    })
  })

  images.value = list
}

/**
 * FORMAT FILE SIZE
 */
const formatFileSize = (bytes) => {
  if (!bytes) return '—'
  const sizes = ['B', 'KB', 'MB', 'GB']
  const i = Math.floor(Math.log(bytes) / Math.log(1024))
  return Math.round((bytes / Math.pow(1024, i)) * 100) / 100 + ' ' + sizes[i]
}

/**
 * VALIDATION
 */
const validateFile = (file) => {
  // Accepte tous les formats
  return null
}

/**
 * ADD FILES
 */
const addFiles = (files) => {
  const fileArray = Array.from(files)

  fileArray.forEach((file, index) => {
    const error = validateFile(file)
    if (error) {
      console.warn(`File ${file.name}: ${error}`)
      return
    }

    images.value.push({
      id: `file-${Date.now()}-${index}`,
      file,
      url: URL.createObjectURL(file),
      name: file.name,
      size: file.size,
      uploading: false,
      progress: 100,
      error: null
    })
  })

  updateModelValue()
}

/**
 * REMOVE IMAGE
 */
const removeImage = (id) => {
  const index = images.value.findIndex(img => img.id === id)
  if (index !== -1) {
    const img = images.value[index]
    if (img.url.startsWith('blob:')) {
      URL.revokeObjectURL(img.url)
    }
    images.value.splice(index, 1)
    updateModelValue()
  }
}

/**
 * UPDATE v-model
 */
const updateModelValue = () => {
  const files = images.value.filter(img => img.file).map(img => img.file)
  emit('update:modelValue', files)
}

/**
 * DRAG & DROP HANDLERS
 */
const handleDragEnter = (e) => {
  e.preventDefault()
  e.stopPropagation()
  dragCounter.value++
  isDragOver.value = true
}

const handleDragLeave = (e) => {
  e.preventDefault()
  e.stopPropagation()
  dragCounter.value--
  if (dragCounter.value === 0) {
    isDragOver.value = false
  }
}

const handleDragOver = (e) => {
  e.preventDefault()
  e.stopPropagation()
}

const handleDrop = (e) => {
  e.preventDefault()
  e.stopPropagation()
  isDragOver.value = false
  dragCounter.value = 0

  if (e.dataTransfer?.files) {
    addFiles(e.dataTransfer.files)
  }
}

/**
 * FILE INPUT HANDLER
 */
const handleFileSelect = (e) => {
  if (e.target.files) {
    addFiles(e.target.files)
    e.target.value = ''
  }
}

/**
 * TRIGGER FILE INPUT ADD MORE
 */
const fileInputAddMore = ref(null)
const triggerAddMoreInput = () => {
  fileInputAddMore.value?.click()
}

/**
 * GET FILE TYPE & ICON
 */
const getFileType = (fileName) => {
  const ext = fileName.split('.').pop()?.toLowerCase()
  const videoExts = ['mp4', 'avi', 'mov', 'mkv', 'webm']
  const docExts = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt']
  const imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']
  
  if (imageExts.includes(ext)) return 'image'
  if (videoExts.includes(ext)) return 'video'
  if (docExts.includes(ext)) return 'document'
  return 'file'
}

const getDocumentIcon = (fileName) => {
  const ext = fileName.split('.').pop()?.toLowerCase()
  
  const icons = {
    pdf: { color: '#d32f2f', label: 'PDF' },
    doc: { color: '#2196f3', label: 'DOC' },
    docx: { color: '#2196f3', label: 'DOCX' },
    xls: { color: '#f57c00', label: 'XLS' },
    xlsx: { color: '#f57c00', label: 'XLSX' },
    ppt: { color: '#ff6f00', label: 'PPT' },
    pptx: { color: '#ff6f00', label: 'PPTX' },
    txt: { color: '#616161', label: 'TXT' },
    mp3: { color: '#9c27b0', label: 'MP3' },
    zip: { color: '#795548', label: 'ZIP' },
    rar: { color: '#795548', label: 'RAR' }
  }
  
  return icons[ext] || { color: '#9e9e9e', label: ext?.toUpperCase() || 'FILE' }
}

/**
 * COMPUTED
 */
const canAddMore = computed(() => true)

/**
 * WATCH
 */
watch(() => props.modelValue, initializeImages, { immediate: true })

/**
 * CLEANUP
 */
onBeforeUnmount(() => {
  images.value.forEach(img => {
    if (img.url.startsWith('blob:')) {
      URL.revokeObjectURL(img.url)
    }
  })
})
</script>

<template>
  <div class="w-full h-96">
    <!-- Images Grid -->

    <div
      v-if="images.length > 0"
      class="bg-gray-100 border p-6 rounded-lg grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-8 gap-3 h-full overflow-y-auto"
    >
      <div
        v-for="(image, index) in images"
        :key="image.id"
        class="relative group bg-gray-100 rounded-xl hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-200 hover:border-primary aspect-square flex items-center justify-center"
        :style="`animation: slideInUp 0.5s ease-out ${index * 0.1}s both`"
      >
        <!-- Image Preview -->
        <img
          v-if="getFileType(image.name) === 'image'"
          :src="image.url"
          :alt="image.name"
          class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
          loading="lazy"
        />
        
        <!-- Video Preview (Thumbnail) -->
        <video
          v-else-if="getFileType(image.name) === 'video'"
          :src="image.url"
          class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
        />
        
        <!-- Document/File Icon -->
        <div
          v-else
          class="flex items-center justify-center w-full h-full"
          :style="{ backgroundColor: getDocumentIcon(image.name).color + '1a' }"
        >
          <!-- PDF Icon -->
          <svg
            v-if="image.name.endsWith('.pdf')"
            class="w-40 h-40"
            viewBox="0 0 64 80"
            xmlns="http://www.w3.org/2000/svg"
          >
            <!-- Main document body -->
            <path d="M10 10 L10 70 Q10 75 15 75 L55 75 Q60 75 60 70 L60 20 L45 5 Q42 2 38 5 L38 20 Q38 22 36 22 L12 22 Q10 22 10 24 L10 10" fill="#d32f2f" />
            <!-- Fold corner -->
            <polygon points="38,5 38,20 53,20" fill="#b71c1c" />
            <!-- PDF Badge -->
            <rect x="15" y="35" width="30" height="15" rx="2" fill="white" />
            <text x="30" y="46" font-size="11" font-weight="bold" fill="#d32f2f" text-anchor="middle">PDF</text>
            <!-- Decorative lines -->
            <line x1="16" y1="57" x2="48" y2="57" stroke="#fff" stroke-width="1" />
            <line x1="16" y1="62" x2="48" y2="62" stroke="#fff" stroke-width="1" />
            <line x1="16" y1="67" x2="40" y2="67" stroke="#fff" stroke-width="1" />
          </svg>
          
          <!-- Word (DOCX) Icon -->
          <svg
            v-else-if="['docx', 'doc'].some(ext => image.name.endsWith('.' + ext))"
            class="w-40 h-40"
            viewBox="0 0 64 80"
            xmlns="http://www.w3.org/2000/svg"
          >
            <!-- Main document -->
            <path d="M10 10 L10 70 Q10 75 15 75 L55 75 Q60 75 60 70 L60 20 L45 5 Q42 2 38 5 L38 20 Q38 22 36 22 L12 22 Q10 22 10 24 L10 10" fill="#2196f3" />
            <!-- Fold corner -->
            <polygon points="38,5 38,20 53,20" fill="#1565c0" />
            <!-- W Letter for Word -->
            <text x="30" y="50" font-size="20" font-weight="bold" fill="white" text-anchor="middle" font-family="Arial">W</text>
            <!-- Decorative lines -->
            <line x1="16" y1="57" x2="48" y2="57" stroke="#fff" stroke-width="1" opacity="0.7" />
            <line x1="16" y1="62" x2="48" y2="62" stroke="#fff" stroke-width="1" opacity="0.7" />
          </svg>
          
          <!-- Excel (XLSX) Icon -->
          <svg
            v-else-if="['xlsx', 'xls'].some(ext => image.name.endsWith('.' + ext))"
            class="w-40 h-40"
            viewBox="0 0 64 80"
            xmlns="http://www.w3.org/2000/svg"
          >
            <!-- Main document -->
            <path d="M10 10 L10 70 Q10 75 15 75 L55 75 Q60 75 60 70 L60 20 L45 5 Q42 2 38 5 L38 20 Q38 22 36 22 L12 22 Q10 22 10 24 L10 10" fill="#f57c00" />
            <!-- Fold corner -->
            <polygon points="38,5 38,20 53,20" fill="#e65100" />
            <!-- Grid pattern for Excel -->
            <g stroke="white" stroke-width="1" opacity="0.8">
              <line x1="20" y1="35" x2="44" y2="35" />
              <line x1="20" y1="43" x2="44" y2="43" />
              <line x1="20" y1="51" x2="44" y2="51" />
              <line x1="28" y1="35" x2="28" y2="51" />
              <line x1="36" y1="35" x2="36" y2="51" />
            </g>
            <!-- Decorative lines -->
            <line x1="16" y1="62" x2="48" y2="62" stroke="#fff" stroke-width="1" opacity="0.7" />
          </svg>
          
          <!-- PowerPoint (PPTX) Icon -->
          <svg
            v-else-if="['pptx', 'ppt'].some(ext => image.name.endsWith('.' + ext))"
            class="w-40 h-40"
            viewBox="0 0 64 80"
            xmlns="http://www.w3.org/2000/svg"
          >
            <!-- Main document -->
            <path d="M10 10 L10 70 Q10 75 15 75 L55 75 Q60 75 60 70 L60 20 L45 5 Q42 2 38 5 L38 20 Q38 22 36 22 L12 22 Q10 22 10 24 L10 10" fill="#ff6f00" />
            <!-- Fold corner -->
            <polygon points="38,5 38,20 53,20" fill="#e65100" />
            <!-- P Letter -->
            <text x="30" y="50" font-size="20" font-weight="bold" fill="white" text-anchor="middle" font-family="Arial">P</text>
            <!-- Decorative lines -->
            <line x1="16" y1="58" x2="48" y2="58" stroke="#fff" stroke-width="1" opacity="0.7" />
            <line x1="16" y1="63" x2="48" y2="63" stroke="#fff" stroke-width="1" opacity="0.7" />
          </svg>
          
          <!-- Default Document Icon -->
          <svg
            v-else
            class="w-40 h-40"
            viewBox="0 0 64 80"
            xmlns="http://www.w3.org/2000/svg"
          >
            <!-- Main document -->
            <path d="M10 10 L10 70 Q10 75 15 75 L55 75 Q60 75 60 70 L60 20 L45 5 Q42 2 38 5 L38 20 Q38 22 36 22 L12 22 Q10 22 10 24 L10 10" :fill="getDocumentIcon(image.name).color" />
            <!-- Fold corner -->
            <polygon points="38,5 38,20 53,20" :fill="getDocumentIcon(image.name).color" opacity="0.75" />
            <!-- File type badge -->
            <rect x="16" y="35" width="28" height="16" rx="2" fill="white" />
            <text x="30" y="48" font-size="10" font-weight="bold" :fill="getDocumentIcon(image.name).color" text-anchor="middle">
              {{ getDocumentIcon(image.name).label }}
            </text>
            <!-- Decorative lines -->
            <line x1="16" y1="60" x2="48" y2="60" stroke="#fff" stroke-width="1" opacity="0.7" />
            <line x1="16" y1="65" x2="48" y2="65" stroke="#fff" stroke-width="1" opacity="0.7" />
          </svg>
        </div>

        <!-- Overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300">
          <!-- Remove Button -->
          <button
            @click="removeImage(image.id)"
            class="absolute top-3 right-3 w-8 h-8 bg-red-500 hover:bg-red-600/85 text-white rounded-full flex items-center justify-center transition-all duration-200 hover:scale-110 shadow-lg"
          >
            <font-awesome-icon icon="trash" class="w-4 h-4" />
          </button>

          <!-- Image Number Badge -->
          <div class="absolute top-3 left-3 bg-blue-600 text-white text-sm px-3 py-1 rounded-full font-medium shadow-lg">
            #{{ index + 1 }}
          </div>
        </div>

        <!-- Upload Progress Overlay -->
        <div
          v-if="image.uploading"
          class="absolute inset-0 bg-black/80 flex flex-col items-center justify-center"
        >
          <div class="text-center text-white">
            <div class="relative w-20 h-20 mb-4">
              <div class="absolute inset-0 border-4 border-white/20 rounded-full" />
              <div class="absolute inset-0 border-4 border-transparent border-t-white rounded-full animate-spin" />
              <div class="absolute inset-2 bg-white/20 rounded-full animate-pulse" />
              <div class="absolute inset-0 flex items-center justify-center">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                </svg>
              </div>
            </div>

            <div class="space-y-2">
              <p class="text-xl font-bold">{{ image.progress }}%</p>
              <div class="w-32 bg-white/20 rounded-full h-2 overflow-hidden">
                <div
                  class="h-full bg-white rounded-full transition-all duration-300 ease-out"
                  :style="{ width: `${image.progress}%` }"
                />
              </div>
              <p class="text-sm opacity-90 animate-pulse">Upload en cours...</p>
            </div>

            <div class="absolute inset-0 overflow-hidden pointer-events-none">
              <div
                v-for="i in 6"
                :key="i"
                class="absolute w-1 h-1 bg-white/60 rounded-full"
                :style="{
                  left: `${20 + (i * 12)}%`,
                  top: `${30 + (i % 2 * 20)}%`,
                  animationDelay: `${i * 0.2}s`,
                  animationDuration: `${1 + (i * 0.1)}s`
                }"
              />
            </div>
          </div>
        </div>

        <!-- Error State Overlay -->
        <div
          v-if="image.error"
          class="absolute inset-0 bg-red-500/90 flex items-center justify-center"
        >
          <div class="text-center text-white p-4">
            <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.99-.833-2.75 0L4.982 14.5c-.77.833.192 2.5 1.732 2.5z" />
            </svg>
            <p class="text-sm font-medium">Erreur d'upload</p>
            <p class="text-xs opacity-80 mt-1">{{ image.error }}</p>
          </div>
        </div>
      </div>

      <!-- Add More Card -->
      <div
        v-if="canAddMore"
        class="relative group bg-gradient-to-br p-2 aspect-square from-gray-50 to-gray-100 rounded-xl border-2 border-dashed border-gray-300 group-hover:border-primary group-hover:from-green-50 group-hover:to-green-100 transition-all duration-300 cursor-pointer overflow-hidden"
        @click="triggerAddMoreInput"
        @dragenter="handleDragEnter"
        @dragleave="handleDragLeave"
        @dragover="handleDragOver"
        @drop="handleDrop"
        :style="`animation: slideInUp 0.5s ease-out ${images.length * 0.1}s both`"
      >
        <input
          ref="fileInputAddMore"
          type="file"
          multiple
          @change="handleFileSelect"
          style="display: none"
        />

        <div
          class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -skew-x-12 transition-all duration-700 pointer-events-none"
          :class="isDragOver ? 'animate-pulse' : 'opacity-0 group-hover:opacity-100 group-hover:translate-x-full'"
          style="transform: translateX(-100%)"
        />

        <div class="text-center relative z-10 pointer-events-none h-full flex flex-col items-center justify-center">
          <div class="relative w-8 h-8 flex items-center justify-center mx-auto mb-4">
            <div
              class="absolute inset-0 border-2 rounded-full transition-all duration-300"
              :class="isDragOver ? 'border-blue-400 animate-spin' : 'border-gray-400 group-hover:border-primary'"
            />
            <svg
              class="w-6 h-6 transition-all duration-300"
              :class="isDragOver ? 'text-blue-500' : 'text-gray-400 group-hover:text-primary'"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
            </svg>
          </div>

          <h3
            class="text-base font-semibold transition-all duration-300 mb-1"
            :class="isDragOver ? 'text-blue-600' : 'text-gray-600 group-hover:text-primary'"
          >
            {{ isDragOver ? 'Déposez ici' : 'Ajouter plus' }}
          </h3>

          <div class="text-center">
            <span class="text-xs text-gray-500 group-hover:text-primary transition-colors duration-300">
              Cliquez ou glissez-déposez
            </span>

            <span class="ant-upload-hint text-xs text-gray-500">PDF, DOCX, JPG, XLSX, MP4, MP3 acceptés</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Initial Upload Area -->
    <div
      v-if="images.length === 0"
      class="relative group h-full"
      @dragenter="handleDragEnter"
      @dragleave="handleDragLeave"
      @dragover="handleDragOver"
      @drop="handleDrop"
    >
      <input
        type="file"
        multiple
        @change="handleFileSelect"
        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
      />

      <div
        class="relative w-full h-full flex flex-col items-center justify-center p-12 text-center rounded-xl border-2 border-dashed group-hover:border-primary transition-all duration-300 ease-in-out cursor-pointer overflow-hidden"
        :class="isDragOver
          ? 'border-blue-400 bg-blue-50 shadow-lg scale-105'
          : 'border-gray-300 bg-gray-50 group-hover:bg-green-50'
        "
      >
        <div
          class="absolute inset-0 bg-gray-100 transition-all duration-700"
          :class="isDragOver ? 'animate-pulse' : 'opacity-0 group-hover:opacity-100 group-hover:translate-x-full'"
          style="transform: translateX(-100%)"
        />

        <div class="relative z-10">
          <div class="relative w-24 h-24 flex items-center justify-center mx-auto mb-8">
            <div
              class="absolute inset-0 border-2 rounded-full transition-all duration-300"
              :class="isDragOver ? 'border-blue-400' : 'border-gray-300 group-hover:border-primary'"
            />
            <svg
              class="w-12 h-12 transition-all duration-300"
              :class="isDragOver ? 'text-blue-500' : 'text-gray-400 group-hover:text-primary'"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
            </svg>
          </div>

          <h3
            class="text-2xl xl:text-3xl font-bold transition-all duration-300 mb-4"
            :class="isDragOver ? 'text-blue-600' : 'text-gray-700 group-hover:text-primary'"
          >
            {{ isDragOver ? 'Déposez vos images ici' : 'Glissez vos images ici' }}
          </h3>
          <p class="text-gray-500 text-lg mb-2">
            ou cliquez pour sélectionner
          </p>
          <p class="text-xs text-gray-400 inline-block">PDF, DOCX, JPG, XLSX, MP4, MP3 acceptés</p>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
@keyframes slideInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>

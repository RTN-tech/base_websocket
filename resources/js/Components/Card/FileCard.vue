<script setup>
import { computed, ref } from 'vue';
import { message } from 'ant-design-vue';
import MenuDropdown from '../Dropdown/MenuDropdown.vue';
import FileActionMenuContent from '../Dropdown/FileActionMenuContent.vue';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';

const props = defineProps({
  item: Object,
  isSelected: Boolean,
  canPaste: Boolean,
  isPublicContext: {
    type: Boolean,
    default: false
  }
});

const emit = defineEmits(['open', 'toggle-select', 'show-details', 'open-folder', 'new-folder', 'rename', 'delete', 'download', 'archive', 'copy', 'paste', 'organize-move', 'share', 'share-group', 'share-public', 'info-properties', 'info-history', 'info-share', 'info-permissions', 'move-to']);

const isDragOver = ref(false);

const handleCardClick = (event) => {
  // Empêche le clic de se propager au fond de la page
  event.stopPropagation();
  
  // On n'ignore le clic QUE si c'est précisément sur le bouton des 3 points
  const isMenuClick = event.target.closest('.js-menu-dropdown');
  
  if (isMenuClick) {
    return;
  }

  if (props.isPublicContext) {
    handleOpen();
    return;
  }
  
  emit('toggle-select', props.item.id);
};

const handleOpen = () => {
  showDropdown.value = false;
  if (props.item.type === 'dossier' || props.item.type === 'folder') {
    emit('open-folder', props.item);
  } else {
    emit('open', props.item);
  }
};

const handleDoubleClick = () => {
  handleOpen();
};

const handleDragStart = (e) => {
  if (props.isPublicContext) return;
  
  const dragData = {
    id: props.item.id,
    source: { id: props.item.id, name: props.item.name, type: props.item.type }
  };
  
  e.dataTransfer.effectAllowed = 'move';
  e.dataTransfer.setData('application/json', JSON.stringify(dragData));
  
  // Optionnel: ajouter une classe de drag pour le style
  e.target.classList.add('opacity-50');
};

const handleDragEnd = (e) => {
  e.target.classList.remove('opacity-50');
};

const handleDragOver = (e) => {
  if (props.isPublicContext) return;
  if (props.item.type !== 'folder' && props.item.type !== 'dossier') return;
  
  e.preventDefault();
  e.dataTransfer.dropEffect = 'move';
  isDragOver.value = true;
};

const handleDragLeave = () => {
  isDragOver.value = false;
};

const handleDrop = (e) => {
  if (props.isPublicContext) return;
  if (props.item.type !== 'folder' && props.item.type !== 'dossier') return;
  
  e.preventDefault();
  e.stopPropagation(); // Évite de déclencher le drop de l'espace vide
  isDragOver.value = false;
  
  try {
    const data = JSON.parse(e.dataTransfer.getData('application/json'));
    const sourceId = data.source?.id || data.id;
    
    // Éviter de se dropper sur soi-même
    if (sourceId === props.item.id) return;
    
    emit('move-to', {
      source_id: sourceId,
      target_id: props.item.id
    });
  } catch (err) {
    console.error('Erreur lors du drop:', err);
  }
};

const showDropdown = ref(false);

const getInfoLabel = () => {
  const typeLabels = {
    'folder': 'Informations sur le dossier',
    'pdf': 'Informations sur le PDF',
    'docx': 'Informations sur le document',
    'xlsx': 'Informations sur le tableau',
    'pptx': 'Informations sur la présentation',
    'txt': 'Informations sur le fichier'
  };
  return typeLabels[props.item.type] || 'Informations';
};

const handleDownload = () => {
  showDropdown.value = false;
  if (props.isPublicContext) {
    emit('download', props.item);
    return;
  }
  if (props.item.url) {
    window.location.href = props.item.url;
  } else {
    emit('download', props.item);
  }
};

const handleRename = () => {
  showDropdown.value = false;
  emit('rename', props.item);
};

const handleShareUser = () => {
  showDropdown.value = false;
  emit('share', props.item);
};

const handleShareGroup = () => {
  showDropdown.value = false;
  emit('share-group', props.item);
};

const handleSharePublic = () => {
  showDropdown.value = false;
  emit('share-public', props.item);
};

const handleMove = () => {
  showDropdown.value = false;
  emit('organize-move', props.item);
};

const handleCopy = () => {
  showDropdown.value = false;
  emit('copy', props.item);
};

const handlePaste = () => {
  showDropdown.value = false;
  if (props.item.type === 'folder' || props.item.type === 'dossier') {
    emit('paste', props.item.id);
  } else {
    emit('paste');
  }
};

const handleNewFolder = () => {
  showDropdown.value = false;
  emit('new-folder', props.item);
};

const handleArchive = () => {
  showDropdown.value = false;
  emit('archive', props.item);
};

const handleInfoProperties = () => {
  showDropdown.value = false;
  emit('info-properties', props.item);
};

const handleInfoHistory = () => {
  showDropdown.value = false;
  emit('info-history', props.item);
};

const handleInfoShare = () => {
  showDropdown.value = false;
  emit('info-share', props.item);
};

const handleInfoPermissions = () => {
  showDropdown.value = false;
  emit('info-permissions', props.item);
};

const handleDelete = () => {
  showDropdown.value = false;
  emit('delete', props.item);
};

const canDownloadPublic = computed(() => {
    return props.item.public_permissions?.includes('telecharger');
});

const isImage = computed(() => {
  if (!props.item || props.item.type === 'folder' || props.item.type === 'dossier') return false;
  const mime = props.item.mime_type || '';
  if (mime.startsWith('image/')) return true;
  
  const extensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
  const name = props.item.name || '';
  return extensions.some(ext => name.toLowerCase().endsWith('.' + ext));
});

const typeConfig = computed(() => {
  const name = props.item.name?.toLowerCase() || '';
  const ext = name.split('.').pop();
  const type = props.item.type?.toLowerCase();
  const mime = props.item.mime_type || '';

  const config = {
    // Bureautique
    pdf: { icon: 'fa-solid fa-file-pdf', bgColor: 'bg-red-50', hoverBg: 'group-hover:bg-red-100', iconColor: 'text-red-500' },
    docx: { icon: 'fa-solid fa-file-word', bgColor: 'bg-blue-50', hoverBg: 'group-hover:bg-blue-100', iconColor: 'text-blue-500' },
    doc: { icon: 'fa-solid fa-file-word', bgColor: 'bg-blue-50', hoverBg: 'group-hover:bg-blue-100', iconColor: 'text-blue-500' },
    xlsx: { icon: 'fa-solid fa-file-excel', bgColor: 'bg-green-50', hoverBg: 'group-hover:bg-green-100', iconColor: 'text-green-500' },
    xls: { icon: 'fa-solid fa-file-excel', bgColor: 'bg-green-50', hoverBg: 'group-hover:bg-green-100', iconColor: 'text-green-500' },
    csv: { icon: 'fa-solid fa-file-csv', bgColor: 'bg-emerald-50', hoverBg: 'group-hover:bg-emerald-100', iconColor: 'text-emerald-600' },
    pptx: { icon: 'fa-solid fa-file-powerpoint', bgColor: 'bg-orange-50', hoverBg: 'group-hover:bg-orange-100', iconColor: 'text-orange-500' },
    ppt: { icon: 'fa-solid fa-file-powerpoint', bgColor: 'bg-orange-50', hoverBg: 'group-hover:bg-orange-100', iconColor: 'text-orange-500' },
    txt: { icon: 'fa-solid fa-file-lines', bgColor: 'bg-slate-50', hoverBg: 'group-hover:bg-slate-100', iconColor: 'text-slate-500' },
    rtf: { icon: 'fa-solid fa-file-lines', bgColor: 'bg-slate-50', hoverBg: 'group-hover:bg-slate-100', iconColor: 'text-slate-500' },
    
    // Archives
    zip: { icon: 'fa-solid fa-file-zipper', bgColor: 'bg-purple-50', hoverBg: 'group-hover:bg-purple-100', iconColor: 'text-purple-500' },
    rar: { icon: 'fa-solid fa-file-zipper', bgColor: 'bg-purple-50', hoverBg: 'group-hover:bg-purple-100', iconColor: 'text-purple-500' },
    '7z': { icon: 'fa-solid fa-file-zipper', bgColor: 'bg-purple-50', hoverBg: 'group-hover:bg-purple-100', iconColor: 'text-purple-500' },
    tar: { icon: 'fa-solid fa-file-zipper', bgColor: 'bg-purple-50', hoverBg: 'group-hover:bg-purple-100', iconColor: 'text-purple-500' },
    
    // Développement
    sql: { icon: 'fa-solid fa-database', bgColor: 'bg-amber-50', hoverBg: 'group-hover:bg-amber-100', iconColor: 'text-amber-600' },
    html: { icon: 'fa-solid fa-file-code', bgColor: 'bg-orange-50', hoverBg: 'group-hover:bg-orange-100', iconColor: 'text-orange-600' },
    css: { icon: 'fa-solid fa-file-code', bgColor: 'bg-blue-50', hoverBg: 'group-hover:bg-blue-100', iconColor: 'text-blue-600' },
    js: { icon: 'fa-solid fa-file-code', bgColor: 'bg-yellow-50', hoverBg: 'group-hover:bg-yellow-100', iconColor: 'text-yellow-600' },
    php: { icon: 'fa-solid fa-file-code', bgColor: 'bg-indigo-50', hoverBg: 'group-hover:bg-indigo-100', iconColor: 'text-indigo-600' },
    json: { icon: 'fa-solid fa-file-code', bgColor: 'bg-stone-50', hoverBg: 'group-hover:bg-stone-100', iconColor: 'text-stone-600' },
    
    // Multimédia
    image: { icon: 'fa-solid fa-file-image', bgColor: 'bg-pink-50', hoverBg: 'group-hover:bg-pink-100', iconColor: 'text-pink-500' },
    video: { icon: 'fa-solid fa-file-video', bgColor: 'bg-indigo-50', hoverBg: 'group-hover:bg-indigo-100', iconColor: 'text-indigo-500' },
    audio: { icon: 'fa-solid fa-file-audio', bgColor: 'bg-cyan-50', hoverBg: 'group-hover:bg-cyan-100', iconColor: 'text-cyan-500' },
    
    // Dossiers
    folder: { icon: 'fa-solid fa-folder', bgColor: 'bg-amber-50', hoverBg: 'group-hover:bg-amber-100', iconColor: 'text-amber-600' },
    dossier: { icon: 'fa-solid fa-folder', bgColor: 'bg-amber-50', hoverBg: 'group-hover:bg-amber-100', iconColor: 'text-amber-600' },
    
    // Autres
    exe: { icon: 'fa-solid fa-gear', bgColor: 'bg-zinc-100', hoverBg: 'group-hover:bg-zinc-200', iconColor: 'text-zinc-600' },
    unknown: { icon: 'fa-solid fa-file', bgColor: 'bg-gray-50', hoverBg: 'group-hover:bg-gray-100', iconColor: 'text-gray-500' }
  };

  if (isImage.value) return config.image;
  if (type === 'folder' || type === 'dossier') return config.folder;

  // Priorité 1: Détection par Mime Type (Très robuste)
  if (mime.startsWith('image/')) return config.image;
  
  if (mime.startsWith('video/') || 
      mime.includes('matroska') || 
      mime.includes('mkv')) return config.video;
      
  if (mime.startsWith('audio/') || 
      (mime === 'video/mpeg' && ext === 'mp3') || 
      mime.includes('mpegurl')) return config.audio;

  if (mime.includes('pdf')) return config.pdf;
  if (mime.includes('word') || mime.includes('officedocument.wordprocessingml') || mime.includes('msword')) return config.docx;
  if (mime.includes('excel') || mime.includes('officedocument.spreadsheetml') || mime.includes('csv') || mime.includes('ms-excel')) return config.xlsx;
  if (mime.includes('powerpoint') || mime.includes('officedocument.presentationml') || mime.includes('ms-powerpoint')) return config.pptx;
  if (mime.includes('zip') || mime.includes('rar') || mime.includes('archive') || mime.includes('compressed') || mime.includes('7z')) return config.zip;
  if (mime.includes('sql') || mime.includes('database') || ext === 'sql') return config.sql;
  if (mime.includes('text/plain')) return config.txt;
  if (mime.includes('javascript') || mime.includes('json') || mime.includes('html') || mime.includes('css') || mime.includes('php') || mime.includes('code')) return config.js;

  // Priorité 2: Extension (pour les fichiers sans mime_type précis ou octet-stream)
  const videoExtensions = ['mp4', 'avi', 'mkv', 'mov', 'wmv', 'flv', 'webm', 'mpeg', 'mpg', 'm4v', '3gp'];
  const audioExtensions = ['mp3', 'wav', 'flac', 'aac', 'ogg', 'm4a', 'wma', 'mid'];
  const archiveExtensions = ['zip', 'rar', '7z', 'tar', 'gz', 'bz2'];

  if (videoExtensions.includes(ext)) return config.video;
  if (audioExtensions.includes(ext)) return config.audio;
  if (archiveExtensions.includes(ext)) return config.zip;

  if (config[ext]) return config[ext];

  // Priorité 3: Type général de la base
  return config[type] || config.unknown;
});

const badgeClass = computed(() => typeConfig.value.badge);
const fileIcon = computed(() => typeConfig.value.icon);
const contentBgClass = computed(() => typeConfig.value.bgColor);
const contentHoverClass = computed(() => typeConfig.value.hoverBg);
const iconColorClass = computed(() => typeConfig.value.iconColor);

// Gestionnaire d'action générique pour le menu contextuel
const handleMenuAction = (action) => {
  switch(action) {
    case 'open': handleOpen(); break;
    case 'download': handleDownload(); break;
    case 'new-folder': handleNewFolder(); break;
    case 'rename': handleRename(); break;
    case 'share-user': handleShareUser(); break;
    case 'share-group': handleShareGroup(); break;
    case 'share-public': handleSharePublic(); break;
    case 'organize-move': handleMove(); break;
    case 'copy': handleCopy(); break;
    case 'paste': handlePaste(); break;
    case 'archive': handleArchive(); break;
    case 'info-properties': handleInfoProperties(); break;
    case 'info-history': handleInfoHistory(); break;
    case 'info-share': handleInfoShare(); break;
    case 'info-permissions': handleInfoPermissions(); break;
    case 'delete': handleDelete(); break;
  }
};
</script>

<template>
  <a-dropdown :trigger="['contextmenu']">
    <div
        class="group relative cursor-pointer overflow-hidden rounded-lg border border-gray-200 bg-white transition-all
           hover:border-green-500 hover:shadow-md file-card-item"
        :class="{
          'border-2 border-green-600 bg-green-50 shadow-lg': isSelected,
          'ring-2 ring-primary ring-offset-2': isDragOver
        }"
        @click="handleCardClick"
        @dblclick="handleDoubleClick"
        :draggable="!isPublicContext"
        @dragstart="handleDragStart"
        @dragend="handleDragEnd"
        @dragover="handleDragOver"
        @dragleave="handleDragLeave"
        @drop="handleDrop"
    >
       <div :class="['absolute top-2 left-2 px-1.5 py-1 rounded text-[10px] font-bold text-white uppercase z-10 ', badgeClass || 'bg-gray-800/70']">
         {{ (item.type === 'folder' || item.type === 'dossier') ? 'Dossier' : item.type }}
       </div>

      <div v-if="isSelected && !isPublicContext" class="absolute top-2 right-2 w-5 h-5 bg-green-600 rounded-full flex items-center justify-center z-10 border-2 border-white">
        <font-awesome-icon icon="fa-solid fa-check" class="!font-semibold text-white text-xs"/>
      </div>

      <MenuDropdown
          :item="item"
          :fileIcon="fileIcon"
          :showDropdown="showDropdown"
          :getInfoLabel="getInfoLabel"
          :canPaste="canPaste"
          :isPublicContext="isPublicContext"
          @open="handleOpen"
          @download="handleDownload"
          @rename="handleRename"
          @share-user="handleShareUser"
          @share-group="handleShareGroup"
          @share-public="handleSharePublic"
          @organize-move="handleMove"
          @copy="handleCopy"
          @paste="handlePaste"
          @new-folder="handleNewFolder"
          @archive="handleArchive"
          @info-properties="handleInfoProperties"
          @info-history="handleInfoHistory"
          @info-share="handleInfoShare"
          @info-permissions="handleInfoPermissions"
          @delete="handleDelete"
          @update:showDropdown="showDropdown = $event"
      />

      <div :class="['h-32 flex items-center justify-center rounded-t-lg transition-colors overflow-hidden relative', contentBgClass, contentHoverClass]">
        <template v-if="isImage">
          <img :src="item.view_url || item.url" class="w-full h-full object-cover" />
          <div class="absolute bottom-2 right-2 w-6 h-6 bg-white/80 backdrop-blur-sm rounded-full flex items-center justify-center shadow-sm">
            <font-awesome-icon icon="fa-solid fa-image" class="text-[10px] text-pink-500" />
          </div>
        </template>
        <font-awesome-icon v-else :icon="fileIcon" :class="['w-16 h-16', iconColorClass]" />
      </div>

      <div class="p-4 border-t border-gray-50">
        <h3 class="font-semibold text-sm text-gray-800 truncate mb-1">{{ item.name }}</h3>
        <p class="text-[11px] text-gray-500 leading-relaxed overflow-hidden" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
          {{ item.description }}
        </p>
      </div>
    </div>

    <template #overlay>
      <FileActionMenuContent
          :item="item"
          :fileIcon="fileIcon"
          :getInfoLabel="getInfoLabel"
          :canPaste="canPaste"
          :isPublicContext="isPublicContext"
          @open="handleMenuAction('open')"
          @download="handleMenuAction('download')"
          @new-folder="handleMenuAction('new-folder')"
          @rename="handleMenuAction('rename')"
          @share-user="handleMenuAction('share-user')"
          @share-group="handleMenuAction('share-group')"
          @share-public="handleMenuAction('share-public')"
          @organize-move="handleMenuAction('organize-move')"
          @copy="handleMenuAction('copy')"
          @paste="handleMenuAction('paste')"
          @archive="handleMenuAction('archive')"
          @info-properties="handleMenuAction('info-properties')"
          @info-history="handleMenuAction('info-history')"
          @info-share="handleMenuAction('info-share')"
          @info-permissions="handleMenuAction('info-permissions')"
          @delete="handleMenuAction('delete')"
      />
    </template>
  </a-dropdown>
</template>

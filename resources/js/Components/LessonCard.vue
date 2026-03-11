<script setup>
import { computed } from 'vue';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { faPlayCircle } from '@fortawesome/free-solid-svg-icons';

const props = defineProps({
  lesson: {
    type: Object,
    required: true
  },
  isSelected: {
    type: Boolean,
    default: false
  }
});

const emit = defineEmits(['select']);

const hasImage = computed(() => {
  return props.lesson.image && props.lesson.image.trim() !== '';
});
</script>

<template>
  <div 
    @click="emit('select')"
    class="group p-5 !rounded-md cursor-pointer transition-all border-2"
    :class="isSelected
      ? 'bg-gradient-to-r from-emerald-50 to-teal-50 border-emerald-300 shadow-lg'
      : 'border-transparent hover:bg-slate-50 hover:border-emerald-300 shadow-sm'">
    
    <div class="flex justify-between items-start mb-3">
      <!-- Icon/Image Section -->
      <div class="flex items-center gap-3 flex-1">
        <div class="w-10 h-10 rounded-lg flex items-center justify-center transition-all overflow-hidden flex-shrink-0"
             :class="isSelected
               ? 'bg-primary text-white'
               : 'bg-slate-100 text-slate-400 group-hover:bg-slate-200'">
          <img v-if="hasImage" :src="lesson.image" :alt="lesson.title" class="w-full h-full object-cover" />
          <font-awesome-icon v-else icon="play-circle" class="text-lg"/>
        </div>
        
        <!-- Lesson Info -->
        <div class="flex-1">
          <h4 class="font-bold text-[16px] text-slate-800 mb-1">{{ lesson.title }}</h4>
          <p class="text-xs text-slate-500 leading-relaxed">{{ lesson.description }}</p>
        </div>
      </div>

      <!-- Duration Badge -->
      <span class="text-xs font-bold px-3 py-1 rounded-full transition-all whitespace-nowrap"
            :class="isSelected
              ? 'bg-emerald-200 text-emerald-700'
              : 'bg-white text-slate-400'">
        {{ lesson.duration }}
      </span>
    </div>

    <!-- Metadata Tags -->
    <div class="flex items-center gap-2 flex-wrap">
      <span class="text-xs bg-white border border-slate-200 px-2 py-2 rounded-md text-slate-500 font-semibold uppercase">
        <font-awesome-icon icon="file-alt" class="text-teal-500 mr-1"/> {{ lesson.resources.length }} Ressources
      </span>
      <span class="text-xs bg-white border border-slate-200 px-2 py-2 rounded-md text-slate-500 font-semibold uppercase">
        <font-awesome-icon icon="question" class="text-orange-500 mr-1"/> {{ lesson.questions.length }} Questions
      </span>
      <span class="text-xs bg-white border border-slate-200 px-2 py-2 rounded-md text-teal-600 font-semibold uppercase">
        {{ lesson.category }}
      </span>
    </div>
  </div>
</template>

<style scoped>
/* Smooth transitions */
* {
  @apply transition-all duration-300;
}
</style>

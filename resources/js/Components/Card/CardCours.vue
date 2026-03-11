<template>
  <div class="group relative overflow-hidden rounded-2xl bg-white shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-3">
    <!-- Image Container -->
    <div class="relative h-64 overflow-hidden bg-gradient-to-br from-gray-200 to-gray-300">
      <img
        :src="image"
        :alt="title"
        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
      />
      <!-- Overlay -->
      <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
    </div>

    <!-- Content Container -->
    <div class="p-6">
      <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2">{{ title }}</h3>
      <p class="text-sm text-gray-600 mb-4 leading-relaxed line-clamp-3">{{ description }}</p>

      <!-- Action Link -->
      <a
        :href="link"
        class="inline-flex items-center gap-2 text-[#FF5722] text-xs font-bold uppercase transition-all duration-300 hover:gap-3 group/link"
      >
        <span>{{ actionText }}</span>
        <font-awesome-icon
          icon="fa-solid fa-arrow-right"
          class="group-hover/link:translate-x-1 transition-transform duration-300"
        />
      </a>
    </div>

    <!-- Shine Effect -->
    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent opacity-0 group-hover:opacity-100 transform -skew-x-12 translate-x-full group-hover:translate-x-0 transition-all duration-700 pointer-events-none"></div>
  </div>
</template>

<script setup>
defineProps({
  image: {
    type: String,
    required: true,
  },
  title: {
    type: String,
    required: true,
  },
  description: {
    type: String,
    required: true,
  },
  link: {
    type: String,
    default: '#',
  },
  actionText: {
    type: String,
    default: 'Read More',
  },
});
</script>

<style scoped>
.line-clamp-2 {
  overflow: hidden;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
}

.line-clamp-3 {
  overflow: hidden;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
}
</style>

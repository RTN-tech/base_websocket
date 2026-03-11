<script setup>
import { ref, h, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { EnvironmentOutlined, PhoneOutlined, MailOutlined } from '@ant-design/icons-vue';

const props = defineProps({
  title: {
    type: String,
    default: 'Home',
  },
  selectedKeys: {
    type: Array,
    default: () => [],
  },
});

// Social Links Data
const socialLinks = [
  { id: 1, icon: 'fa-brands fa-facebook-f', url: '#' },
  { id: 2, icon: 'fa-brands fa-twitter', url: '#' },
  { id: 3, icon: 'fa-brands fa-linkedin-in', url: '#' },
  { id: 4, icon: 'fa-brands fa-instagram', url: '#' }
];

// Helper to render icons
const renderIcon = (iconClass) => {
  return () => h('i', { class: iconClass });
};

// Menu Items Configuration
// Updated structure based on request
const menuItems = ref([
  {
    key: 'home-parcours',
    label: 'Home',
    route: 'gestion.plateforme.parcours.home'
  },
  {
    key: 'parcours-group',
    label: 'Parcours',
    title: 'Parcours',
    children: [
      {
        key: 'gestion-modules',
        label: 'Gestion Modules',
        route: 'gestion.plateforme.modules.index'
      },
      {
        key: 'gestion-lecons',
        label: 'Gestion Leçons',
        route: 'gestion.plateforme.lecons.index'
      },
      {
        key: 'liste-parcours',
        label: 'Liste des Parcours',
        route: 'gestion.plateforme.parcours.liste'
      },
      {
        key: 'etude-parcours',
        label: 'Etude Parcours',
        route: 'gestion.plateforme.parcours.etude'
      },
    ]
  },
  {
    key: 'liste-quizz',
    label: 'Liste des Quiz',
    route: 'gestion.plateforme.quizz.liste'
  },
  {
    key: 'faq',
    label: 'FAQ & Aide',
    route: 'faq.index'
  }
]);

// Active Keys State (Synced with prop)
const currentSelectedKeys = ref(props.selectedKeys);

watch(
    () => props.selectedKeys,
    (newVal) => {
      currentSelectedKeys.value = newVal;
    },
    { immediate: true }
);

// Handle Menu Click
const handleMenuClick = ({ key }) => {
  const findItem = (items, targetKey) => {
    for (const item of items) {
      if (item.key === targetKey) return item;
      if (item.children) {
        const found = findItem(item.children, targetKey);
        if (found) return found;
      }
    }
    return null;
  };

  const item = findItem(menuItems.value, key);
  if (item && item.route) {
    try {
      if (typeof route === 'function') {
        router.visit(route(item.route));
      } else {
        console.log(`Navigating to route: ${item.route}`);
        // Fallback if route function is missing in development
        // window.location.href = item.route;
      }
    } catch (e) {
      console.error('Navigation error:', e);
    }
  }
};

// Helper to safely resolve routes (for other links)
const getRoute = (name) => {
  try {
    return typeof route === 'function' ? route(name) : '#';
  } catch (e) {
    return '#';
  }
};

// State for search bar expansion
const isSearchOpen = ref(false);
const searchInput = ref('');

const toggleSearch = () => {
  isSearchOpen.value = !isSearchOpen.value;
};
</script>

<template>
  <div class="min-h-screen bg-gray-50 font-sans">
    <Head :title="title"/>

    <a-layout class="min-h-screen bg-white">

      <!-- TOP BAR -->
      <div class="bg-primary text-white text-xs py-3 hidden md:block">
        <div class="container mx-auto px-4 md:px-8">
          <a-row :gutter="24" justify="space-between" align="middle">
            <!-- Left Section: Contact Info -->
            <a-col>
              <a-space :size="24">
                <a-space :size="8">
                  <EnvironmentOutlined />
                  <span>1600 Amphitheatre Parkway, CA 94043</span>
                </a-space>
                <a-space :size="8">
                  <PhoneOutlined />
                  <span>(+1) 800-456-7890</span>
                </a-space>
                <a-space :size="8">
                  <MailOutlined />
                  <span>info@webteck.com</span>
                </a-space>
              </a-space>
            </a-col>

            <!-- Right Section: Social Links -->
            <a-col>
              <a-space :size="14" align="center">
                <span class="font-bold text-white tracking-wide">Follow Us On</span>
                <a-button
                    v-for="(social, index) in socialLinks"
                    :key="social.id"
                    shape="circle"
                    :href="social.url"
                    target="_blank"
                    :style="{ transitionDelay: `${index * 50}ms` }"
                    class="!w-8 !h-8 !min-w-8 !min-h-8 !p-0 !flex !items-center !justify-center !bg-white !border-2 !border-white !text-primary !shadow-md hover:!shadow-lg hover:!shadow-[#FF5722]/50 hover:!bg-[#FF5722] hover:!border-[#FF5722] hover:!text-white transition-all duration-300 hover:scale-125 hover:-translate-y-1 active:scale-95"
                >
                  <font-awesome-icon :icon="social.icon" :style="{ fontSize: '13px', fontWeight: '600' }" />
                </a-button>
              </a-space>
            </a-col>
          </a-row>
        </div>
      </div>

      <!-- Header -->
      <header class="bg-white/80 backdrop-blur-md border-b border-gray-100 h-20 transition-all duration-300 shadow-sm z-40 sticky top-0">
        <div class="container mx-auto w-full h-full px-4 md:px-8 flex items-center justify-between">

          <!-- LEFT: Logo & Navigation -->
          <div class="flex items-center gap-8 flex-1">

            <!-- Logo Area -->
            <Link href="/" class="flex items-center gap-2 group shrink-0">
              <div class="w-10 h-10 bg-gradient-to-br from-green-600 to-green-700 rounded-xl flex items-center justify-center text-white shadow-lg shadow-green-600/20 group-hover:scale-105 transition-transform duration-300">
                <font-awesome-icon icon="fa-solid fa-code" class="text-lg" />
              </div>
              <div class="hidden md:flex flex-col">
                <span class="text-xl font-extrabold text-gray-900 leading-none tracking-tight">WebTeck</span>
                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Education</span>
              </div>
            </Link>

            <!-- Main Navigation (Items Prop) -->
            <div class="hidden lg:block flex-1 max-w-xl">
              <a-menu
                  v-model:selectedKeys="currentSelectedKeys"
                  mode="horizontal"
                  :items="menuItems"
                  class="main-navigation !bg-transparent !border-b-0 w-full"
                  :triggerSubMenuAction="'hover'"
                  @click="handleMenuClick"
              />
            </div>
          </div>

          <!-- RIGHT: Actions -->
          <div class="flex items-center gap-4 shrink-0">

            <!-- Expanding Search Bar -->
            <div
                class="relative flex items-center transition-all duration-500 ease-out bg-gray-100 hover:bg-gray-200 rounded-full overflow-hidden border border-transparent focus-within:border-green-500 focus-within:bg-white focus-within:ring-2 focus-within:ring-green-500/20"
                :class="isSearchOpen ? 'w-64 md:w-80 shadow-md' : 'w-10 h-10 bg-transparent hover:bg-gray-100'"
            >
              <button
                  @click="toggleSearch"
                  class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-green-600 transition-colors shrink-0 z-10"
              >
                <font-awesome-icon icon="fa-solid fa-magnifying-glass" />
              </button>

              <input
                  v-show="isSearchOpen"
                  v-model="searchInput"
                  type="text"
                  placeholder="Rechercher un cours..."
                  class="w-full bg-transparent border-none outline-none text-sm text-gray-700 placeholder-gray-400 pr-4 h-10"
                  ref="searchInputRef"
              />

              <button
                  v-show="isSearchOpen && searchInput"
                  @click="searchInput = ''"
                  class="absolute right-3 text-gray-400 hover:text-gray-600 text-xs"
              >
                <font-awesome-icon icon="fa-solid fa-xmark" />
              </button>
            </div>

            <div class="h-6 w-px bg-gray-200 mx-1 hidden sm:block"></div>

            <!-- Icons -->
            <div class="flex items-center gap-2">
              <a-tooltip title="Langue">
                <button class="w-10 h-10 rounded-full hover:bg-gray-100 text-gray-500 hover:text-green-600 transition-colors flex items-center justify-center">
                  <font-awesome-icon icon="fa-solid fa-globe" class="text-lg" />
                </button>
              </a-tooltip>

              <a-tooltip title="Notifications">
                <a-badge dot :offset="[-6, 6]" color="red">
                  <button class="w-10 h-10 rounded-full hover:bg-gray-100 text-gray-500 hover:text-green-600 transition-colors flex items-center justify-center">
                    <font-awesome-icon icon="fa-regular fa-bell" class="text-lg" />
                  </button>
                </a-badge>
              </a-tooltip>
            </div>

            <!-- Inscription Button -->
            <Link :href="route('gestion.plateforme.parcours.inscription')">
              <a-button
                  type="primary"
                  shape="round"
                  class="hidden sm:flex items-center !bg-green-600 hover:!bg-green-700 !border-none !font-bold !px-6 !h-10 shadow-lg shadow-green-600/30"
              >
                Inscription
              </a-button>
            </Link>


            <!-- Real Avatar -->
            <a-dropdown placement="bottomRight" :trigger="['click']">
              <div class="relative cursor-pointer group ml-2">
                <div class="p-0.5 rounded-full border-2 border-green-500/50 group-hover:border-green-500 transition-colors">
                  <img
                      src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=100&q=80"
                      alt="User"
                      class="w-9 h-9 rounded-full object-cover"
                  />
                </div>
                <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></span>
              </div>
              <template #overlay>
                <a-menu class="!min-w-[180px] !rounded-xl !p-2 !shadow-xl">
                  <a-menu-item key="profile" class="!rounded-lg">
                    <font-awesome-icon icon="fa-regular fa-user" class="mr-2 text-gray-400" /> Mon Profil
                  </a-menu-item>
                  <a-menu-item key="settings" class="!rounded-lg">
                    <font-awesome-icon icon="fa-solid fa-gear" class="mr-2 text-gray-400" /> Paramètres
                  </a-menu-item>
                  <a-menu-divider />
                  <a-menu-item key="logout" class="!rounded-lg !text-red-500 hover:!bg-red-50">
                    <font-awesome-icon icon="fa-solid fa-right-from-bracket" class="mr-2" /> Déconnexion
                  </a-menu-item>
                </a-menu>
              </template>
            </a-dropdown>
          </div>
        </div>
      </header>

      <!-- Content Area -->
      <a-layout-content class="flex flex-col flex-1">
        <div class="w-full">
          <slot />
        </div>
      </a-layout-content>
    </a-layout>
  </div>
</template>

<style scoped>
/* Ensure Ant Design styles play nice with Tailwind */
:deep(.ant-input) {
  background-color: transparent !important;
}

/* --- MAIN MENU STYLING --- */

/* Text Styling */
:deep(.main-navigation .ant-menu-item),
:deep(.main-navigation .ant-menu-submenu-title) {
  font-size: 0.875rem !important; /* text-sm */
  font-weight: 700 !important; /* font-bold */
  color: #4b5563 !important; /* text-gray-600 */
  padding: 0 16px !important;
  display: flex !important;
  align-items: center !important;
}

/* Height Fix for Header */
:deep(.main-navigation) {
  line-height: 80px !important; /* Match h-20 header height */
  border-bottom: 0 !important;
}

/* Hover & Active Colors (Green) */
:deep(.main-navigation .ant-menu-item:hover),
:deep(.main-navigation .ant-menu-submenu:hover),
:deep(.main-navigation .ant-menu-item-active),
:deep(.main-navigation .ant-menu-submenu-active),
:deep(.main-navigation .ant-menu-item-selected),
:deep(.main-navigation .ant-menu-submenu-selected) {
  color: #16a34a !important; /* text-green-600 */
}

/* Remove default blue underline from AntD, add custom green one */
:deep(.main-navigation .ant-menu-item::after),
:deep(.main-navigation .ant-menu-submenu::after) {
  border-bottom-width: 3px !important;
  border-bottom-color: transparent !important;
  bottom: 24px !important;
  transition: all 0.3s cubic-bezier(0.645, 0.045, 0.355, 1) !important;
  border-radius: 2px !important;
}

:deep(.main-navigation .ant-menu-item:hover::after),
:deep(.main-navigation .ant-menu-submenu:hover::after),
:deep(.main-navigation .ant-menu-item-selected::after),
:deep(.main-navigation .ant-menu-submenu-selected::after) {
  border-bottom-color: #16a34a !important;
}

/* --- DROPDOWN SUBMENU STYLING --- */
/* Custom Scrollbar for the page if needed */
::-webkit-scrollbar {
  width: 8px;
}
::-webkit-scrollbar-track {
  background: #f1f1f1;
}
::-webkit-scrollbar-thumb {
  background: #d1d5db;
  border-radius: 4px;
}
::-webkit-scrollbar-thumb:hover {
  background: #9ca3af;
}
</style>
<style>
/* Global styles for the dropdown popup since it renders in body */
.ant-menu-submenu-popup .ant-menu {
  border-radius: 12px !important;
  padding: 8px !important;
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important; /* shadow-xl */
}
.ant-menu-submenu-popup .ant-menu-item {
  border-radius: 8px !important;
  margin-bottom: 4px !important;
  height: auto !important;
}
.ant-menu-submenu-popup .ant-menu-item:hover {
  background-color: #f3f4f6 !important; /* gray-100 */
}
</style>
<template>
  <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 lg:block hidden">
    <div class="flex flex-col h-full">
      <!-- Logo -->
      <div class="flex flex-col items-center justify-center h-20 px-4 border-b border-gray-200">
        <div class="flex items-center space-x-2">
          <i class="fas fa-hotel text-primary-600 text-2xl"></i>
          <h1 class="text-xl font-bold">
            <span class="text-primary-600">Antar</span><span class="text-gray-900">jemput</span><span class="text-primary-600">.id</span>
          </h1>
        </div>
        <small class="text-xs text-gray-500 mt-1">Management System</small>
      </div>

      <!-- Navigation -->
      <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        <NuxtLink
          v-for="item in navigation"
          :key="item.name"
          :to="item.href"
          class="sidebar-link"
          :class="{ active: isActive(item.href) }"
        >
          <component :is="item.icon" class="w-5 h-5 mr-3" />
          <span>{{ item.name }}</span>
        </NuxtLink>
      </nav>

      <!-- User Section -->
      <div class="p-4 border-t border-gray-200">
        <div class="flex items-center">
          <div class="flex-shrink-0">
            <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center">
              <UserIcon class="w-6 h-6 text-primary-600" />
            </div>
          </div>
          <div class="ml-3">
            <p class="text-sm font-medium text-gray-700">Admin User</p>
            <p class="text-xs text-gray-500">admin@example.com</p>
          </div>
        </div>
      </div>
    </div>
  </aside>

  <!-- Mobile Sidebar -->
  <div
    v-if="mobileMenuOpen"
    class="fixed inset-0 z-40 lg:hidden"
    @click="mobileMenuOpen = false"
  >
    <div class="fixed inset-0 bg-gray-600 bg-opacity-75" />
  </div>

  <aside
    :class="[
      'fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 transform transition-transform duration-300 ease-in-out lg:hidden',
      mobileMenuOpen ? 'translate-x-0' : '-translate-x-full'
    ]"
  >
    <div class="flex flex-col h-full">
      <div class="flex items-center justify-between h-20 px-4 border-b border-gray-200">
        <div class="flex flex-col items-start">
          <div class="flex items-center space-x-2">
            <i class="fas fa-hotel text-primary-600 text-xl"></i>
            <h1 class="text-xl font-bold">
              <span class="text-primary-600">Antar</span><span class="text-gray-900">jemput</span><span class="text-primary-600">.id</span>
            </h1>
          </div>
          <small class="text-xs text-gray-500">Management System</small>
        </div>
        <button
          @click="mobileMenuOpen = false"
          class="p-2 rounded-md text-gray-400 hover:text-gray-500"
        >
          <XMarkIcon class="w-6 h-6" />
        </button>
      </div>

      <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        <NuxtLink
          v-for="item in navigation"
          :key="item.name"
          :to="item.href"
          class="sidebar-link"
          :class="{ active: isActive(item.href) }"
          @click="mobileMenuOpen = false"
        >
          <component :is="item.icon" class="w-5 h-5 mr-3" />
          <span>{{ item.name }}</span>
        </NuxtLink>
      </nav>

      <div class="p-4 border-t border-gray-200">
        <div class="flex items-center">
          <div class="flex-shrink-0">
            <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center">
              <UserIcon class="w-6 h-6 text-primary-600" />
            </div>
          </div>
          <div class="ml-3">
            <p class="text-sm font-medium text-gray-700">Admin User</p>
            <p class="text-xs text-gray-500">admin@example.com</p>
          </div>
        </div>
      </div>
    </div>
  </aside>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import {
  HomeIcon,
  ClockIcon,
  BuildingLibraryIcon,
  BellIcon,
  UserCircleIcon,
  KeyIcon,
  ArrowRightOnRectangleIcon,
  XMarkIcon,
  UserIcon,
} from '@heroicons/vue/24/outline'

const route = useRoute()
const mobileMenuOpen = ref(false)

const navigation = [
  { name: 'Dashboard', href: '/', icon: HomeIcon },
  { name: 'Order Sukses', href: '/riwayat', icon: ClockIcon },
  { name: 'Rekening Hotel', href: '/rekening', icon: BuildingLibraryIcon },
  { name: 'Layanan', href: '/bantuan', icon: BellIcon },
  { name: 'Profil', href: '/profil', icon: UserCircleIcon },
  { name: 'Ubah Password', href: '/ubahpassword', icon: KeyIcon },
  { name: 'Keluar', href: '/logout', icon: ArrowRightOnRectangleIcon },
]

const isActive = (href) => {
  if (href === '/') {
    return route.path === '/'
  }
  return route.path.startsWith(href)
}

// Listen for mobile menu toggle event
onMounted(() => {
  window.addEventListener('toggle-mobile-menu', () => {
    mobileMenuOpen.value = !mobileMenuOpen.value
  })
})

onUnmounted(() => {
  window.removeEventListener('toggle-mobile-menu', () => {})
})
</script>


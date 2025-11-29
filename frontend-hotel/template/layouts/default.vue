<template>
  <div class="min-h-screen bg-gray-50">
    <AdminSidebar />
    <div class="lg:pl-64">
      <AdminHeader />
      <main class="py-8 px-4 sm:px-6 lg:px-8">
        <slot />
      </main>
    </div>
  </div>
</template>

<script setup>
import AdminSidebar from '~/components/AdminSidebar.vue'
import AdminHeader from '~/components/AdminHeader.vue'
</script>


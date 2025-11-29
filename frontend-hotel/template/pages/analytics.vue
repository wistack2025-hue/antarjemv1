<template>
  <div>
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Analytics</h1>
      <p class="mt-2 text-gray-600">Track and analyze your data</p>
    </div>

    <!-- Analytics Cards -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 mb-8">
      <div class="card">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-sm font-medium text-gray-600">Page Views</h3>
          <ChartBarIcon class="w-5 h-5 text-gray-400" />
        </div>
        <p class="text-3xl font-bold text-gray-900">24,567</p>
        <p class="mt-2 text-sm text-green-600">+12.5% from last week</p>
      </div>

      <div class="card">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-sm font-medium text-gray-600">Unique Visitors</h3>
          <UsersIcon class="w-5 h-5 text-gray-400" />
        </div>
        <p class="text-3xl font-bold text-gray-900">8,234</p>
        <p class="mt-2 text-sm text-green-600">+8.2% from last week</p>
      </div>

      <div class="card">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-sm font-medium text-gray-600">Bounce Rate</h3>
          <ArrowPathIcon class="w-5 h-5 text-gray-400" />
        </div>
        <p class="text-3xl font-bold text-gray-900">42.3%</p>
        <p class="mt-2 text-sm text-red-600">-3.4% from last week</p>
      </div>
    </div>

    <!-- Chart Placeholder -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
      <div class="card">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Traffic Overview</h2>
        <div class="h-64 bg-gray-50 rounded-lg flex items-center justify-center">
          <div class="text-center">
            <ChartBarIcon class="w-12 h-12 text-gray-400 mx-auto mb-2" />
            <p class="text-gray-500">Chart would be rendered here</p>
            <p class="text-sm text-gray-400">Integrate with Chart.js or similar library</p>
          </div>
        </div>
      </div>

      <div class="card">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Top Pages</h2>
        <div class="space-y-4">
          <div
            v-for="(page, index) in topPages"
            :key="index"
            class="flex items-center justify-between"
          >
            <div class="flex-1">
              <p class="text-sm font-medium text-gray-900">{{ page.name }}</p>
              <div class="mt-1 w-full bg-gray-200 rounded-full h-2">
                <div
                  class="bg-primary-600 h-2 rounded-full"
                  :style="{ width: page.percentage + '%' }"
                ></div>
              </div>
            </div>
            <div class="ml-4 text-sm font-medium text-gray-700">{{ page.views }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
definePageMeta({
  middleware: 'auth'
})

import {
  ChartBarIcon,
  UsersIcon,
  ArrowPathIcon,
} from '@heroicons/vue/24/outline'

const topPages = [
  { name: '/dashboard', views: '12,345', percentage: 85 },
  { name: '/users', views: '8,234', percentage: 65 },
  { name: '/analytics', views: '5,678', percentage: 45 },
  { name: '/settings', views: '3,456', percentage: 30 },
  { name: '/reports', views: '2,123', percentage: 20 },
]
</script>


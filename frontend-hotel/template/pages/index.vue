<template>
  <div>
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
      <p class="mt-2 text-gray-600">Welcome back! Here's what's happening today.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
      <div class="card">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-600">Total Users</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">12,345</p>
            <p class="mt-1 text-sm text-green-600">+12.5% from last month</p>
          </div>
          <div class="p-3 bg-primary-100 rounded-lg">
            <UsersIcon class="w-8 h-8 text-primary-600" />
          </div>
        </div>
      </div>

      <div class="card">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-600">Revenue</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">$45,231</p>
            <p class="mt-1 text-sm text-green-600">+8.2% from last month</p>
          </div>
          <div class="p-3 bg-green-100 rounded-lg">
            <CurrencyDollarIcon class="w-8 h-8 text-green-600" />
          </div>
        </div>
      </div>

      <div class="card">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-600">Orders</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">1,234</p>
            <p class="mt-1 text-sm text-red-600">-3.4% from last month</p>
          </div>
          <div class="p-3 bg-yellow-100 rounded-lg">
            <ShoppingBagIcon class="w-8 h-8 text-yellow-600" />
          </div>
        </div>
      </div>

      <div class="card">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-600">Active Now</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">567</p>
            <p class="mt-1 text-sm text-green-600">+5.1% from last month</p>
          </div>
          <div class="p-3 bg-purple-100 rounded-lg">
            <ChartBarIcon class="w-8 h-8 text-purple-600" />
          </div>
        </div>
      </div>
    </div>

    <!-- Charts and Tables -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
      <!-- Recent Activity -->
      <div class="card">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Recent Activity</h2>
        <div class="space-y-4">
          <div
            v-for="activity in recentActivities"
            :key="activity.id"
            class="flex items-start space-x-3"
          >
            <div class="flex-shrink-0">
              <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center">
                <component :is="activity.icon" class="w-5 h-5 text-primary-600" />
              </div>
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-sm font-medium text-gray-900">{{ activity.title }}</p>
              <p class="text-sm text-gray-500">{{ activity.description }}</p>
              <p class="text-xs text-gray-400 mt-1">{{ activity.time }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="card">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Quick Actions</h2>
        <div class="grid grid-cols-2 gap-4">
          <button class="btn-primary w-full">Add User</button>
          <button class="btn-secondary w-full">Generate Report</button>
          <button class="btn-secondary w-full">View Analytics</button>
          <button class="btn-secondary w-full">Settings</button>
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
  UsersIcon,
  CurrencyDollarIcon,
  ShoppingBagIcon,
  ChartBarIcon,
  UserPlusIcon,
  DocumentTextIcon,
  Cog6ToothIcon,
} from '@heroicons/vue/24/outline'

const recentActivities = [
  {
    id: 1,
    title: 'New user registered',
    description: 'John Doe joined the platform',
    time: '2 minutes ago',
    icon: UserPlusIcon,
  },
  {
    id: 2,
    title: 'Report generated',
    description: 'Monthly sales report created',
    time: '1 hour ago',
    icon: DocumentTextIcon,
  },
  {
    id: 3,
    title: 'Settings updated',
    description: 'System configuration changed',
    time: '3 hours ago',
    icon: Cog6ToothIcon,
  },
]
</script>


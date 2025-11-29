<template>
  <div>
    <div class="mb-8 flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Reports</h1>
        <p class="mt-2 text-gray-600">View and manage your reports</p>
      </div>
      <button class="btn-primary">
        <PlusIcon class="w-5 h-5 inline mr-2" />
        Generate Report
      </button>
    </div>

    <!-- Reports Grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <div
        v-for="report in reports"
        :key="report.id"
        class="card hover:shadow-md transition-shadow duration-200 cursor-pointer"
      >
        <div class="flex items-start justify-between mb-4">
          <div class="p-3 bg-primary-100 rounded-lg">
            <DocumentTextIcon class="w-6 h-6 text-primary-600" />
          </div>
          <span
            class="px-2 py-1 text-xs font-semibold rounded-full"
            :class="getStatusClass(report.status)"
          >
            {{ report.status }}
          </span>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ report.title }}</h3>
        <p class="text-sm text-gray-600 mb-4">{{ report.description }}</p>
        <div class="flex items-center justify-between text-sm text-gray-500">
          <span>{{ report.date }}</span>
          <div class="flex space-x-2">
            <button class="text-primary-600 hover:text-primary-700">View</button>
            <button class="text-gray-600 hover:text-gray-700">Download</button>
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

import { PlusIcon, DocumentTextIcon } from '@heroicons/vue/24/outline'

const reports = [
  {
    id: 1,
    title: 'Monthly Sales Report',
    description: 'Complete overview of sales performance for the current month',
    date: 'Dec 15, 2023',
    status: 'Completed',
  },
  {
    id: 2,
    title: 'User Activity Report',
    description: 'Detailed analysis of user engagement and activity patterns',
    date: 'Dec 14, 2023',
    status: 'Completed',
  },
  {
    id: 3,
    title: 'Revenue Analysis',
    description: 'Quarterly revenue breakdown and growth metrics',
    date: 'Dec 13, 2023',
    status: 'Processing',
  },
  {
    id: 4,
    title: 'System Performance',
    description: 'Server metrics and system health indicators',
    date: 'Dec 12, 2023',
    status: 'Completed',
  },
  {
    id: 5,
    title: 'Marketing Campaign',
    description: 'Effectiveness metrics for recent marketing campaigns',
    date: 'Dec 11, 2023',
    status: 'Draft',
  },
  {
    id: 6,
    title: 'Customer Feedback',
    description: 'Summary of customer reviews and feedback analysis',
    date: 'Dec 10, 2023',
    status: 'Completed',
  },
]

const getStatusClass = (status) => {
  const classes = {
    Completed: 'bg-green-100 text-green-800',
    Processing: 'bg-yellow-100 text-yellow-800',
    Draft: 'bg-gray-100 text-gray-800',
  }
  return classes[status] || 'bg-gray-100 text-gray-800'
}
</script>


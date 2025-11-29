<template>
  <div>
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
      <p class="mt-2 text-gray-600">Selamat datang, {{ hotelData.nama_hotel || 'Hotel' }}!</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
      <div class="card">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-600">Total Order</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">{{ formatNumber(stats.total_pemesanan) }}</p>
          </div>
          <div class="p-3 bg-primary-100 rounded-lg">
            <i class="fas fa-shopping-cart text-2xl text-primary-600"></i>
          </div>
        </div>
      </div>

      <div class="card bg-primary-50 border-primary-200">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-600">Komisi Hotel (10%)</p>
            <p class="mt-2 text-3xl font-bold text-primary-700">Rp {{ formatCurrency(stats.komisi_hotel) }}</p>
          </div>
          <div class="p-3 bg-primary-200 rounded-lg">
            <i class="fas fa-percent text-2xl text-primary-700"></i>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-600">Antar-Jemput Aktif</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">{{ formatNumber(stats.antar_jemput_aktif) }}</p>
          </div>
          <div class="p-3 bg-yellow-100 rounded-lg">
            <i class="fas fa-car text-2xl text-yellow-600"></i>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-600">Antar-Jemput Selesai</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">{{ formatNumber(stats.antar_jemput_selesai) }}</p>
          </div>
          <div class="p-3 bg-green-100 rounded-lg">
            <i class="fas fa-check-circle text-2xl text-green-600"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Action -->
    <div class="mb-8">
      <NuxtLink to="/pemesanan-add" class="btn-primary inline-flex items-center">
        <i class="fas fa-plus mr-2"></i>
        Order Baru
      </NuxtLink>
    </div>

    <!-- Orders Table -->
    <div class="card">
      <h2 class="text-xl font-semibold text-gray-900 mb-4">Data Order Antar Jemput</h2>
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Booking</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Pickup</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Penjemputan</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengantaran</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Penumpang</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Hotel</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="(order, index) in orders" :key="order.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ index + 1 }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-primary-600">{{ order.kode_booking || order.kode_order || '-' }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ order.nama_customer }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ formatDate(order.tanggal_pickup) }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ order.lokasi_asal || order.lokasi_pickup || '-' }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ order.lokasi_tujuan || '-' }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ order.jumlah_penumpang }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp {{ formatCurrency(order.harga_hotel) }}</td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span :class="order.is_active === 1 ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800'" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                  {{ order.is_active === 1 ? 'Aktif' : 'Selesai' }}
                </span>
              </td>
            </tr>
            <tr v-if="orders.length === 0">
              <td colspan="9" class="px-6 py-4 text-center text-sm text-gray-500">
                Tidak ada data order
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
definePageMeta({
  middleware: 'auth'
})

const hotelData = ref({})
const stats = ref({
  total_pemesanan: 0,
  komisi_hotel: 0,
  antar_jemput_aktif: 0,
  antar_jemput_selesai: 0,
})

const orders = ref([])

const formatCurrency = (value) => {
  return new Intl.NumberFormat('id-ID').format(value || 0)
}

const formatNumber = (value) => {
  return new Intl.NumberFormat('id-ID').format(value || 0)
}

const formatDate = (dateString) => {
  if (!dateString) return '-'
  const date = new Date(dateString)
  return date.toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })
}

onMounted(async () => {
  // Load hotel data from localStorage
  if (process.client) {
    const data = JSON.parse(localStorage.getItem('hotel_data') || '{}')
    hotelData.value = data
  }

  // Fetch orders and stats
  try {
    const token = process.client ? localStorage.getItem('auth_token') : null
    if (!token) {
      await navigateTo('/login')
      return
    }

    // Fetch orders - filter by hotel
    const hotelData = process.client ? JSON.parse(localStorage.getItem('hotel_data') || '{}') : {}
    const kodeHotel = hotelData.kode_hotel || hotelData.kode_hotel
    
    let apiUrl = 'https://leadapiv2.antarjemput.id/api-hotel/api-ajorders.php'
    if (kodeHotel) {
      apiUrl += `?kode_hotel=${kodeHotel}`
    }
    
    const response = await $fetch(apiUrl, {
      headers: {
        'Authorization': `Bearer ${token}`
      }
    })

    if (response && response.data) {
      // Handle both array and single object response
      const ordersData = Array.isArray(response.data) ? response.data : [response.data]
      orders.value = ordersData.filter(order => order.is_active === 1) // Only active orders
      
      // Calculate stats
      const allOrders = ordersData
      stats.value.total_pemesanan = allOrders.length
      
      const completedOrders = allOrders.filter(order => order.is_active === 0)
      const totalPendapatan = completedOrders.reduce((sum, order) => sum + (parseFloat(order.harga_hotel) || 0), 0)
      stats.value.komisi_hotel = totalPendapatan * 0.1
      
      stats.value.antar_jemput_aktif = orders.value.length
      stats.value.antar_jemput_selesai = completedOrders.length
    }
  } catch (error) {
    console.error('Error fetching orders:', error)
  }
})
</script>


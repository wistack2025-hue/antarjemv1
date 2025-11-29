<template>
  <div>
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">
        <i class="fas fa-university mr-2 text-primary-600"></i>
        Rekening Hotel
      </h1>
      <p class="mt-2 text-gray-600">Kelola informasi rekening bank hotel Anda</p>
    </div>

    <div v-if="message" :class="messageType === 'success' ? 'bg-green-50 border-green-200 text-green-700' : 'bg-red-50 border-red-200 text-red-700'" class="border px-4 py-3 rounded-lg mb-6">
      {{ message }}
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
      <!-- Form Tambah/Edit Rekening -->
      <div class="card">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">
          <i class="fas fa-edit mr-2 text-primary-600"></i>
          {{ hasData ? 'Edit Rekening' : 'Tambah Rekening' }}
        </h2>
        
        <form @submit.prevent="handleSubmit" class="space-y-4">
          <div>
            <label for="nama_rekening" class="block text-sm font-medium text-gray-700 mb-2">
              Nama Rekening
            </label>
            <input
              id="nama_rekening"
              v-model="form.nama_rekening"
              type="text"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
              placeholder="Nama pemilik rekening"
            />
          </div>

          <div>
            <label for="nomor_rekening" class="block text-sm font-medium text-gray-700 mb-2">
              Nomor Rekening
            </label>
            <input
              id="nomor_rekening"
              v-model="form.nomor_rekening"
              type="text"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
              placeholder="Nomor rekening"
            />
          </div>

          <div>
            <label for="bank_rekening" class="block text-sm font-medium text-gray-700 mb-2">
              Bank
            </label>
            <select
              id="bank_rekening"
              v-model="form.bank_rekening"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
            >
              <option value="">Pilih Bank</option>
              <option value="BCA">BCA</option>
              <option value="Mandiri">Mandiri</option>
              <option value="BNI">BNI</option>
              <option value="BRI">BRI</option>
              <option value="CIMB">CIMB</option>
              <option value="Bank Lainnya">Bank Lainnya</option>
            </select>
          </div>

          <button type="submit" class="btn-primary w-full">
            {{ hasData ? 'Update Rekening' : 'Simpan Rekening' }}
          </button>
        </form>
      </div>

      <!-- Info Rekening Saat Ini -->
      <div class="card">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">
          <i class="fas fa-info-circle mr-2 text-primary-600"></i>
          Rekening Saat Ini
        </h2>
        
        <div v-if="hasData && rekeningData" class="space-y-4">
          <div class="p-4 bg-gray-50 rounded-lg">
            <div class="flex items-center justify-between mb-2">
              <span class="text-sm font-medium text-gray-600">Nama Rekening</span>
            </div>
            <p class="text-lg font-semibold text-gray-900">{{ rekeningData.nama_rekening }}</p>
          </div>

          <div class="p-4 bg-gray-50 rounded-lg">
            <div class="flex items-center justify-between mb-2">
              <span class="text-sm font-medium text-gray-600">Nomor Rekening</span>
            </div>
            <p class="text-lg font-semibold text-gray-900">{{ rekeningData.nomor_rekening }}</p>
          </div>

          <div class="p-4 bg-gray-50 rounded-lg">
            <div class="flex items-center justify-between mb-2">
              <span class="text-sm font-medium text-gray-600">Bank</span>
            </div>
            <p class="text-lg font-semibold text-gray-900">{{ rekeningData.bank_rekening }}</p>
          </div>
        </div>

        <div v-else class="text-center py-8 text-gray-500">
          <i class="fas fa-inbox text-4xl mb-4"></i>
          <p>Belum ada data rekening</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
definePageMeta({
  middleware: 'auth'
})

const form = ref({
  nama_rekening: '',
  nomor_rekening: '',
  bank_rekening: '',
})

const hasData = ref(false)
const rekeningData = ref(null)
const message = ref('')
const messageType = ref('')

const handleSubmit = async () => {
  try {
    const token = process.client ? localStorage.getItem('auth_token') : null
    const hotelData = process.client ? JSON.parse(localStorage.getItem('hotel_data') || '{}') : {}
    
    if (!token) {
      await navigateTo('/login')
      return
    }

    // API call untuk save/update rekening
    // Note: Adjust API endpoint sesuai dengan yang tersedia
    const response = await $fetch('https://leadapiv2.antarjemput.id/api-hotel/api-ajrekeninghotel.php', {
      method: hasData.value ? 'PUT' : 'POST',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      },
      body: {
        kode_hotel: hotelData.kode_hotel,
        nama_rekening: form.value.nama_rekening,
        nomor_rekening: form.value.nomor_rekening,
        bank_rekening: form.value.bank_rekening,
      }
    })

    message.value = hasData.value ? 'Rekening berhasil diupdate!' : 'Rekening berhasil ditambahkan!'
    messageType.value = 'success'
    
    // Reload data
    await loadRekeningData()
    
    // Reset form
    form.value = {
      nama_rekening: '',
      nomor_rekening: '',
      bank_rekening: '',
    }
  } catch (error) {
    message.value = error.data?.message || 'Terjadi kesalahan saat menyimpan rekening'
    messageType.value = 'error'
  }
}

const loadRekeningData = async () => {
  try {
    const token = process.client ? localStorage.getItem('auth_token') : null
    const hotelData = process.client ? JSON.parse(localStorage.getItem('hotel_data') || '{}') : {}
    
    if (!token) return

    // Fetch rekening data
    const response = await $fetch(`https://leadapiv2.antarjemput.id/api-hotel/api-ajrekeninghotel.php?kode_hotel=${hotelData.kode_hotel}`, {
      headers: {
        'Authorization': `Bearer ${token}`
      }
    })

    if (response && response.data && response.data.length > 0) {
      rekeningData.value = response.data[0]
      hasData.value = true
      form.value = {
        nama_rekening: rekeningData.value.nama_rekening,
        nomor_rekening: rekeningData.value.nomor_rekening,
        bank_rekening: rekeningData.value.bank_rekening,
      }
    } else {
      hasData.value = false
    }
  } catch (error) {
    console.error('Error loading rekening data:', error)
  }
}

onMounted(() => {
  loadRekeningData()
})
</script>


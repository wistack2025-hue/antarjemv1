<template>
  <div>
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">
        <i class="fas fa-concierge-bell mr-2 text-primary-600"></i>
        Layanan & Bantuan
      </h1>
      <p class="mt-2 text-gray-600">Hubungi customer service untuk bantuan dan informasi</p>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
      <!-- Customer Service -->
      <div class="card">
        <div class="flex items-center mb-6">
          <div class="p-3 bg-primary-100 rounded-lg mr-4">
            <i class="fas fa-headset text-2xl text-primary-600"></i>
          </div>
          <h2 class="text-xl font-semibold text-gray-900">
            Customer Service
          </h2>
        </div>
        
        <div v-if="csData" class="space-y-4">
          <div class="flex items-center p-4 bg-gray-50 rounded-lg">
            <div class="text-3xl text-primary-600 mr-4">
              <i class="fab fa-whatsapp"></i>
            </div>
            <div>
              <div class="text-sm font-medium text-gray-600 mb-1">Nomor WhatsApp</div>
              <a 
                :href="`https://wa.me/${csData.telepon}`" 
                target="_blank"
                class="text-lg font-semibold text-primary-600 hover:text-primary-700"
              >
                {{ csData.telepon }}
              </a>
            </div>
          </div>
        </div>

        <div v-else class="text-center py-8 text-gray-500">
          <i class="fas fa-inbox text-4xl mb-4"></i>
          <p>Data customer service tidak tersedia</p>
        </div>
      </div>

      <!-- Rekening Perusahaan -->
      <div class="card">
        <div class="flex items-center mb-6">
          <div class="p-3 bg-green-100 rounded-lg mr-4">
            <i class="fas fa-money-bill-wave text-2xl text-green-600"></i>
          </div>
          <h2 class="text-xl font-semibold text-gray-900">
            Rekening Perusahaan
          </h2>
        </div>
        
        <div v-if="rekeningData" class="space-y-4">
          <div class="p-4 bg-gray-50 rounded-lg">
            <div class="text-sm font-medium text-gray-600 mb-1">Nama Rekening</div>
            <p class="text-lg font-semibold text-gray-900">{{ rekeningData.nama_rekening }}</p>
          </div>

          <div class="p-4 bg-gray-50 rounded-lg">
            <div class="text-sm font-medium text-gray-600 mb-1">Nomor Rekening</div>
            <p class="text-lg font-semibold text-gray-900">{{ rekeningData.nomor_rekening }}</p>
          </div>

          <div class="p-4 bg-gray-50 rounded-lg">
            <div class="text-sm font-medium text-gray-600 mb-1">Bank</div>
            <p class="text-lg font-semibold text-gray-900">{{ rekeningData.bank_rekening }}</p>
          </div>
        </div>

        <div v-else class="text-center py-8 text-gray-500">
          <i class="fas fa-inbox text-4xl mb-4"></i>
          <p>Data rekening perusahaan tidak tersedia</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
definePageMeta({
  middleware: 'auth'
})

const csData = ref(null)
const rekeningData = ref(null)

onMounted(async () => {
  try {
    // Fetch customer service data
    const csResponse = await $fetch('https://leadapiv2.antarjemput.id/api-hotel/api-ajcs.php')
    if (csResponse && csResponse.status === 'success' && csResponse.data) {
      csData.value = csResponse.data
    } else {
      console.warn('CS data not found or invalid response:', csResponse)
    }
  } catch (error) {
    console.error('Error loading customer service data:', error)
  }

  try {
    // Fetch rekening perusahaan data
    const rekeningResponse = await $fetch('https://leadapiv2.antarjemput.id/api-hotel/api-ajrekening.php')
    if (rekeningResponse && rekeningResponse.status === 'success' && rekeningResponse.data) {
      rekeningData.value = rekeningResponse.data
    } else {
      console.warn('Rekening data not found or invalid response:', rekeningResponse)
    }
  } catch (error) {
    console.error('Error loading rekening data:', error)
  }
})
</script>


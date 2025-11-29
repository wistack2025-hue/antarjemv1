<template>
  <div>
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">
        <i class="fas fa-user-circle mr-2 text-primary-600"></i>
        Profil Hotel
      </h1>
      <p class="mt-2 text-gray-600">Kelola informasi profil hotel Anda</p>
    </div>

    <div v-if="message" :class="messageType === 'success' ? 'bg-green-50 border-green-200 text-green-700' : 'bg-red-50 border-red-200 text-red-700'" class="border px-4 py-3 rounded-lg mb-6">
      {{ message }}
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
      <!-- Profile Image -->
      <div class="card">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Foto Hotel</h2>
        <div class="text-center">
          <img 
            :src="hotelData.img_url || 'https://via.placeholder.com/200'" 
            alt="Hotel Image"
            class="w-48 h-48 mx-auto rounded-lg object-cover mb-4"
          />
          <input
            type="file"
            @change="handleImageChange"
            accept="image/*"
            class="hidden"
            ref="fileInput"
          />
          <button
            @click="$refs.fileInput.click()"
            class="btn-secondary w-full"
          >
            <i class="fas fa-upload mr-2"></i>
            Upload Foto
          </button>
        </div>
      </div>

      <!-- Profile Form -->
      <div class="lg:col-span-2 card">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Informasi Hotel</h2>
        
        <form @submit.prevent="handleSubmit" class="space-y-4">
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
              <label for="nama_hotel" class="block text-sm font-medium text-gray-700 mb-2">
                Nama Hotel
              </label>
              <input
                id="nama_hotel"
                v-model="form.nama_hotel"
                type="text"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
              />
            </div>

            <div>
              <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                Username
              </label>
              <input
                id="username"
                v-model="form.username"
                type="text"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
              />
            </div>

            <div>
              <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                Email
              </label>
              <input
                id="email"
                v-model="form.email"
                type="email"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
              />
            </div>

            <div>
              <label for="telepon" class="block text-sm font-medium text-gray-700 mb-2">
                Telepon
              </label>
              <input
                id="telepon"
                v-model="form.telepon"
                type="tel"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
              />
            </div>
          </div>

          <div>
            <label for="alamat" class="block text-sm font-medium text-gray-700 mb-2">
              Alamat
            </label>
            <textarea
              id="alamat"
              v-model="form.alamat"
              rows="3"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
            ></textarea>
          </div>

          <button type="submit" class="btn-primary">
            <i class="fas fa-save mr-2"></i>
            Simpan Perubahan
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
definePageMeta({
  middleware: 'auth'
})

const form = ref({
  nama_hotel: '',
  username: '',
  email: '',
  telepon: '',
  alamat: '',
})

const hotelData = ref({})
const message = ref('')
const messageType = ref('')
const fileInput = ref(null)

const handleImageChange = async (event) => {
  const file = event.target.files[0]
  if (!file) return

  try {
    const formData = new FormData()
    formData.append('image', file)
    
    const token = process.client ? localStorage.getItem('auth_token') : null
    const hotelData = process.client ? JSON.parse(localStorage.getItem('hotel_data') || '{}') : {}
    
    const response = await $fetch('https://leadapiv2.antarjemput.id/api-hotel/upload_hotel_image.php', {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${token}`
      },
      body: formData
    })

    if (response.status === 'success') {
      message.value = 'Foto berhasil diupload!'
      messageType.value = 'success'
      hotelData.value.img_url = response.img_url
    }
  } catch (error) {
    message.value = 'Gagal upload foto'
    messageType.value = 'error'
  }
}

const handleSubmit = async () => {
  try {
    const token = process.client ? localStorage.getItem('auth_token') : null
    
    if (!token) {
      await navigateTo('/login')
      return
    }

    // API call untuk update profil
    const response = await $fetch('https://leadapiv2.antarjemput.id/api-hotel/api-ajhotels.php', {
      method: 'PUT',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      },
      body: form.value
    })

    message.value = 'Profil berhasil diupdate!'
    messageType.value = 'success'
    
    // Update local storage
    if (process.client) {
      const currentData = JSON.parse(localStorage.getItem('hotel_data') || '{}')
      localStorage.setItem('hotel_data', JSON.stringify({ ...currentData, ...form.value }))
    }
  } catch (error) {
    message.value = error.data?.message || 'Terjadi kesalahan saat mengupdate profil'
    messageType.value = 'error'
  }
}

onMounted(() => {
  if (process.client) {
    const data = JSON.parse(localStorage.getItem('hotel_data') || '{}')
    hotelData.value = data
    form.value = {
      nama_hotel: data.nama_hotel || '',
      username: data.username || '',
      email: data.email || '',
      telepon: data.telepon || '',
      alamat: data.alamat || '',
    }
  }
})
</script>


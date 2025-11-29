<template>
  <div>
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">
        <i class="fas fa-key mr-2 text-primary-600"></i>
        Ubah Password
      </h1>
      <p class="mt-2 text-gray-600">Ganti password akun hotel Anda</p>
    </div>

    <div class="max-w-2xl">
      <div v-if="message" :class="messageType === 'success' ? 'bg-green-50 border-green-200 text-green-700' : 'bg-red-50 border-red-200 text-red-700'" class="border px-4 py-3 rounded-lg mb-6">
        {{ message }}
      </div>

      <div class="card">
        <form @submit.prevent="handleSubmit" class="space-y-6">
          <div>
            <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">
              Password Lama
            </label>
            <div class="relative">
              <input
                id="current_password"
                v-model="form.current_password"
                :type="showCurrentPassword ? 'text' : 'password'"
                required
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 pr-12"
                placeholder="Masukkan password lama"
              />
              <button
                type="button"
                @click="showCurrentPassword = !showCurrentPassword"
                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
              >
                <i :class="showCurrentPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
              </button>
            </div>
          </div>

          <div>
            <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">
              Password Baru
            </label>
            <div class="relative">
              <input
                id="new_password"
                v-model="form.new_password"
                :type="showNewPassword ? 'text' : 'password'"
                required
                minlength="6"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 pr-12"
                placeholder="Masukkan password baru (min. 6 karakter)"
              />
              <button
                type="button"
                @click="showNewPassword = !showNewPassword"
                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
              >
                <i :class="showNewPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
              </button>
            </div>
          </div>

          <div>
            <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-2">
              Konfirmasi Password Baru
            </label>
            <div class="relative">
              <input
                id="confirm_password"
                v-model="form.confirm_password"
                :type="showConfirmPassword ? 'text' : 'password'"
                required
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 pr-12"
                placeholder="Konfirmasi password baru"
              />
              <button
                type="button"
                @click="showConfirmPassword = !showConfirmPassword"
                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
              >
                <i :class="showConfirmPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
              </button>
            </div>
            <p v-if="form.new_password && form.confirm_password && form.new_password !== form.confirm_password" class="mt-1 text-sm text-red-600">
              Password tidak cocok
            </p>
          </div>

          <button
            type="submit"
            :disabled="loading || (form.new_password !== form.confirm_password)"
            class="btn-primary w-full py-3 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <span v-if="loading">
              <i class="fas fa-spinner fa-spin mr-2"></i>
              Memproses...
            </span>
            <span v-else>
              <i class="fas fa-save mr-2"></i>
              Ubah Password
            </span>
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
  current_password: '',
  new_password: '',
  confirm_password: '',
})

const showCurrentPassword = ref(false)
const showNewPassword = ref(false)
const showConfirmPassword = ref(false)
const loading = ref(false)
const message = ref('')
const messageType = ref('')

const handleSubmit = async () => {
  if (form.value.new_password !== form.value.confirm_password) {
    message.value = 'Password baru dan konfirmasi password tidak cocok'
    messageType.value = 'error'
    return
  }

  if (form.value.new_password.length < 6) {
    message.value = 'Password baru minimal 6 karakter'
    messageType.value = 'error'
    return
  }

  loading.value = true
  message.value = ''

  try {
    const token = process.client ? localStorage.getItem('auth_token') : null
    
    if (!token) {
      await navigateTo('/login')
      return
    }

    // API call untuk ubah password
    const response = await $fetch('https://leadapiv2.antarjemput.id/api-hotel/reset-password.php', {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      },
      body: {
        current_password: form.value.current_password,
        new_password: form.value.new_password,
      }
    })

    if (response.status === 'success') {
      message.value = 'Password berhasil diubah!'
      messageType.value = 'success'
      form.value = {
        current_password: '',
        new_password: '',
        confirm_password: '',
      }
    } else {
      message.value = response.message || 'Gagal mengubah password'
      messageType.value = 'error'
    }
  } catch (error) {
    message.value = error.data?.message || 'Terjadi kesalahan saat mengubah password'
    messageType.value = 'error'
  } finally {
    loading.value = false
  }
}
</script>


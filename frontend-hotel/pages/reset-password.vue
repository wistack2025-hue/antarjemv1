<template>
  <NuxtLayout name="auth">
    <div class="bg-white rounded-xl shadow-lg p-8">
      <div class="mb-8 text-center">
        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-primary-100 mb-4">
          <LockClosedIcon class="h-6 w-6 text-primary-600" />
        </div>
        <h2 class="text-3xl font-bold text-gray-900">Reset Password</h2>
        <p class="mt-2 text-sm text-gray-600">
          Masukkan password baru untuk akun Anda
        </p>
      </div>

      <form @submit.prevent="handleResetPassword" class="space-y-6">
        <div>
          <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
            Password Baru
          </label>
          <div class="relative">
            <input
              id="password"
              v-model="form.password"
              :type="showPassword ? 'text' : 'password'"
              required
              minlength="8"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors pr-12"
              placeholder="Minimal 8 karakter"
            />
            <button
              type="button"
              @click="showPassword = !showPassword"
              class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
            >
              <EyeIcon v-if="!showPassword" class="w-5 h-5" />
              <EyeSlashIcon v-else class="w-5 h-5" />
            </button>
          </div>
          <p class="mt-1 text-xs text-gray-500">
            Password harus minimal 8 karakter
          </p>
        </div>

        <div>
          <label for="confirmPassword" class="block text-sm font-medium text-gray-700 mb-2">
            Konfirmasi Password Baru
          </label>
          <div class="relative">
            <input
              id="confirmPassword"
              v-model="form.confirmPassword"
              :type="showConfirmPassword ? 'text' : 'password'"
              required
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors pr-12"
              placeholder="Ulangi password baru"
            />
            <button
              type="button"
              @click="showConfirmPassword = !showConfirmPassword"
              class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
            >
              <EyeIcon v-if="!showConfirmPassword" class="w-5 h-5" />
              <EyeSlashIcon v-else class="w-5 h-5" />
            </button>
          </div>
        </div>

        <div v-if="error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
          {{ error }}
        </div>

        <div v-if="success" class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">
          {{ success }}
        </div>

        <button
          type="submit"
          :disabled="loading || !isFormValid"
          class="w-full btn-primary py-3 text-base font-semibold disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <span v-if="loading">Mengatur ulang...</span>
          <span v-else>Reset Password</span>
        </button>
      </form>

      <div class="mt-6 text-center">
        <NuxtLink
          to="/login"
          class="text-sm font-medium text-primary-600 hover:text-primary-500"
        >
          ← Kembali ke login
        </NuxtLink>
      </div>
    </div>
  </NuxtLayout>
</template>

<script setup>
import { ref, computed } from 'vue'
import { LockClosedIcon, EyeIcon, EyeSlashIcon } from '@heroicons/vue/24/outline'
import { useRouter } from 'vue-router'

definePageMeta({
  layout: false,
})

const router = useRouter()
const loading = ref(false)
const error = ref('')
const success = ref('')
const showPassword = ref(false)
const showConfirmPassword = ref(false)

const form = ref({
  password: '',
  confirmPassword: '',
})

const isFormValid = computed(() => {
  return (
    form.value.password.length >= 8 &&
    form.value.password === form.value.confirmPassword
  )
})

const handleResetPassword = async () => {
  loading.value = true
  error.value = ''
  success.value = ''

  // Validasi password match
  if (form.value.password !== form.value.confirmPassword) {
    error.value = 'Password dan konfirmasi password tidak cocok'
    loading.value = false
    return
  }

  // Validasi panjang password
  if (form.value.password.length < 8) {
    error.value = 'Password harus minimal 8 karakter'
    loading.value = false
    return
  }

  try {
    // Simulasi reset password - ganti dengan API call yang sebenarnya
    await new Promise((resolve) => setTimeout(resolve, 1500))

    success.value = 'Password berhasil direset! Mengarahkan ke halaman login...'
    
    // Redirect ke login setelah 2 detik
    setTimeout(() => {
      router.push('/login')
    }, 2000)
  } catch (err) {
    error.value = 'Terjadi kesalahan. Silakan coba lagi.'
  } finally {
    loading.value = false
  }
}
</script>


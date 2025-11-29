<template>
  <NuxtLayout name="auth">
    <div class="bg-white rounded-xl shadow-lg p-8">
      <div class="mb-8 text-center">
        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-primary-100 mb-4">
          <KeyIcon class="h-6 w-6 text-primary-600" />
        </div>
        <h2 class="text-3xl font-bold text-gray-900">Lupa Password</h2>
        <p class="mt-2 text-sm text-gray-600">
          Masukkan email Anda dan kami akan mengirimkan link untuk reset password
        </p>
      </div>

      <form v-if="!emailSent" @submit.prevent="handleForgotPassword" class="space-y-6">
        <div>
          <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
            Email
          </label>
          <input
            id="email"
            v-model="form.email"
            type="email"
            required
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
            placeholder="nama@example.com"
          />
        </div>

        <div v-if="error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
          {{ error }}
        </div>

        <button
          type="submit"
          :disabled="loading"
          class="w-full btn-primary py-3 text-base font-semibold disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <span v-if="loading">Mengirim...</span>
          <span v-else>Kirim Link Reset</span>
        </button>
      </form>

      <!-- Success Message -->
      <div v-else class="text-center space-y-6">
        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100">
          <CheckCircleIcon class="h-8 w-8 text-green-600" />
        </div>
        <div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">Email Terkirim!</h3>
          <p class="text-sm text-gray-600 mb-4">
            Kami telah mengirimkan link reset password ke <strong>{{ form.email }}</strong>
          </p>
          <p class="text-xs text-gray-500">
            Silakan cek inbox email Anda. Jika tidak menemukan email, cek folder spam.
          </p>
        </div>

        <div class="pt-4 border-t border-gray-200 space-y-3">
          <button
            @click="resendEmail"
            :disabled="resendLoading"
            class="w-full btn-secondary py-2 text-sm"
          >
            <span v-if="resendLoading">Mengirim ulang...</span>
            <span v-else>Kirim Ulang Email</span>
          </button>
          <NuxtLink
            to="/login"
            class="block w-full text-center text-sm font-medium text-primary-600 hover:text-primary-500"
          >
            Kembali ke halaman login
          </NuxtLink>
        </div>
      </div>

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
import { ref } from 'vue'
import { KeyIcon, CheckCircleIcon } from '@heroicons/vue/24/outline'

definePageMeta({
  layout: false,
})

const loading = ref(false)
const resendLoading = ref(false)
const error = ref('')
const emailSent = ref(false)

const form = ref({
  email: '',
})

const handleForgotPassword = async () => {
  loading.value = true
  error.value = ''

  try {
    // Simulasi kirim email - ganti dengan API call yang sebenarnya
    await new Promise((resolve) => setTimeout(resolve, 1500))

    // Simulasi validasi email
    if (form.value.email) {
      emailSent.value = true
    } else {
      error.value = 'Email harus diisi'
    }
  } catch (err) {
    error.value = 'Terjadi kesalahan. Silakan coba lagi.'
  } finally {
    loading.value = false
  }
}

const resendEmail = async () => {
  resendLoading.value = true
  try {
    await new Promise((resolve) => setTimeout(resolve, 1000))
    // Email terkirim ulang
  } finally {
    resendLoading.value = false
  }
}
</script>


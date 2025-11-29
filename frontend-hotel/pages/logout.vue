<template>
  <div></div>
</template>

<script setup>
onMounted(() => {
  if (process.client) {
    localStorage.removeItem('auth_token')
    localStorage.removeItem('hotel_data')
    navigateTo('/login')
  }
})
</script>




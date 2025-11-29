export default defineNuxtRouteMiddleware((to, from) => {
  // Cek apakah user sudah login
  if (process.client) {
    const token = localStorage.getItem('auth_token')
    
    // Jika tidak ada token dan mencoba akses halaman yang memerlukan auth
    if (!token && to.path !== '/login' && to.path !== '/register' && to.path !== '/forgot-password' && to.path !== '/reset-password') {
      return navigateTo('/login')
    }
    
    // Jika sudah login dan mencoba akses halaman auth, redirect ke dashboard
    if (token && (to.path === '/login' || to.path === '/register' || to.path === '/forgot-password')) {
      return navigateTo('/')
    }
  } else {
    // Server-side: redirect ke login jika tidak ada token
    // Note: Di production, gunakan cookie atau session untuk SSR
    if (to.path !== '/login' && to.path !== '/register' && to.path !== '/forgot-password' && to.path !== '/reset-password') {
      // Allow access on server, will be checked on client
    }
  }
})


// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
  compatibilityDate: '2025-11-28',
  devtools: { enabled: true },
  vite: {
    assetsInclude: ['**/*.png', '**/*.jpg', '**/*.jpeg']
  },
  app: {
    baseURL: '/',
    head: {
      title: 'Antarjemput.id - Solusi Transportasi Hotel Terintegrasi',
      meta: [
        { charset: 'utf-8' },
        { name: 'viewport', content: 'width=device-width, initial-scale=1' },
        { name: 'description', content: 'Solusi antar jemput berstandar hotel terintegrasi untuk bisnis Anda' }
      ],
      link: [
        { rel: 'stylesheet', href: 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css' },
        { rel: 'preconnect', href: 'https://fonts.googleapis.com' },
        { rel: 'stylesheet', href: 'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap' }
      ]
    }
  },
  runtimeConfig: {
    public: {
      apiBase: 'https://leadapiv2.antarjemput.id/api-landing'
    }
  },
  css: ['~/assets/css/main.css']
})


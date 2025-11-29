<template>
  <div>
    <!-- Header -->
    <header :class="{ scrolled: isScrolled }">
      <div class="container">
        <div class="header-content">
          <div class="logo">
            <img :src="logoImage" alt="Logo Antarjemput.id" />
            <h1>antar<span>jemput</span>.id</h1>
          </div>
          <nav>
            <ul>
              <li><a href="#hero"><i class="fas fa-home"></i> Beranda</a></li>
              <li><a href="#layanankami"><i class="fas fa-hotel"></i> Untuk Hotel</a></li>
              <li><a href="#layanankami"><i class="fas fa-car"></i> Jadi Driver</a></li>
              <li><a href="#tentangkami"><i class="fas fa-info-circle"></i> Tentang Kami</a></li>
            </ul>
          </nav>
          <div class="auth-buttons">
            <a href="https://hotel.antarjemput.id/login" class="login">
              <i class="fas fa-hotel"></i> Hotel Masuk
            </a>
            <a href="https://driver.antarjemput.id/login" class="register">
              <i class="fas fa-car"></i> Driver Masuk
            </a>
          </div>
        </div>
      </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="hero">
      <div class="container">
        <div class="hero-content">
          <div class="hero-text" :class="{ visible: heroVisible }">
            <h2>{{ heroData.judul || 'Perjalanan Aman & Nyaman bersama antarjemput.id' }}</h2>
            <p>{{ heroData.keterangan || 'Solusi antar jemput berstandar hotel terintegrasi untuk bisnis Anda' }}</p>
            <div class="hero-buttons">
              <a href="https://hotel.antarjemput.id/register" class="btn btn-primary">
                <i class="fas fa-hotel"></i> Daftar sebagai Hotel
              </a>
              <a href="https://driver.antarjemput.id/daftar" class="btn btn-outline">
                <i class="fas fa-car"></i> Gabung sebagai Driver
              </a>
            </div>
          </div>
          <div class="hero-image" :class="{ visible: heroVisible }">
            <template v-if="heroImages && heroImages.length > 0">
              <div 
                v-for="(img, index) in heroImages" 
                :key="`hero-img-${index}-${img.id || index}`"
                :class="['hero-slide', `slide-${index + 1}`, { active: currentSlide === index }]"
              >
                <img 
                  :src="getHeroImageUrl(img)" 
                  :alt="`Antarjemput Transportation ${index + 1}`" 
                  @error="handleImageError"
                  loading="lazy"
                >
              </div>
            </template>
            <div v-else class="hero-slide active">
              <img src="https://images.unsplash.com/photo-1564501049412-61c2a3083791?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Antarjemput Transportation" @error="handleImageError">
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section class="features" :class="{ visible: featuresVisible }">
      <div class="container">
        <div class="section-title" :class="{ visible: featuresVisible }">
          <h2>Keunggulan</h2>
          <p>Mengapa memilih layanan antar jemput kami</p>
        </div>
        <div class="features-grid">
          <div 
            v-for="(feature, index) in features" 
            :key="index"
            class="feature-card"
            :class="{ visible: featuresVisible }"
            :style="{ transitionDelay: `${(index + 1) * 0.1}s` }"
          >
            <div class="feature-icon">
              <i :class="['fas', getFeatureIcon(feature.nama_keunggulan)]"></i>
            </div>
            <h3>{{ feature.nama_keunggulan }}</h3>
            <p>{{ feature.keterangan }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Solutions Section -->
    <section class="solutions" id="layanankami" :class="{ visible: solutionsVisible }">
      <div class="container">
        <div class="section-title" :class="{ visible: solutionsVisible }">
          <h2>Layanan Kami</h2>
          <p>Mengapa memilih layanan antar jemput kami</p>
        </div>
        <div class="solutions-grid">
          <!-- Hotel Solution -->
          <div class="solution-card" :class="{ visible: solutionsVisible }">
            <h3>{{ hotelLayanan?.nama_layanan || 'Solusi Transportasi Hotel Mudah' }}</h3>
            <p>{{ hotelLayanan?.layanan || 'Optimalkan Layanan Tamu via Sistem Transportasi Terpercaya' }}</p>
            <ul class="solution-list">
              <li v-for="(item, index) in hotelServices" :key="index">
                <i class="fas fa-check-circle"></i> {{ item.layananhotel }}
              </li>
            </ul>
            <a href="https://hotel.antarjemput.id/register" class="btn btn-primary">
              <i class="fas fa-hotel"></i> Daftar Segera sebagai Hotel
            </a>
          </div>
          
          <!-- Driver Solution -->
          <div class="solution-card" :class="{ visible: solutionsVisible }">
            <h3>{{ driverLayanan?.nama_layanan || 'Penghasilan Ekstra untuk Driver Mitra' }}</h3>
            <p>{{ driverLayanan?.layanan || 'Bergabunglah dengan jaringan driver profesional dan dapatkan penghasilan tambahan.' }}</p>
            <ul class="solution-list">
              <li v-for="(item, index) in driverServices" :key="index">
                <i class="fas fa-check-circle"></i> {{ item.layanandriver }}
              </li>
            </ul>
            <a href="https://driver.antarjemput.id/daftar" class="btn btn-primary">
              <i class="fas fa-car"></i> Daftar Segera sebagai Driver
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Promosi Section -->
    <section class="promosi" :class="{ visible: promosiVisible }">
      <div class="container">
        <div class="section-title" :class="{ visible: promosiVisible }">
          <h2>Promosi Bisnis Anda</h2>
          <p>Tingkatkan visibilitas bisnis Anda dengan beriklan bersama kami</p>
        </div>
        <div class="promosi-grid" :class="{ visible: promosiVisible }">
          <a href="https://rise-revolt.com" target="_blank" class="promosi-card">
            <div class="promosi-image">
              <img src="https://images.unsplash.com/photo-1564501049412-61c2a3083791?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Rise Revolt">
            </div>
            <div class="promosi-content">
              <h3>Rise Revolt</h3>
              <p>Solusi digital untuk bisnis Anda</p>
            </div>
          </a>
          <a href="https://rancangrinakit.com" target="_blank" class="promosi-card">
            <div class="promosi-image">
              <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Rancang Rina Kit">
            </div>
            <div class="promosi-content">
              <h3>Rancang Rina Kit</h3>
              <p>Platform kreatif untuk kebutuhan Anda</p>
            </div>
          </a>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section" :class="{ visible: ctaVisible }">
      <div class="container">
        <div class="cta-content">
          <h2>Siap Memulai Perjalanan Bersama Kami?</h2>
          <p>Bergabunglah dengan ribuan hotel dan driver yang telah mempercayai layanan kami</p>
          <div class="cta-buttons">
            <a href="https://hotel.antarjemput.id/register" class="btn btn-primary btn-large">
              <i class="fas fa-hotel"></i> Daftar sebagai Hotel
            </a>
            <a href="https://driver.antarjemput.id/daftar" class="btn btn-outline btn-large">
              <i class="fas fa-car"></i> Gabung sebagai Driver
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer id="tentangkami" :class="{ visible: footerVisible }">
      <div class="container">
        <div class="footer-content">
          <div class="footer-col footer-info" :class="{ visible: footerVisible }">
            <div class="logo">
              <img :src="logoImage" alt="Logo Antarjemput.id" />
              <h1>antar<span>jemput</span>.id</h1>
            </div>
            <p>{{ footerData.description || 'Solusi transportasi terintegrasi untuk hotel dan penyedia jasa antar jemput profesional.' }}</p>
          </div>
     
          <div class="footer-col testimonial-section" :class="{ visible: footerVisible }">
            <h3 class="testimonial-title">Apa Kata Mitra Kami</h3>
            <div class="testimonial-slider">
              <div 
                v-for="(testimonial, index) in testimonials" 
                :key="index"
                :class="['testimonial', { active: currentTestimonial === index }]"
              >
                <p>"{{ testimonial.testimony }}"</p>
                <p class="author">- {{ testimonial.nama_testimony }}</p>
              </div>
            </div>
          </div>
        </div>
        
        <div class="footer-bottom">
          <p class="copyright" :class="{ visible: footerVisible }">© 2025 Antarjemput.id. Hak Cipta Dilindungi.</p>
          <div class="contact-social-container" :class="{ visible: footerVisible }">
            <div class="contact-info">
              <h4>Kontak Kami</h4>
              <div class="contact-details">
                <div>
                  <i class="fas fa-phone"></i> {{ footerData.phone || '6281938076600' }}<br>
                  <i class="fas fa-envelope"></i> info@antarjemput.id
                </div>
              </div>
            </div>
            <div class="social-container">
              <h4 class="follow-text">Ikuti Kami</h4>
              <div class="social-links">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </footer>

    <a href="https://wa.me/6281938076600" target="_blank" class="whatsapp-float" title="Hubungi via WhatsApp">
      <i class="fab fa-whatsapp"></i>
    </a>
  </div>
</template>

<script setup>
const config = useRuntimeConfig()
const apiBase = config.public.apiBase

// Logo - using public folder
const logoImage = '/logoaj1.png'

// State
const isScrolled = ref(false)
const heroVisible = ref(false)
const featuresVisible = ref(false)
const solutionsVisible = ref(false)
const promosiVisible = ref(false)
const ctaVisible = ref(false)
const footerVisible = ref(false)
const currentSlide = ref(0)
const currentTestimonial = ref(0)

const heroData = ref({})
const heroImages = ref([])
const features = ref([])
const hotelLayanan = ref(null)
const driverLayanan = ref(null)
const hotelServices = ref([])
const driverServices = ref([])
const footerData = ref({})
const testimonials = ref([])

// Fetch Hero Data
const fetchHero = async () => {
  try {
    const { data, error } = await useFetch(`${apiBase}/api-landinghero.php`, {
      server: false
    })
    if (!error.value && data.value?.status === 'success' && data.value.data?.length > 0) {
      heroData.value = data.value.data[0]
    }
  } catch (error) {
    console.error('Error loading hero:', error)
  }
}

// Fetch Hero Images
const fetchHeroImages = async () => {
  try {
    const { data, error } = await useFetch(`${apiBase}/api-landingimgheader.php`, {
      server: false
    })
    if (!error.value && data.value?.status === 'success' && data.value.data) {
      heroImages.value = Array.isArray(data.value.data) ? data.value.data : []
      console.log('Hero images loaded:', heroImages.value)
    } else {
      console.warn('No hero images found or API error:', error.value)
    }
  } catch (error) {
    console.error('Error loading hero images:', error)
  }
}

// Fetch Features
const fetchFeatures = async () => {
  try {
    const { data, error } = await useFetch(`${apiBase}/api-landingkeunggulan.php`, {
      server: false
    })
    if (!error.value && data.value?.status === 'success' && data.value.data) {
      features.value = Array.isArray(data.value.data) ? data.value.data : []
      console.log('Features loaded:', features.value)
    } else {
      console.warn('No features found or API error:', error.value)
      // Fallback data jika API tidak mengembalikan data
      if (!features.value || features.value.length === 0) {
        features.value = [
          {
            nama_keunggulan: 'Layanan Fleksibel',
            keterangan: 'Antar jemput bandara, check in/out hotel, sesuai kebutuhan Anda.'
          },
          {
            nama_keunggulan: 'Mitra Terpercaya',
            keterangan: 'Jaringan driver profesional dan hotel terpercaya di seluruh Indonesia.'
          },
          {
            nama_keunggulan: 'Efisiensi Maksimal',
            keterangan: 'Pemesanan cepat, penjemputan tepat waktu, dan pengelolaan yang terintegrasi.'
          }
        ]
      }
    }
  } catch (error) {
    console.error('Error loading features:', error)
    // Fallback data jika error
    if (!features.value || features.value.length === 0) {
      features.value = [
        {
          nama_keunggulan: 'Layanan Fleksibel',
          keterangan: 'Antar jemput bandara, check in/out hotel, sesuai kebutuhan Anda.'
        },
        {
          nama_keunggulan: 'Mitra Terpercaya',
          keterangan: 'Jaringan driver profesional dan hotel terpercaya di seluruh Indonesia.'
        },
        {
          nama_keunggulan: 'Efisiensi Maksimal',
          keterangan: 'Pemesanan cepat, penjemputan tepat waktu, dan pengelolaan yang terintegrasi.'
        }
      ]
    }
  }
}

// Fetch Solutions
const fetchSolutions = async () => {
  try {
    const [layanan, hotel, driver] = await Promise.all([
      useFetch(`${apiBase}/api-landinglayanan.php`, { server: false }),
      useFetch(`${apiBase}/api-landinglayananhotel.php`, { server: false }),
      useFetch(`${apiBase}/api-landinglayanandriver.php`, { server: false })
    ])
    
    if (!layanan.error.value && layanan.data.value?.status === 'success' && layanan.data.value.data) {
      hotelLayanan.value = layanan.data.value.data.find(l => l.idlayanan === 1)
      driverLayanan.value = layanan.data.value.data.find(l => l.idlayanan === 2)
    }
    
    if (!hotel.error.value && hotel.data.value?.status === 'success' && hotel.data.value.data) {
      hotelServices.value = hotel.data.value.data.slice(0, 3)
    }
    
    if (!driver.error.value && driver.data.value?.status === 'success' && driver.data.value.data) {
      driverServices.value = driver.data.value.data.slice(0, 3)
    }
  } catch (error) {
    console.error('Error loading solutions:', error)
  }
}

// Fetch Footer
const fetchFooter = async () => {
  try {
    const { data, error } = await useFetch(`${apiBase}/api-landingfooter.php`, {
      server: false
    })
    if (!error.value && data.value?.status === 'success' && data.value.data) {
      data.value.data.forEach(item => {
        if (item.idfooter === 1) footerData.value.description = item.footer
        if (item.idfooter === 2) footerData.value.phone = item.footer
      })
    }
  } catch (error) {
    console.error('Error loading footer:', error)
  }
}

// Fetch Testimonials (fallback for now)
const fetchTestimonials = () => {
  testimonials.value = [
    {
      testimony: 'Layanan antarjemput.id sangat membantu operasional hotel kami. Tamu merasa lebih nyaman dengan layanan transportasi yang terintegrasi.',
      nama_testimony: 'Manager Hotel Grand Luxury'
    },
    {
      testimony: 'Sebagai driver, saya sangat terbantu dengan aplikasi ini. Penghasilan lebih terjamin dan rute yang diberikan sangat efisien.',
      nama_testimony: 'Budi, Mitra Driver'
    },
    {
      testimony: 'Sistem yang mudah digunakan dan responsif. Customer service juga sangat membantu ketika ada kendala.',
      nama_testimony: 'Director Hotel Santika'
    }
  ]
}

// Get Hero Image URL
const getHeroImageUrl = (img) => {
  // Cek apakah ada img_url dari API (sudah include full URL)
  if (img.img_url) {
    return img.img_url
  }
  // Cek apakah ada field img (hanya filename)
  if (img.img) {
    return `https://leadapiv2.antarjemput.id/api-landing/img-hero/${img.img}`
  }
  // Fallback jika tidak ada data
  return 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
}

// Handle Image Error
const handleImageError = (event) => {
  console.error('Image failed to load:', event.target.src)
  event.target.src = 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
}

// Get Feature Icon
const getFeatureIcon = (name) => {
  const lowerName = name.toLowerCase()
  if (lowerName.includes('efisiensi')) return 'fa-chart-line'
  if (lowerName.includes('mitra')) return 'fa-handshake'
  if (lowerName.includes('fleksibel')) return 'fa-cogs'
  return 'fa-cog'
}

// Hero Slider
const startHeroSlider = () => {
  setInterval(() => {
    if (heroImages.value.length > 0) {
      currentSlide.value = (currentSlide.value + 1) % heroImages.value.length
    }
  }, 4000)
}

// Testimonial Slider
const startTestimonialSlider = () => {
  setInterval(() => {
    if (testimonials.value.length > 0) {
      currentTestimonial.value = (currentTestimonial.value + 1) % testimonials.value.length
    }
  }, 5000)
}

// Scroll Handler
const handleScroll = () => {
  if (process.client) {
    isScrolled.value = window.scrollY > 50
    
    const triggerPoint = window.innerHeight * 0.8
    const sections = document.querySelectorAll('section, footer')
    
    sections.forEach(section => {
      const sectionTop = section.getBoundingClientRect().top
      if (sectionTop < triggerPoint) {
        if (section.classList.contains('hero')) heroVisible.value = true
        if (section.classList.contains('features')) featuresVisible.value = true
        if (section.classList.contains('solutions')) solutionsVisible.value = true
        if (section.classList.contains('promosi')) promosiVisible.value = true
        if (section.classList.contains('footer')) footerVisible.value = true
      }
    })
  }
}

// Initialize
onMounted(async () => {
  await Promise.all([
    fetchHero(),
    fetchHeroImages(),
    fetchFeatures(),
    fetchSolutions(),
    fetchFooter(),
    fetchTestimonials()
  ])
  
  heroVisible.value = true
  // Set features visible immediately to ensure section shows
  featuresVisible.value = true
  setTimeout(() => {
    solutionsVisible.value = true
    promosiVisible.value = true
    ctaVisible.value = true
    footerVisible.value = true
  }, 500)
  
  if (process.client) {
    startHeroSlider()
    startTestimonialSlider()
    window.addEventListener('scroll', handleScroll)
    handleScroll()
  }
})

onUnmounted(() => {
  if (process.client) {
    window.removeEventListener('scroll', handleScroll)
  }
})
</script>

<style scoped>
/* CSS sudah di-import di nuxt.config.ts */
</style>


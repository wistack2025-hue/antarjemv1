# Nuxt.js Admin Dashboard Template

Template dashboard admin modern dan responsif yang dibangun dengan Nuxt.js 3, Tailwind CSS, dan Heroicons.

## Fitur

- ✨ **Modern UI/UX** - Desain yang bersih dan modern dengan Tailwind CSS
- 📱 **Responsive Design** - Tampilan yang optimal di semua perangkat
- 🎨 **Komponen Siap Pakai** - Sidebar, Header, Cards, dan komponen lainnya
- 🚀 **Nuxt.js 3** - Menggunakan framework Vue.js terbaru
- 🎯 **TypeScript Ready** - Konfigurasi TypeScript sudah disiapkan
- 🔍 **Search Functionality** - Pencarian terintegrasi di header
- 🔐 **Authentication System** - Login, Register, dan Reset Password
- 🛡️ **Route Protection** - Middleware untuk proteksi halaman yang memerlukan login
- 📊 **Dashboard Pages** - Halaman Dashboard, Users, Analytics, Reports, dan Settings

## Halaman yang Tersedia

### Halaman Autentikasi
- **Login** (`/login`) - Halaman masuk dengan validasi form
- **Register** (`/register`) - Halaman pendaftaran akun baru
- **Forgot Password** (`/forgot-password`) - Reset password via email
- **Reset Password** (`/reset-password`) - Halaman untuk mengatur password baru

### Halaman Dashboard (Memerlukan Login)
- **Dashboard** (`/`) - Halaman utama dengan statistik dan aktivitas terbaru
- **Users** (`/users`) - Manajemen pengguna dengan tabel dan filter
- **Analytics** (`/analytics`) - Analitik dan metrik
- **Reports** (`/reports`) - Manajemen laporan
- **Settings** (`/settings`) - Pengaturan profil, keamanan, dan notifikasi

## Instalasi

1. Install dependencies:
```bash
npm install
```

2. Jalankan development server:
```bash
npm run dev
```

3. Buka browser di `http://localhost:3000`

## Build untuk Production

```bash
npm run build
```

Preview production build:
```bash
npm run preview
```

## Struktur Project

```
template/
├── assets/
│   └── css/
│       └── main.css          # Tailwind CSS styles
├── components/
│   ├── AdminHeader.vue       # Header component
│   └── AdminSidebar.vue      # Sidebar navigation
├── layouts/
│   ├── default.vue           # Default layout (dashboard)
│   └── auth.vue              # Auth layout (login/register)
├── middleware/
│   └── auth.ts               # Route protection middleware
├── pages/
│   ├── index.vue             # Dashboard page
│   ├── login.vue             # Login page
│   ├── register.vue          # Register page
│   ├── forgot-password.vue   # Forgot password page
│   ├── reset-password.vue    # Reset password page
│   ├── users.vue             # Users management
│   ├── analytics.vue         # Analytics page
│   ├── reports.vue           # Reports page
│   └── settings.vue          # Settings page
├── app.vue                   # Root component
├── nuxt.config.ts            # Nuxt configuration
├── tailwind.config.js        # Tailwind configuration
└── package.json              # Dependencies
```

## Teknologi yang Digunakan

- **Nuxt.js 3** - Framework Vue.js
- **Tailwind CSS** - Utility-first CSS framework
- **Heroicons** - Icon library
- **TypeScript** - Type safety
- **Vue 3** - Progressive JavaScript framework

## Kustomisasi

### Mengubah Warna Tema

Edit file `tailwind.config.js` untuk mengubah warna primary:

```js
colors: {
  primary: {
    // Ubah warna sesuai kebutuhan
    500: '#0ea5e9',
    600: '#0284c7',
    // ...
  }
}
```

### Menambah Halaman Baru

1. Buat file baru di folder `pages/`
2. Tambahkan route di `components/AdminSidebar.vue` pada array `navigation`

### Menambah Komponen

Buat komponen baru di folder `components/` dan gunakan di halaman atau layout.

## Lisensi

Template ini bebas digunakan untuk proyek pribadi maupun komersial.

## Kontribusi

Silakan buat issue atau pull request jika ingin berkontribusi!


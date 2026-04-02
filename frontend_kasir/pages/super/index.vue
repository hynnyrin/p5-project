<template>
  <div class="min-h-screen bg-gray-50">
    <!-- HEADER -->
    <header class="bg-white shadow-sm border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
          <!-- Logo + Nama Sekolah -->
          <div class="flex items-center space-x-3">
            <img src="/logo.png" alt="Logo SMKN 71" class="h-10 w-10 rounded-full bg-blue-100 p-1" />
            <span class="text-lg font-bold text-gray-900">SMKN 71</span>
          </div>

          <!-- Navigasi Utama -->
          <nav class="hidden md:flex space-x-2">
            <NuxtLink
              to="/super/admin"
              class="px-4 py-2 text-sm font-medium rounded-md transition-colors"
              :class="{
                'bg-blue-600 text-white': $route.path === '/super/admin',
                'bg-blue-100 text-blue-800 hover:bg-blue-200': $route.path !== '/super/admin'
              }"
            >
              Admin
            </NuxtLink>
            <NuxtLink
              to="/super/laporan"
              class="px-4 py-2 text-sm font-medium rounded-md transition-colors"
              :class="{
                'bg-cyan-100 text-cyan-800': $route.path === '/super/laporan',
                'bg-cyan-50 text-cyan-700 hover:bg-cyan-200': $route.path !== '/super/laporan'
              }"
            >
              Laporan
            </NuxtLink>
          </nav>

          <!-- Profil Dropdown -->
          <div class="relative">
            <button
              @click="showDropdown = !showDropdown"
              class="flex items-center space-x-2 bg-gray-100 px-3 py-2 rounded-md"
            >
              <!-- Avatar dari API -->
              <img
                v-if="user.foto_profil"
                :src="user.foto_profil"
                @error="user.foto_profil = null"
                alt="Profile"
                class="h-8 w-8 rounded-full object-cover"
              />
              <div v-else class="bg-gray-200 text-gray-700 rounded-full w-8 h-8 flex items-center justify-center">
                {{ user.name.charAt(0).toUpperCase() }}
              </div>
              <span class="text-sm font-medium">{{ user.name }}</span>
            </button>

            <div
              v-if="showDropdown"
              class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 border border-gray-200 z-10"
            >
              <NuxtLink
                to="/super/profile"
                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
              >
                Profil
              </NuxtLink>
              <button
                @click="logout"
                class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50"
              >
                Log Out
              </button>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Judul Halaman -->
      <div class="mb-8 text-center">
        <h1 class="text-xl font-bold text-gray-800">Pameran SMKN 71</h1>
      </div>

      <!-- SELAMAT DATANG & TOTAL USER (Sesuai Screenshot) -->
      <div class="mb-6 bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between">
          <div>
            <h2 class="text-lg font-bold text-gray-900">Selamat datang, {{ user.name }}! 👋</h2>
            <p class="text-sm text-gray-500">Anda login sebagai super admin</p>
          </div>
          <div class="text-right">
            <p class="text-xs text-gray-500">Total Akun:</p>
            <p class="text-xl font-bold text-blue-600">{{ stats.total_users || 0 }}</p>
          </div>
        </div>
      </div>

      <!-- Loading -->
      <div v-if="loading" class="text-center py-10">
        <p class="text-gray-500">Memuat data dashboard...</p>
      </div>

      <!-- Statistik Cards (Sesuai Screenshot) -->
      <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto">
        <!-- Card 1: Total Pendapatan -->
        <div class="bg-white rounded-xl shadow-md p-5 border-l-4 border-blue-500">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500">Total Pendapatan</p>
              <p class="text-2xl font-bold mt-1">{{ formatRupiah(stats.total_pendapatan) }}</p>
              <p class="text-xs text-gray-500">Hari ini</p>
            </div>
            <div class="text-blue-500">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08-.402 2.598-1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.598-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>
        </div>

        <!-- Card 2: Rata-rata Transaksi -->
        <div class="bg-white rounded-xl shadow-md p-5 border-l-4 border-purple-500">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500">Rata-rata Transaksi</p>
              <p class="text-2xl font-bold mt-1">{{ formatRupiah(stats.rata_rata_transaksi) }}</p>
              <p class="text-xs text-gray-500">Per transaksi</p>
            </div>
            <div class="text-purple-500">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
              </svg>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const showDropdown = ref(false)
const loading = ref(true)

// Struktur data statis untuk contoh, akan diganti dengan data dari API
const stats = ref({
  total_pendapatan: 0,
  rata_rata_transaksi: 0,
  total_users: 0
})

const user = ref({
  name: 'Admin',
  foto_profil: null
})

// ⭐ FUNGSI BARU: Ambil data user dari API untuk foto profil
const fetchCurrentUser = async () => {
  try {
    const userId = localStorage.getItem('user_id')
    if (!userId) return

    const response = await fetch(`http://localhost:8000/api/admin/${userId}`)
    const userData = await response.json()

    // Set nama
    user.value.name = userData.username || 'Admin'

    // Set foto profil dengan path yang benar
    if (userData.gambar) {
      // Jika gambar berisi path (misal: admin/foto.jpg), gunakan /storage/
      if (userData.gambar.includes('/')) {
        user.value.foto_profil = `http://localhost:8000/storage/${userData.gambar}`
      } else {
        // Jika hanya nama file, asumsikan disimpan di storage/admin/
        user.value.foto_profil = `http://localhost:8000/storage/admin/${userData.gambar}`
      }
    } else {
      user.value.foto_profil = null
    }
  } catch (err) {
    console.error('Gagal memuat data pengguna:', err)
    user.value.name = 'Admin'
    user.value.foto_profil = null
  }
}

onMounted(() => {
  if (process.client) {
    const userRole = localStorage.getItem('user_role')
    const userId = localStorage.getItem('user_id')
    
    if (userRole !== 'super_admin' || !userId) {
      router.push('/')
      return
    }

    // ⭐ GANTI: Ambil data user sebenarnya dari API untuk foto profil
    fetchCurrentUser()
  }

  fetchDashboardStats()
})

const fetchDashboardStats = async () => {
  try {
    const response = await $fetch('http://localhost:8000/api/dashboard-stats')
    
    // ❗️ PERBAIKAN UTAMA: HAPUS PERKALIAN DENGAN 1000
    // Asumsikan API sudah mengembalikan angka dalam satuan ribu atau juta yang benar
    stats.value = {
      total_pendapatan: response.total_pendapatan, // Jangan dikalikan 1000!
      rata_rata_transaksi: response.rata_rata_transaksi, // Jangan dikalikan 1000!
      total_users: response.total_users
    }

  } catch (err) {
    console.error('Gagal memuat statistik:', err)
    stats.value = {
      total_pendapatan: 0,
      rata_rata_transaksi: 0,
      total_users: 0
    }
  } finally {
    loading.value = false
  }
}

const logout = () => {
  if (!confirm('Apakah Anda yakin ingin keluar?')) {
    return
  }
  
  if (process.client) {
    localStorage.removeItem('user_role')
    localStorage.removeItem('user_id')
    localStorage.removeItem('user_avatar')
    localStorage.removeItem('user_name')
  }
  
  alert('Anda telah keluar dari sistem.')
  router.push('/')
}

const formatRupiah = (angka) => {
  if (angka === null || angka === undefined || angka === '') {
    return 'Rp 0'
  }

  let cleanNumber = angka
  if (typeof angka === 'string') {
    cleanNumber = angka.replace(/[^0-9]/g, '')
  }

  const number = parseInt(cleanNumber)

  if (isNaN(number)) {
    return 'Rp 0'
  }

  return 'Rp ' + number.toLocaleString('id-ID', {
    minimumFractionDigits: 0,
    maximumFractionDigits: 0
  })
}
</script>
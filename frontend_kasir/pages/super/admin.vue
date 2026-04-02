<template>
  <div class="min-h-screen bg-gray-50">
    <!-- HEADER -->
    <header class="bg-white border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
          <!-- Logo -->
          <div class="flex items-center space-x-3">
            <img src="/logo.png" alt="Logo SMKN 71" class="h-10 w-auto" />
            <span class="text-lg font-semibold text-gray-900">SMKN 71</span>
          </div>

          <!-- Navigasi Utama -->
          <nav class="hidden md:flex space-x-1">
            <NuxtLink
              to="/super/admin"
              class="px-4 py-2 text-sm font-medium rounded-md transition-colors"
              :class="{
                'bg-blue-50 text-blue-700 border border-blue-100': route.path === '/super/admin',
                'text-gray-600 hover:bg-gray-100': route.path !== '/super/admin'
              }"
            >
              Manajemen Akun
            </NuxtLink>
            <NuxtLink
              to="/super/laporan"
              class="px-4 py-2 text-sm font-medium rounded-md transition-colors"
              :class="{
                'bg-blue-50 text-blue-700 border border-blue-100': route.path === '/super/laporan',
                'text-gray-600 hover:bg-gray-100': route.path !== '/super/laporan'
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
      <div class="mb-6">
        <button
          @click="goToHome"
          class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800 font-medium"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
          Kembali ke Beranda
        </button>
      </div>

      <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Manajemen Akun</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola semua akun kasir</p>
      </div>

      <!-- Filter Status -->
      <div class="mb-6 flex flex-wrap gap-4">
        <button
          @click="filterStatus = ''"
          :class="{ 'bg-blue-100 text-blue-800': filterStatus === '', 'bg-gray-100 text-gray-700': filterStatus !== '' }"
          class="px-4 py-2 rounded-md text-sm font-medium transition-colors"
        >
          Semua
        </button>
        <button
          @click="filterStatus = 'off'"
          :class="{ 'bg-yellow-100 text-yellow-800': filterStatus === 'off', 'bg-gray-100 text-gray-700': filterStatus !== 'off' }"
          class="px-4 py-2 rounded-md text-sm font-medium transition-colors"
        >
          Menunggu Verifikasi
        </button>
        <button
          @click="filterStatus = 'on'"
          :class="{ 'bg-green-100 text-green-800': filterStatus === 'on', 'bg-gray-100 text-gray-700': filterStatus !== 'on' }"
          class="px-4 py-2 rounded-md text-sm font-medium transition-colors"
        >
          Aktif
        </button>
        <button
          @click="filterStatus = 'blokir'"
          :class="{ 'bg-red-100 text-red-800': filterStatus === 'blokir', 'bg-gray-100 text-gray-700': filterStatus !== 'blokir' }"
          class="px-4 py-2 rounded-md text-sm font-medium transition-colors"
        >
          Diblokir
        </button>
      </div>

      <!-- Grid Akun -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <div
          v-for="admin in filteredAccounts"
          :key="admin.id"
          class="bg-white rounded-lg border border-gray-200 shadow-sm hover:shadow-md transition-shadow p-4"
        >
          <!-- Avatar + Nama -->
          <div class="flex items-center mb-3">
            <img
  v-if="admin.gambar"
  :src="admin.gambar_url || getImageUrl(admin.gambar)"
  alt="Foto"
  class="w-10 h-10 rounded-full object-cover"
  @error="handleImageError($event)"
/>
<div 
  v-else 
  class="bg-gray-200 rounded-full w-10 h-10 flex items-center justify-center text-sm font-medium text-gray-600"
>
  {{ admin.username.charAt(0).toUpperCase() }}
</div>
            <div class="ml-3">
              <h3 class="font-medium text-gray-900">{{ admin.username }}</h3>
              <p class="text-xs text-gray-500">{{ admin.email }}</p>
            </div>
          </div>

          <!-- Level & Status -->
          <div class="mb-4">
            <div class="flex items-center justify-between">
              <span class="text-xs font-medium px-2 py-1 rounded-full"
                :class="{
                  'bg-blue-100 text-blue-800': admin.level === 'super_admin',
                  'bg-indigo-100 text-indigo-800': admin.level === 'kasir',
                }"
              >
                {{ admin.level }}
              </span>
              <span class="text-xs font-medium px-2 py-1 rounded-full"
                :class="{
                  'bg-yellow-100 text-yellow-800': admin.status === 'off',
                  'bg-green-100 text-green-800': admin.status === 'on',
                  'bg-red-100 text-red-800': admin.status === 'blokir'
                }"
              >
                {{ admin.status }}
              </span>
            </div>
          </div>

          <!-- Aksi: Edit selalu ada (untuk kasir) -->
          <div class="mb-3" v-if="admin.level === 'kasir'">
            <button
              @click="openEditModal(admin)"
              class="w-full text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded hover:bg-gray-200"
            >
              Edit Data
            </button>
          </div>

          <!-- Aksi Sesuai Status -->
          <div class="flex flex-wrap gap-1">
            <button
              v-if="admin.status === 'on'"
              @click="deactivate(admin.id)"
              class="w-full text-xs bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600"
            >
              Nonaktifkan
            </button>

            <button
              v-else-if="admin.status === 'off'"
              @click="activate(admin.id)"
              class="w-full text-xs bg-green-500 text-white px-2 py-1 rounded hover:bg-green-600"
            >
              Aktifkan
            </button>

            <button
              v-else-if="admin.status === 'blokir'"
              @click="activate(admin.id)"
              class="w-full text-xs bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600"
            >
              Buka Blokir
            </button>
          </div>
        </div>
      </div>

      <!-- Tidak Ada Data -->
      <div v-if="filteredAccounts.length === 0" class="text-center py-12 text-gray-500">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h6v6H9v-6z" />
        </svg>
        <p>Tidak ada akun yang sesuai.</p>
      </div>
    </main>

    <!-- MODAL EDIT -->
    <div v-if="editModalOpen" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center p-4 z-50">
      <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Edit Akun {{ editingAdmin.username }}</h3>
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Foto Profil</label>
            <div class="flex items-center gap-3">
              <img
                v-if="editingAdmin.gambarPreview"
                :src="editingAdmin.gambarPreview"
                alt="Preview"
                class="w-12 h-12 rounded-full object-cover"
              />
              <span v-else class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center">👤</span>
              <input
                type="file"
                accept="image/*"
                @change="handleImageUpload"
                class="text-sm text-gray-600"
              />
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input
              v-model="editingAdmin.email"
              type="email"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
            <input
              v-model="editingAdmin.username"
              type="text"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
            <input
              v-model="editingAdmin.password"
              type="password"
              placeholder="Kosongkan jika tidak ingin mengubah"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
            />
          </div>
        </div>
        <div class="mt-6 flex justify-end gap-3">
          <button
            @click="editModalOpen = false"
            class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200"
          >
            Batal
          </button>
          <button
            @click="saveEdit"
            :disabled="loading"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
          >
            <span v-if="loading">Menyimpan...</span>
            <span v-else>Simpan</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'

const router = useRouter()
const route = useRoute()
const allAccounts = ref([])
const filterStatus = ref('')
const showDropdown = ref(false)
const editModalOpen = ref(false)
const editingAdmin = ref({})
const deletionTimers = ref({})
const loading = ref(false)

// ⭐ Diperbaiki: user kini diambil dari API
const user = ref({
  name: 'Admin',
  foto_profil: null,
  level: ''
})

// ⭐ FUNGSI BARU: Ambil data user yang sedang login
const fetchCurrentUser = async () => {
  try {
    const userId = localStorage.getItem('user_id')
    if (!userId) return

    const response = await fetch(`http://localhost:8000/api/admin/${userId}`)
    const userData = await response.json()

    user.value.name = userData.username || 'Admin'
    user.value.level = userData.level || ''

    // Tentukan URL gambar dengan benar
    if (userData.gambar) {
      // Jika berisi path (misal: admin/foto.jpg), gunakan /storage/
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

    // ⭐ Ambil data user sebenarnya dari API
    fetchCurrentUser()
  }

  fetchAccounts()
})

const scheduleAutoDelete = (accountId) => {
  if (deletionTimers.value[accountId]) {
    clearTimeout(deletionTimers.value[accountId])
  }

  const account = allAccounts.value.find(acc => acc.id === accountId)
  if (account && account.status === 'off') {
    deletionTimers.value[accountId] = setTimeout(async () => {
      try {
        await $fetch(`http://localhost:8000/api/admin/${accountId}`, {
          method: 'DELETE'
        })
        allAccounts.value = allAccounts.value.filter(acc => acc.id !== accountId)
        delete deletionTimers.value[accountId]
      } catch (err) {
        console.error('Gagal menghapus akun:', err)
        alert('Gagal menghapus akun secara otomatis')
      }
    }, 10000)
  }
}

const fetchAccounts = async () => {
  try {
    const response = await $fetch('http://localhost:8000/api/admin')
    allAccounts.value = response

    Object.keys(deletionTimers.value).forEach(id => {
      clearTimeout(deletionTimers.value[id])
    })
    deletionTimers.value = {}

    allAccounts.value.forEach(acc => {
      if (acc.status === 'off') {
        scheduleAutoDelete(acc.id)
      }
    })
  } catch (err) {
    alert('Gagal memuat daftar akun')
  }
}

const filteredAccounts = computed(() => {
  const currentUserId = localStorage.getItem('user_id')
  let list = allAccounts.value
  if (currentUserId) {
    list = list.filter(acc => acc.id != currentUserId)
  }
  if (filterStatus.value) {
    list = list.filter(acc => acc.status === filterStatus.value)
  }
  return list
})

// Tambahkan di dalam <script setup>
const getImageUrl = (imageName) => {
  if (!imageName) return null
  if (imageName.startsWith('http')) return imageName
  return `http://localhost:8000/storage/${imageName}`
}

const handleImageError = (event) => {
  console.error('Gagal load gambar:', event.target.src)
  event.target.style.display = 'none'
}

const handleImageUpload = (event) => {
  const file = event.target.files[0]
  if (file) {
    const reader = new FileReader()
    reader.onload = (e) => {
      editingAdmin.value.gambarPreview = e.target.result
      editingAdmin.value.gambarFile = file
    }
    reader.readAsDataURL(file)
  }
}

const openEditModal = (admin) => {
  editingAdmin.value = {
    id: admin.id,
    username: admin.username,
    email: admin.email,
    password: '',
    gambar: admin.gambar,
    gambarPreview: admin.gambar ? `http://localhost:8000/storage/${admin.gambar}` : null,
    gambarFile: null
  }
  editModalOpen.value = true
}

const saveEdit = async () => {
  loading.value = true
  try {
    const formData = new FormData()
    formData.append('username', editingAdmin.value.username)
    formData.append('email', editingAdmin.value.email)
    if (editingAdmin.value.password) {
      formData.append('password', editingAdmin.value.password)
    }
    if (editingAdmin.value.gambarFile) {
      formData.append('gambar', editingAdmin.value.gambarFile)
    }

    await $fetch(`http://localhost:8000/api/admin/${editingAdmin.value.id}`, {
      method: 'POST',
      body: formData
    })

    alert('Data akun berhasil diperbarui!')
    editModalOpen.value = false
    await fetchAccounts()
  } catch (err) {
    console.error('Error:', err)
    alert('Gagal memperbarui data: ' + (err.message || 'Cek koneksi API'))
  } finally {
    loading.value = false
  }
}

const deactivate = async (id) => {
  if (!confirm('Nonaktifkan akun ini?')) return
  try {
    await $fetch(`http://localhost:8000/api/admin/${id}/deactivate`, { method: 'PUT' })
    fetchAccounts()
  } catch (err) {
    alert(err?.data?.message || 'Gagal menonaktifkan akun')
  }
}

const activate = async (id) => {
  if (!confirm('Aktifkan akun ini?')) return
  try {
    await $fetch(`http://localhost:8000/api/admin/${id}/activate`, { method: 'PUT' })
    fetchAccounts()
  } catch (err) {
    alert(err?.data?.message || 'Gagal mengaktifkan akun')
  }
}

const logout = () => {
  if (!confirm('Apakah Anda yakin ingin keluar?')) return
  
  if (process.client) {
    localStorage.removeItem('user_role')
    localStorage.removeItem('user_id')
    // Tidak perlu simpan user_avatar atau user_name
  }
  
  alert('Anda telah keluar dari sistem.')
  router.push('/')
}

const goToHome = () => {
  router.push('/super')
}

onUnmounted(() => {
  Object.keys(deletionTimers.value).forEach(id => {
    clearTimeout(deletionTimers.value[id])
  })
})
</script>
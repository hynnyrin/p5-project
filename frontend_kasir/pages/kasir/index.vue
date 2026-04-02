<template>
  <div class="kasir-app">
    <!-- Header -->
    <header class="app-header">
      <div class="header-left">
        <img src="/logo.png" alt="Logo SMK" class="logo-img" />
        <div class="header-text">
          <div class="line1">Kasir SMK</div>
          <div class="line2">Negeri 71</div>
        </div>
      </div>

      <div class="header-right" @click="toggleDropdown" ref="userDropdown">
        <!-- ✅ Ikon keranjang biru Shopee-style -->
        <router-link to="/kasir/keranjang" class="cart-icon">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#1677ff" stroke-width="2">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 12.39A2 2 0 0 0 9.62 15h9.76a2 2 0 0 0 1.94-1.61L23 6H6"></path>
          </svg>
        </router-link>

        <div class="user-info">
          <span>{{ userName }}</span>
          <img
            :src="userAvatar"
            alt="Profile"
            class="avatar"
            @error="fallbackAvatar"
          />
          <div v-if="showDropdown" class="dropdown-menu">
            <button @click="goToProfile">Profil</button>
            <button @click="logout">Logout</button>
          </div>
        </div>
      </div>
    </header>

    <!-- Layout Utama -->
    <div class="app-layout">
      <!-- Sidebar — DINAMIS DENGAN menuItems -->
      <aside class="sidebar">
        <nav>
          <router-link
            v-for="item in menuItems"
            :key="item.path"
            :to="item.path"
            :exact="item.exact"
            :class="['menu-item', isActive(item.path) ? 'active' : '']"
          >
            <svg class="menu-icon" :class="{ 'active-icon': isActive(item.path) }" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <!-- Ikon Folder -->
              <path v-if="item.icon === 'folder'" d="M5 8h14V6H5v2z"/>
              <path v-if="item.icon === 'folder'" d="M5 8v10c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V8H5z"/>

              <!-- Ikon Produk -->
              <path v-if="item.icon === 'produk'" d="M9 17H5c-1.1 0-2-.9-2-2V9c0-1.1.9-2 2-2h4m14 12v-2M9 17v-2m14 2H9M9 7h14v2H9V7z"/>

              <!-- Ikon Transaksi -->
              <rect v-if="item.icon === 'transaksi'" x="2" y="5" width="20" height="14" rx="2" ry="2"/>
              <path v-if="item.icon === 'transaksi'" d="M6 10h12v4H6z"/>

              <!-- Ikon Laporan -->
              <path v-if="item.icon === 'laporan'" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9M9 9a2 2 0 00-2-2H5a2 2 0 00-2 2v6h8z"/>
              <path v-if="item.icon === 'laporan'" d="M15 19h2a2 2 0 002-2v-6a2 2 0 00-2-2h-2M15 9h2M15 9a2 2 0 00-2-2H9a2 2 0 00-2 2v6h8z"/>
            </svg>
            <span>{{ item.label }}</span>
          </router-link>
        </nav>
      </aside>

      <main class="main-content">
  <h2>Kategori</h2>
  <div class="category-grid">
    <div v-for="kat in paginatedKategori" :key="kat.id" class="category-card">
      <img :src="kat.gambar || '/placeholder.png'" :alt="kat.nama" />
      <h3>{{ kat.kategori }}</h3>
      <div class="actions">
        <button @click.stop="editKategori(kat.id)">Edit</button>
        <button @click="hapusKategori(kat.id)" class="delete">Hapus</button>
      </div>
    </div>

    <router-link to="/kasir/tambah" class="category-card add-new">
      <div class="add-icon">+</div>
      <span>Tambah Kategori</span>
    </router-link>
  </div>

  <!-- Pagination -->
  <div v-if="totalPages > 1" class="pagination-controls mt-6 flex justify-center items-center gap-2">
    <button
      @click="goToPage(currentPage - 1)"
      :disabled="currentPage === 1"
      class="px-3 py-1 rounded border border-gray-300 bg-white disabled:opacity-50"
    >
      «
    </button>

    <button
      v-for="page in totalPages"
      :key="page"
      @click="goToPage(page)"
      :class="[
        'px-3 py-1 rounded border',
        currentPage === page
          ? 'bg-blue-600 text-white border-blue-600'
          : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50'
      ]"
    >
      {{ page }}
    </button>

    <button
      @click="goToPage(currentPage + 1)"
      :disabled="currentPage === totalPages"
      class="px-3 py-1 rounded border border-gray-300 bg-white disabled:opacity-50"
    >
      »
    </button>
  </div>
</main>
    </div>

    <!-- MODAL EDIT KATEGORI -->
    <div v-if="showEditModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[1000]">
      <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6">
        <h3 class="text-lg font-bold mb-4">Edit Kategori</h3>

        <!-- Preview Gambar -->
        <div v-if="imagePreview || editingCategory.gambar" class="flex justify-center mb-4">
          <div class="relative">
            <img
              :src="imagePreview || `http://localhost:8000/storage/${editingCategory.gambar}`"
              alt="Preview"
              class="w-24 h-24 object-cover rounded-lg border"
            />
            <button
              @click="removePhoto"
              class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center"
            >
              &times;
            </button>
          </div>
        </div>

        <!-- Input Nama -->
        <div class="mb-4">
          <label class="block text-sm font-medium mb-1">Nama Kategori</label>
          <input
            v-model="editingCategory.kategori"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg"
            placeholder="Nama kategori"
          />
        </div>

        <!-- Input Gambar -->
        <div class="mb-6">
          <label class="block text-sm font-medium mb-1">Ganti Gambar (opsional)</label>
          <input
            type="file"
            accept="image/*"
            @change="handleFileUpload"
            class="w-full text-sm text-gray-500"
          />
        </div>

        <!-- Tombol -->
        <div class="flex justify-end space-x-3">
          <button @click="closeEditModal" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded">
            Batal
          </button>
          <button @click="submitEdit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Simpan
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

// Menu Sidebar Dinamis
const menuItems = [
  { path: '/kasir', label: 'Kategori', icon: 'folder', exact: true },
  { path: '/kasir/produk', label: 'Produk', icon: 'produk', exact: true },
  { path: '/kasir/transaksi', label: 'Transaksi', icon: 'transaksi', exact: false },
  { path: '/kasir/laporan', label: 'Laporan', icon: 'laporan', exact: false }
]

// Helper: cek active route
function isActive(path) {
  if (path === '/kasir') {
    return route.path === path
  }
  return route.path.startsWith(path)
}

// Data Kategori
const kategoriList = ref([])
const showEditModal = ref(false)
const editingCategory = ref({
  id: null,
  kategori: '',
  gambar: null
})
const imagePreview = ref(null)
const selectedFile = ref(null)

// User Info
const userName = ref('Kasir')
const userAvatar = ref('/login.png')

// Dropdown
const userDropdown = ref(null)
const showDropdown = ref(false)

onMounted(() => {
  loadUserProfile()
  getKategori()
  document.addEventListener('click', clickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', clickOutside)
})

function loadUserProfile() {
  const name = localStorage.getItem('user_name') || 'Kasir'
  const avatarPath = localStorage.getItem('user_avatar')
  userName.value = name
  userAvatar.value = avatarPath
    ? `http://localhost:8000/storage/${avatarPath}`
    : '/login.png'
}

function fallbackAvatar() {
  userAvatar.value = '/logo.jpg'
}

function toggleDropdown() {
  showDropdown.value = !showDropdown.value
}

function goToProfile() {
  showDropdown.value = false
  router.push('/kasir/profile')
}

function logout() {
  showDropdown.value = false
  localStorage.clear()
  router.push('/')
}

function clickOutside(e) {
  if (showDropdown.value && userDropdown.value && !userDropdown.value.contains(e.target)) {
    showDropdown.value = false
  }
}

function getKategori() {
  fetch("http://localhost:8000/api/kategori")
    .then(res => res.json())
    .then(data => {
      kategoriList.value = data.data || []
    })
    .catch(err => {
      console.error("Error:", err)
      alert('Gagal memuat kategori.')
    })
}

function editKategori(id) {
  const kat = kategoriList.value.find(k => k.id === id)
  if (kat) {
    editingCategory.value = { ...kat }
    imagePreview.value = kat.gambar || null
    selectedFile.value = null
    showEditModal.value = true
  }
}

function hapusKategori(id) {
  // Cek apakah ada produk di kategori ini (apa pun stoknya)
  fetch(`http://localhost:8000/api/produk?kategori_id=${id}`)
    .then(res => {
      if (!res.ok) throw new Error('Gagal memuat produk')
      return res.json()
    })
    .then(data => {
      const produkList = data.data || []
      
      // 🔴 Jika ada minimal 1 produk → larang hapus
      if (produkList.length > 0) {
        alert('Tidak bisa menghapus kategori karena masih ada produk yang terkait.')
        return
      }

      // ✅ Tidak ada produk → boleh hapus
      if (!confirm('Yakin hapus kategori ini?')) return

      fetch(`http://localhost:8000/api/kategori/${id}`, { method: 'DELETE' })
        .then(res => {
          if (res.ok) {
            kategoriList.value = kategoriList.value.filter(k => k.id !== id)
            alert('Kategori berhasil dihapus.')
          } else {
            alert('Gagal menghapus kategori.')
          }
        })
        .catch(() => {
          alert('Terjadi kesalahan saat menghapus.')
        })
    })
    .catch(err => {
      console.error('Error saat cek produk:', err)
      alert('Gagal memeriksa produk terkait. Coba lagi.')
    })
}

function handleFileUpload(event) {
  const file = event.target.files[0]
  if (file) {
    selectedFile.value = file
    const reader = new FileReader()
    reader.onload = e => {
      imagePreview.value = e.target.result
    }
    reader.readAsDataURL(file)
  }
}

function removePhoto() {
  selectedFile.value = null
  imagePreview.value = null
}

function submitEdit() {
  const formData = new FormData()
  formData.append('kategori', editingCategory.value.kategori)
  if (selectedFile.value) {
    formData.append('gambar', selectedFile.value)
  }
  formData.append('_method', 'PUT')

  fetch(`http://localhost:8000/api/kategori/${editingCategory.value.id}`, {
    method: 'POST',
    body: formData
  })
    .then(res => {
      if (res.ok) {
        alert('Kategori berhasil diperbarui!')
        getKategori()
        closeEditModal()
      } else {
        return res.json().then(errorData => {
          throw new Error(errorData.message || 'Gagal memperbarui kategori.')
        })
      }
    })
    .catch(err => {
      console.error('Error:', err)
      alert(err.message)
    })
}

function closeEditModal() {
  showEditModal.value = false
  selectedFile.value = null
  imagePreview.value = null
}

// Tambahkan di dalam <script setup>
const currentPage = ref(1)
const itemsPerPage = 5

const paginatedKategori = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage
  const end = start + itemsPerPage
  return kategoriList.value.slice(start, end)
})

const totalPages = computed(() => {
  return Math.ceil(kategoriList.value.length / itemsPerPage)
})

function goToPage(page) {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page
  }
}
</script>

<style scoped>
.kasir-app {
  min-height: 100vh;
  background: #F7F4D5; /* Beige */
  display: flex;
  flex-direction: column;
  font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
  color: #0A3323; /* Dark Green */
}

/* === Header Style dengan Dark Green === */
.app-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 18px 32px;
  background: #0A3323; /* Dark Green */
  color: #F7F4D5; /* Beige */
  position: sticky;
  top: 0;
  z-index: 100;
  box-shadow: 0 2px 12px rgba(10, 51, 35, 0.15);
}

.header-left {
  display: flex;
  align-items: center;
  gap: 18px;
}

.logo-img {
  width: 44px;
  height: 44px;
  border-radius: 10px;
  object-fit: cover;
  background: #F7F4D5; /* Beige */
  padding: 6px;
  border: 1px solid #D3968C; /* Rosy Brown */
}

.header-text .line1 {
  font-weight: 700;
  font-size: 22px;
  color: #F7F4D5; /* Beige */
  margin: 0;
  letter-spacing: -0.5px;
}

.header-text .line2 {
  font-size: 16px;
  color: #D3968C; /* Rosy Brown */
  margin: 0;
  font-weight: 500;
}

.header-right {
  display: flex;
  align-items: center;
  gap: 20px;
  position: relative;
}

/* Ikon Keranjang - Gaya Natural */
.cart-icon {
  width: 42px;
  height: 42px;
  border-radius: 12px;
  background: #F7F4D5; /* Beige */
  display: flex;
  align-items: center;
  justify-content: center;
  text-decoration: none;
  transition: all 0.25s ease;
  border: 1px solid #D3968C; /* Rosy Brown */
}

.cart-icon:hover {
  background: #E6E0D5; /* Slightly darker beige */
  transform: scale(1.05);
  border-color: #839958; /* Moss Green */
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
}

.cart-icon svg {
  width: 24px;
  height: 24px;
  stroke: #0A3323; /* Dark Green */
  stroke-width: 2;
}

.user-info {
  display: flex;
  align-items: center;
  gap: 12px;
  cursor: pointer;
  padding: 10px 16px;
  border-radius: 12px;
  background: #F0E9D2; /* Lighter Beige */
  transition: all 0.2s ease;
  border: 1px solid #D3968C; /* Rosy Brown */
}

.user-info:hover {
  background: #E6E0D5;
  border-color: #839958; /* Moss Green */
}

.user-info span {
  font-size: 15px;
  font-weight: 500;
  color: #0A3323; /* Dark Green */
}

.avatar {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid #F7F4D5; /* Beige */
  box-shadow: 0 2px 6px rgba(10, 51, 35, 0.1);
}

.dropdown-menu {
  position: absolute;
  top: 50px;
  right: 0;
  background: white;
  border: 1px solid #D3968C; /* Rosy Brown */
  border-radius: 12px;
  box-shadow: 0 8px 24px rgba(10, 51, 35, 0.12);
  min-width: 160px;
  z-index: 1000;
  overflow: hidden;
  backdrop-filter: blur(4px);
}

.dropdown-menu button {
  display: block;
  width: 100%;
  padding: 14px 18px;
  background: none;
  border: none;
  text-align: left;
  cursor: pointer;
  font-size: 14px;
  color: #0A3323; /* Dark Green */
  transition: all 0.2s ease;
  font-weight: 500;
  letter-spacing: 0.2px;
}

.dropdown-menu button:hover {
  background: #F7F4D5; /* Beige */
  color: #105666; /* Midnight Green */
  border-left: 3px solid #839958; /* Moss Green */
}

/* === Layout Utama === */
.app-layout {
  display: flex;
  flex: 1;
  height: calc(100vh - 78px);
  background: #F7F4D5; /* Beige */
}

/* === Sidebar dengan Moss Green === */
.sidebar {
  width: 240px;
  background: #F7F4D5; /* Beige */
  border-right: 1px solid #D3968C; /* Rosy Brown */
  padding: 24px 0;
  height: 100%;
  overflow-y: auto;
  box-shadow: 2px 0 12px rgba(10, 51, 35, 0.04);
}

.sidebar nav {
  padding: 0 12px;
}

.sidebar .menu-item {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 14px 22px;
  color: #0A3323; /* Dark Green */
  text-decoration: none;
  font-weight: 500;
  font-size: 15px;
  transition: all 0.25s ease;
  border-radius: 10px;
  margin-bottom: 4px;
}

.sidebar .menu-item:hover {
  background: #F0E9D2; /* Lighter Beige */
  color: #105666; /* Midnight Green */
}

.sidebar .menu-item.active {
  background: #839958; /* Moss Green */
  color: #0A3323; /* Dark Green */
  font-weight: 600;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
  border-left: 3px solid #105666; /* Midnight Green */
}

.menu-icon {
  width: 24px;
  height: 24px;
  stroke: currentColor;
  stroke-width: 2;
  transition: stroke 0.2s ease;
}

.sidebar .menu-item.active .menu-icon {
  stroke: #0A3323; /* Dark Green */
}

/* === Main Content === */
.main-content {
  flex: 1;
  padding: 32px;
  background: #F7F4D5; /* Beige */
  overflow-y: auto;
}

.main-content h2 {
  font-size: 26px;
  font-weight: 700;
  color: #105666; /* Midnight Green */
  margin: 0 0 28px 0;
  padding-bottom: 12px;
  border-bottom: 2px solid #D3968C; /* Rosy Brown */
  letter-spacing: -0.5px;
}

/* === Grid Kategori - Natural Style === */
.category-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 24px;
}

.category-card {
  background: white;
  border-radius: 14px;
  padding: 22px;
  text-align: center;
  box-shadow: 0 4px 16px rgba(10, 51, 35, 0.08);
  border: 1px solid #D3968C; /* Rosy Brown */
  transition: all 0.3s ease;
  cursor: pointer;
  position: relative;
  overflow: hidden;
}

.category-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(10, 51, 35, 0.12);
  border-color: #839958; /* Moss Green */
}

.category-card img {
  width: 100%;
  height: 130px;
  object-fit: cover;
  border-radius: 12px;
  margin-bottom: 18px;
  background: #F0E9D2; /* Lighter Beige */
  transition: transform 0.3s ease;
}

.category-card:hover img {
  transform: scale(1.03);
}

.category-card h3 {
  font-size: 16px;
  font-weight: 600;
  margin: 12px 0;
  color: #0A3323; /* Dark Green */
  min-height: 44px;
  display: flex;
  align-items: center;
  justify-content: center;
  line-height: 1.4;
  letter-spacing: -0.2px;
}

.actions {
  display: flex;
  justify-content: center;
  gap: 12px;
  margin-top: 16px;
}

.actions button {
  padding: 8px 16px;
  font-size: 13px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.25s ease;
  flex: 1;
}

/* Tombol Edit - Moss Green */
.actions button:first-child {
  background: #839958; /* Moss Green */
  color: #0A3323; /* Dark Green */
  border: 1px solid #839958; /* Moss Green */
}

.actions button:first-child:hover {
  background: #758D4F; /* Slightly darker Moss Green */
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
}

/* Tombol Hapus - Rosy Brown */
.actions button.delete {
  background: #D3968C; /* Rosy Brown */
  color: #0A3323; /* Dark Green */
  border: 1px solid #D3968C; /* Rosy Brown */
}

.actions button.delete:hover {
  background: #C4837A; /* Slightly darker Rosy Brown */
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(211, 150, 140, 0.15);
}

/* Tombol Tambah Kategori */
.add-new {
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  text-decoration: none;
  color: #0A3323; /* Dark Green */
  border: 2px dashed #D3968C; /* Rosy Brown */
  border-radius: 14px;
  height: 190px;
  background: #F0E9D2; /* Lighter Beige */
  transition: all 0.3s ease;
}

.add-new:hover {
  background: #E6E0D5;
  border-color: #839958; /* Moss Green */
  color: #105666; /* Midnight Green */
  transform: scale(1.02);
}

.add-icon {
  font-size: 38px;
  font-weight: bold;
  margin-bottom: 12px;
  color: #839958; /* Moss Green */
}

/* === Pagination - Natural Style === */
.pagination-controls {
  margin-top: 36px;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 10px;
}

.pagination-controls button {
  padding: 10px 16px;
  font-size: 14px;
  font-weight: 500;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s ease;
  min-width: 42px;
  letter-spacing: 0.2px;
}

.pagination-controls button:disabled {
  opacity: 0.4;
  cursor: not-allowed;
}

.pagination-controls button:not(:disabled):hover {
  background: #F7F4D5; /* Beige */
  color: #105666; /* Midnight Green */
  transform: translateY(-1px);
  box-shadow: 0 2px 6px rgba(131, 153, 88, 0.15);
}

.pagination-controls button.bg-blue-600 {
  background: #839958; /* Moss Green */
  color: #0A3323; /* Dark Green */
  border: 1px solid #839958; /* Moss Green */
  box-shadow: 0 2px 6px rgba(131, 153, 88, 0.1);
}

.pagination-controls button.bg-white {
  background: white;
  color: #0A3323; /* Dark Green */
  border: 1px solid #D3968C; /* Rosy Brown */
}

.pagination-controls button.bg-white:hover {
  background: #F7F4D5; /* Beige */
  border-color: #839958; /* Moss Green */
  color: #105666; /* Midnight Green */
}

/* === Modal Edit - Natural Style === */
.fixed.inset-0 {
  backdrop-filter: blur(8px);
}

.fixed.inset-0 .bg-white {
  border-radius: 16px;
  box-shadow: 0 12px 48px rgba(10, 51, 35, 0.18);
  border: 1px solid #D3968C; /* Rosy Brown */
}

.fixed.inset-0 h3 {
  color: #105666; /* Midnight Green */
  border-bottom: 2px solid #D3968C; /* Rosy Brown */
  padding-bottom: 14px;
}

.fixed.inset-0 label {
  color: #0A3323; /* Dark Green */
  font-weight: 500;
}

.fixed.inset-0 input[type="text"] {
  border: 1px solid #D3968C; /* Rosy Brown */
  transition: border-color 0.25s ease;
}

.fixed.inset-0 input[type="text"]:focus {
  border-color: #839958; /* Moss Green */
  outline: none;
  box-shadow: 0 0 0 3px rgba(131, 153, 88, 0.2);
}

.fixed.inset-0 .bg-blue-600 {
  background: #839958; /* Moss Green */
  color: #0A3323; /* Dark Green */
  border: 1px solid #839958; /* Moss Green */
  font-weight: 500;
}

.fixed.inset-0 .bg-blue-600:hover {
  background: #758D4F; /* Slightly darker Moss Green */
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
}

.fixed.inset-0 .text-gray-600 {
  color: #0A3323; /* Dark Green */
  font-weight: 500;
}

.fixed.inset-0 .hover\:bg-gray-100:hover {
  background: #F7F4D5; /* Beige */
  color: #105666; /* Midnight Green */
}
</style>
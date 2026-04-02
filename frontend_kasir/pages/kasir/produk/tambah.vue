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
        <router-link to="/kasir/transaksi/keranjang" class="cart-icon">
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

      <!-- Konten -->
      <main class="main-content">
        <div class="form-container">
          <h2 class="form-title">Tambah Produk</h2>

          <!-- Upload Foto Produk -->
          <div class="upload-section">
            <div class="avatar-preview">
              <img :src="imagePreview || '/placeholder.png'" alt="Preview" class="avatar-img" />
            </div>
            <label for="upload-photo" class="btn-upload">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
              </svg>
              Unggah Foto Produk
            </label>
            <input id="upload-photo" type="file" accept="image/*" @change="handleFileUpload" class="hidden" />
          </div>

          <!-- Form Input -->
          <div class="form-group">
            <label for="nama">Nama Produk</label>
            <input
              id="nama"
              v-model="form.nama"
              type="text"
              placeholder="Contoh: poster layanan masyarakat"
              class="form-input"
            />
          </div>

          <div class="form-group">
            <label for="kategori">Kategori</label>
            <select
              id="kategori"
              v-model="form.kategori_id"
              class="form-select"
            >
              <option value="">Pilih Kategori</option>
              <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                {{ cat.kategori }}
              </option>
            </select>
          </div>

          <div class="form-group">
            <label for="ketersediaan">Ketersediaan</label>
            <select
              id="ketersediaan"
              v-model="form.ketersediaan"
              class="form-select"
            >
              <option value="">Pilih Ketersediaan</option>
              <option value="tersedia">Tersedia</option>
              <option value="tidak_tersedia">Tidak Tersedia (Pre-Order)</option>
            </select>
          </div>

          <div class="form-group">
            <label for="modal">Modal</label>
            <input
              id="modal"
              v-model.number="form.modal"
              type="number"
              min="0"
              placeholder="Contoh: 30000"
              class="form-input"
            />
          </div>

          <div class="form-group">
  <label for="stok">Stok</label>

 <!-- ✅ YANG BARU (tanpa :disabled) -->
<input
  id="stok"
  v-model.number="form.stok"
  type="number"
  min="0"
  placeholder="Contoh: 44"
  class="form-input"
/>
<div v-if="form.ketersediaan === 'tidak_tersedia'" class="text-xs text-blue-600 mt-1">
  * Masukkan jumlah stok yang tersedia untuk Pre-Order.
</div>
</div>

          <div class="form-group">
            <label for="harga_jual">Harga Jual</label>
            <input
              id="harga_jual"
              v-model.number="form.harga_jual"
              type="number"
              min="0"
              placeholder="Contoh: 50000"
              class="form-input"
            />
          </div>

          <div class="form-group">
            <label for="keuntungan">Keuntungan</label>
            <input
              id="keuntungan"
              v-model.number="form.keuntungan"
              type="number"
              min="0"
              placeholder="Akan otomatis terisi"
              class="form-input"
              @focus="isKeuntunganEdited = true"
            />
          </div>

          <div class="form-group">
  <label for="estimasi">Estimasi</label>

  <!-- ✅ Hapus :disabled pada select estimasi -->
<select
  id="estimasi"
  v-model="form.estimasi"
  class="form-select"
>
  <option value="">Pilih Estimasi</option>
  <option value="langsung_ambil">Langsung Ambil</option>
  <option value="menunggu_7_hari">Menunggu 7 Hari</option>
</select>
  <div v-if="form.ketersediaan === 'tidak_tersedia'" class="text-xs text-blue-600 mt-1">
    * Untuk Pre-Order, estimasi otomatis diatur Menunggu 7 Hari.
  </div>
</div>

          <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea
              id="deskripsi"
              v-model="form.deskripsi"
              rows="4"
              placeholder="Masukkan deskripsi produk..."
              class="form-textarea"
            ></textarea>
          </div>

          <!-- Barcode Section -->
          <div class="form-group">
            <label for="barcode">Barcode</label>
            <div class="barcode-container">
              <canvas
                ref="barcodeCanvas"
                class="barcode-canvas"
                v-if="form.barcode"
              ></canvas>
              <div v-else class="text-gray-500 text-sm">Barcode akan otomatis dibuat saat disimpan</div>
              <div v-if="form.barcode" class="text-center mt-1 text-xs text-gray-600">
                {{ form.barcode }}
              </div>
            </div>
          </div>

          <!-- Tombol -->
          <div class="form-actions">
            <button @click="$router.back()" class="btn-cancel">Batal</button>
            <button @click="submitForm" :disabled="loading" class="btn-save">
              <span v-if="loading">Menyimpan...</span>
              <span v-else>Simpan Produk</span>
            </button>
          </div>
        </div>
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch, nextTick } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import JsBarcode from 'jsbarcode'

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

// ✅ Inisialisasi semua angka sebagai number (0), bukan string
const form = ref({
  nama: '',
  kategori_id: '',
  ketersediaan: '',
  modal: 0,
  stok: 0,
  harga_jual: 0,
  keuntungan: 0,
  estimasi: '',
  deskripsi: '',
  gambar: null,
  barcode: null // ✅ Tambahkan barcode
})

// Ref untuk canvas barcode
const barcodeCanvas = ref(null)

const isKeuntunganEdited = ref(false)
const categories = ref([])
const imagePreview = ref(null)
const loading = ref(false)
const showDropdown = ref(false)
const userName = ref('Kasir')
const userAvatar = ref('/logo.png')

// 🔥 Hitung keuntungan otomatis
watch(
  () => [form.value.modal, form.value.harga_jual],
  () => {
    if (!isKeuntunganEdited.value) {
      const modal = form.value.modal || 0
      const harga = form.value.harga_jual || 0
      form.value.keuntungan = Math.max(0, harga - modal)
    }
  },
  { immediate: true } // ⬅ hitung saat pertama kali
)

// 🔄 Otomatis atur estimasi saat ketersediaan berubah
watch(
  () => form.value.ketersediaan,
  (newVal) => {
    if (newVal === 'tidak_tersedia') {
      // Otomatis set estimasi ke menunggu_7_hari untuk Pre-Order
      form.value.estimasi = 'menunggu_7_hari';
    }
    // Jika kembali ke 'tersedia', biarkan user pilih manual
  },
  { immediate: false }
)

// Fungsi render barcode
const renderBarcode = (canvasRef, barcodeText) => {
  if (!canvasRef || !barcodeText) return
  try {
    JsBarcode(canvasRef, barcodeText, {
      format: "CODE128",
      lineColor: "#000",
      width: 2,
      height: 50,
      displayValue: true,
      fontSize: 12,
      textMargin: 5,
      margin: 5
    });
  } catch (err) {
    console.error("Gagal render barcode:", err);
  }
}

// --- Methods ---
const loadUserProfile = () => {
  const name = localStorage.getItem('user_name') || 'Kasir'
  const avatarPath = localStorage.getItem('user_avatar')
  userName.value = name
  userAvatar.value = avatarPath
    ? `http://localhost:8000/storage/${avatarPath}`
    : '/logo.png'
}

const fallbackAvatar = () => {
  userAvatar.value = '/logo.png'
}

const getCategories = async () => {
  try {
    const res = await fetch("http://localhost:8000/api/kategori")
    const data = await res.json()
    categories.value = data.data || []
  } catch (err) {
    console.error("Error:", err)
    alert('Gagal memuat kategori.')
  }
}


// ✅ Fungsi cek duplikat nama produk
const checkProductNameExists = async (namaProduk) => {
  try {
    const response = await fetch(`http://localhost:8000/api/produk?nama_produk=${encodeURIComponent(namaProduk)}`)
    const data = await response.json()
    // Jika ada data, berarti sudah ada produk dengan nama tersebut
    return data.data && data.data.length > 0
  } catch (err) {
    console.error('Error saat cek duplikat:', err)
    return false // Asumsikan tidak duplikat jika error
  }
}

const handleFileUpload = (event) => {
  const file = event.target.files[0]
  if (file) {
    form.value.gambar = file
    const reader = new FileReader()
    reader.onload = (e) => {
      imagePreview.value = e.target.result
    }
    reader.readAsDataURL(file)
  }
}

const submitForm = async () => {
  // Validasi dasar
  if (!form.value.nama.trim() || !form.value.kategori_id) {
    alert('Nama produk dan kategori wajib diisi.')
    return
  }

  // ✅ CEK DUPLIKAT NAMA PRODUK
  const isDuplicate = await checkProductNameExists(form.value.nama.trim())
  if (isDuplicate) {
    alert('Nama produk sudah digunakan. Silakan gunakan nama lain.')
    return
  }

  // Lanjutkan proses simpan
  const barcode = 'PROD-' + Date.now().toString().slice(-8)
  form.value.barcode = barcode
  loading.value = true

  const formData = new FormData()
  formData.append('nama_produk', form.value.nama.trim())
  formData.append('fid_kategori', form.value.kategori_id)
  formData.append('ketersediaan', form.value.ketersediaan || 'tersedia')
  formData.append('modal', form.value.modal)
  formData.append('stok', form.value.stok)
  formData.append('harga_jual', form.value.harga_jual)
  formData.append('keuntungan', form.value.keuntungan)
  formData.append('estimasi', form.value.estimasi || '')
  formData.append('deskripsi', form.value.deskripsi || '')
  formData.append('barcode', form.value.barcode)

  if (form.value.gambar) {
    formData.append('gambar', form.value.gambar)
  }

  try {
    const response = await fetch("http://localhost:8000/api/produk", {
      method: 'POST',
      body: formData
    })

    if (response.ok) {
      alert('Produk berhasil ditambahkan!')
      router.push('/kasir/produk')
    } else {
      const errData = await response.json().catch(() => ({}))
      throw new Error(errData.message || 'Gagal menambahkan produk.')
    }
  } catch (err) {
    console.error('Error:', err)
    alert(`Terjadi kesalahan: ${err.message || err.toString()}`)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  loadUserProfile()
  getCategories()
})

// Dropdown
const userDropdown = ref(null)

function toggleDropdown() {
  showDropdown.value = !showDropdown.value
}

function clickOutside(e) {
  if (showDropdown.value && userDropdown.value && !userDropdown.value.contains(e.target)) {
    showDropdown.value = false
  }
}

onMounted(() => {
  document.addEventListener('click', clickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', clickOutside)
})
</script>

<style scoped>
.kasir-app {
  min-height: 100vh;
  background: #F7F4D5; /* Beige */
  display: flex;
  flex-direction: column;
  font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
}

/* === Header === */
.app-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 18px 32px;
  background: white;
  border-bottom: 1px solid #D3968C; /* Rosy Brown */
  position: sticky;
  top: 0;
  z-index: 100;
  box-shadow: 0 2px 12px rgba(10, 51, 35, 0.06);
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
  padding: 4px;
  border: 1px solid #D3968C; /* Rosy Brown */
}

.header-text .line1 {
  font-weight: 700;
  font-size: 20px;
  color: #0A3323; /* Dark Green */
  margin: 0;
  letter-spacing: -0.5px;
}

.header-text .line2 {
  font-size: 16px;
  color: #5a6c8d;
  margin: 0;
  font-weight: 500;
}

.header-right {
  display: flex;
  align-items: center;
  gap: 20px;
  position: relative;
}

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
  background: #F0E9D2;
  transform: scale(1.05);
  border-color: #839958; /* Moss Green */
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.15);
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
  position: relative;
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
  box-shadow: 0 2px 6px rgba(10, 51, 35, 0.08);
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
}

.sidebar {
  width: 240px;
  background: #F7F4D5; /* Beige */
  border-right: 1px solid #D3968C; /* Rosy Brown */
  padding: 24px 0;
  height: 100%;
  overflow-y: auto;
  box-shadow: 2px 0 12px rgba(10, 51, 35, 0.04);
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
  background: #F0E9D2;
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

.sidebar .menu-item:hover .menu-icon {
  stroke: #105666; /* Midnight Green */
}

/* === Main Content === */
.main-content {
  flex: 1;
  padding: 32px;
  background: #F7F4D5; /* Beige */
  overflow-y: auto;
}

.form-container {
  max-width: 600px;
  margin: 0 auto;
  padding: 32px;
  background: white;
  border-radius: 14px;
  border: 1px solid #D3968C; /* Rosy Brown */
  box-shadow: 0 6px 24px rgba(10, 51, 35, 0.08);
}

.form-title {
  font-size: 24px;
  font-weight: 700;
  color: #105666; /* Midnight Green */
  text-align: center;
  margin-bottom: 28px;
  letter-spacing: -0.5px;
}

/* === Upload Section === */
.upload-section {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-bottom: 28px;
}

.avatar-preview {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  overflow: hidden;
  margin-bottom: 12px;
  border: 2px solid #D3968C; /* Rosy Brown */
  background: #F7F4D5; /* Beige */
}

.avatar-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.btn-upload {
  display: inline-flex;
  align-items: center;
  padding: 10px 20px;
  background: #839958; /* Moss Green */
  color: #0A3323; /* Dark Green */
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.25s ease;
  border: 1px solid #839958; /* Moss Green */
  box-shadow: 0 2px 6px rgba(131, 153, 88, 0.15);
}

.btn-upload:hover {
  background: #758D4F;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
}

.btn-upload svg {
  width: 16px;
  height: 16px;
  margin-right: 6px;
}

.hidden {
  display: none;
}

/* === Form Groups === */
.form-group {
  margin-bottom: 24px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #0A3323; /* Dark Green */
  font-size: 14px;
  letter-spacing: -0.2px;
}

.form-input,
.form-select,
.form-textarea {
  width: 100%;
  padding: 12px 14px;
  border: 1px solid #D3968C; /* Rosy Brown */
  border-radius: 8px;
  font-size: 14px;
  transition: all 0.25s ease;
  background: #F7F4D5; /* Beige */
  color: #0A3323; /* Dark Green */
}

.form-input:focus,
.form-select:focus,
.form-textarea:focus {
  outline: none;
  border-color: #839958; /* Moss Green */
  background: white;
  box-shadow: 0 0 0 3px rgba(131, 153, 88, 0.15);
}

.form-select {
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%230A3323' viewBox='0 0 24 24'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 10px center;
  background-size: 16px;
}

.form-textarea {
  resize: vertical;
}

/* === Helper Text === */
.text-xs.text-blue-600.mt-1 {
  font-size: 12px;
  color: #839958; /* Moss Green */
  margin-top: 6px;
  font-weight: 500;
}

/* === Form Actions === */
.form-actions {
  display: flex;
  gap: 16px;
  justify-content: flex-end;
  margin-top: 32px;
}

.btn-cancel {
  padding: 12px 24px;
  background: #F7F4D5; /* Beige */
  color: #0A3323; /* Dark Green */
  border: 1px solid #D3968C; /* Rosy Brown */
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.25s ease;
  flex: 1;
}

.btn-cancel:hover {
  background: #F0E9D2;
  border-color: #839958; /* Moss Green */
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.15);
}

.btn-save {
  padding: 12px 24px;
  background: #839958; /* Moss Green */
  color: #0A3323; /* Dark Green */
  border: 1px solid #839958; /* Moss Green */
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.25s ease;
  flex: 1;
}

.btn-save:hover:not(:disabled) {
  background: #758D4F;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
}

.btn-save:disabled {
  opacity: 0.5;
  cursor: not-allowed;
  background: #D3968C; /* Rosy Brown */
  border-color: #D3968C; /* Rosy Brown */
}

/* === Barcode Styles === */
.barcode-container {
  border: 1px solid #D3968C; /* Rosy Brown */
  border-radius: 8px;
  padding: 12px;
  background: #F7F4D5; /* Beige */
  text-align: center;
}

.barcode-canvas {
  width: 100%;
  height: 60px;
}
</style>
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

      <!-- Konten -->
      <main class="main-content">
        <div class="header-actions">
          <h2 class="text-xl font-semibold text-gray-800">Produk</h2>
          <div class="action-controls flex items-center gap-3">
            <select v-model="filterCategory" class="filter-select">
              <option value="">Semua Kategori</option>
              <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.kategori }}</option>
            </select>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Cari produk..."
              class="search-input"
            />
            <button @click="$router.push('/kasir/produk/tambah')" class="btn-add">
              + Tambah
            </button>
          </div>
        </div>

        <!-- Grid Produk -->
        <div class="product-grid">
          <div v-for="prod in paginatedProducts" :key="prod.id" class="product-card">
            <!-- Status Label -->
<div :class="getProductStatus(prod).color" class="inline-block px-2 py-0.5 rounded-full text-xs font-medium mt-1">
  {{ getProductStatus(prod).label }}
</div>
            
            <div class="product-image">
              <img :src="resolveImageUrl(prod.gambar)" :alt="prod.nama_produk" />
            </div>
            <div class="product-info">
              <h3 class="text-sm font-medium text-gray-800 truncate">{{ prod.nama_produk }}</h3>
              <p class="price text-sm font-medium text-blue-600">Rp {{ formatPrice(prod.harga_jual) }}</p>

              <!-- ✅ Tambahkan tampilan stok di sini -->
<p class="text-xs text-gray-600 mt-1">
  Stok: {{ prod.stok }}
</p>

              <div class="actions flex justify-center gap-1.5 mt-2">
  <button @click="editProduct(prod.id)" class="btn-edit">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
    </svg>
  </button>
  <button 
    @click="deleteProduct(prod.id)" 
    :class="[
      'btn-delete',
      getProductStatus(prod).label === 'Habis' ? 'bg-red-500 hover:bg-red-600' : '',
      getProductStatus(prod).label === 'Pre-Order' ? 'bg-gray-400 hover:bg-gray-500 cursor-not-allowed' : ''
    ]"
    :disabled="prod.stok > 0 && prod.ketersediaan === 'tersedia'"
  >
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
    </svg>
  </button>
  <button @click="addToCartManual(prod)" class="btn-cart">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
    </svg>
  </button>
  <button @click="viewProduct(prod.id)" class="btn-view">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4 icon-eye">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
    </svg>
  </button>
</div>
</div>
          </div>
        </div>

        <!-- Pagination Controls -->
        <div v-if="totalPages > 1" class="pagination-controls mt-6 flex justify-center items-center gap-1">
          <button
            @click="goToPage(currentPage - 1)"
            :disabled="currentPage === 1"
            class="px-3 py-1.5 rounded-md border border-gray-300 bg-white text-gray-700 disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50"
          >
            «
          </button>

          <button
            v-for="page in totalPages"
            :key="page"
            @click="goToPage(page)"
            :class="[
              'px-3 py-1.5 rounded-md text-sm font-medium transition-colors',
              currentPage === page
                ? 'bg-blue-600 text-white border-blue-600'
                : 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50'
            ]"
          >
            {{ page }}
          </button>

          <button
            @click="goToPage(currentPage + 1)"
            :disabled="currentPage === totalPages"
            class="px-3 py-1.5 rounded-md border border-gray-300 bg-white text-gray-700 disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50"
          >
            »
          </button>
        </div>
      </main>
    </div>

    <!-- Modal Edit / View Produk -->
    <div v-if="showEditModal" class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-[1000] p-4">
      <div class="bg-white rounded-lg shadow-xl w-full max-w-md flex flex-col max-h-[90vh] overflow-hidden">
        <h3 class="text-lg font-semibold p-5 pb-3 border-b border-gray-100">
          {{ isViewMode ? 'Lihat Produk' : 'Edit Produk' }}
        </h3>

        <div class="flex-1 overflow-y-auto p-5">
          <!-- Preview Gambar -->
          <div v-if="editingProduct.gambar || imagePreview" class="flex justify-center mb-4">
            <div class="relative inline-block">
              <img
                :src="resolveImageUrl(imagePreview || editingProduct.gambar)"
                alt="Preview"
                class="w-20 h-20 object-cover rounded-md border"
              />
              <button
                v-if="!isViewMode"
                @click="removePhoto"
                class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs"
              >
                ×
              </button>
            </div>
          </div>

          <!-- Form Fields -->
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
              <input
                v-model="editingProduct.nama_produk"
                type="text"
                :class="['w-full px-3 py-2 border rounded-md', isViewMode ? 'bg-gray-50 border-gray-200' : 'border-gray-300 focus:ring-1 focus:ring-blue-500 focus:border-blue-500']"
                :readonly="isViewMode"
                placeholder="Nama produk"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Harga Jual</label>
              <input
                v-model.number="editingProduct.harga_jual"
                type="number"
                :class="['w-full px-3 py-2 border rounded-md', isViewMode ? 'bg-gray-50 border-gray-200' : 'border-gray-300 focus:ring-1 focus:ring-blue-500 focus:border-blue-500']"
                :readonly="isViewMode"
                placeholder="Harga jual"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Modal</label>
              <input
                v-model.number="editingProduct.modal"
                type="number"
                :class="['w-full px-3 py-2 border rounded-md', isViewMode ? 'bg-gray-50 border-gray-200' : 'border-gray-300 focus:ring-1 focus:ring-blue-500 focus:border-blue-500']"
                :readonly="isViewMode"
                placeholder="Modal"
              />
            </div>

            <div>
  <label class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
  
  <!-- Mode View -->
<div v-if="isViewMode">
  <div class="w-full px-3 py-2 border rounded-md bg-gray-50 border-gray-200 text-gray-700">
    {{ editingProduct.stok }}
  </div>
</div>
  
  <!-- Mode Edit - Tampilan berbeda untuk pre-order -->
<!-- Mode Edit - Stok bisa diisi untuk semua jenis ketersediaan -->
<input
  v-model.number="editingProduct.stok"
  type="number"
  class="w-full px-3 py-2 border rounded-md border-gray-300 focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
  placeholder="Stok"
/>
<div class="text-xs text-gray-500 mt-1">
  * Untuk Pre-Order, stok yang dimasukkan adalah estimasi jumlah yang bisa diterima
</div>

</div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Keuntungan</label>
              <input
                v-model.number="editingProduct.keuntungan"
                type="number"
                :class="['w-full px-3 py-2 border rounded-md', isViewMode ? 'bg-gray-50 border-gray-200' : 'border-gray-300 focus:ring-1 focus:ring-blue-500 focus:border-blue-500']"
                :readonly="isViewMode"
                placeholder="Keuntungan"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
              <select
                v-model="editingProduct.fid_kategori"
                :class="['w-full px-3 py-2 border rounded-md', isViewMode ? 'bg-gray-50 border-gray-200' : 'border-gray-300 focus:ring-1 focus:ring-blue-500 focus:border-blue-500']"
                :disabled="isViewMode"
              >
                <option value="">Pilih Kategori</option>
                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.kategori }}</option>
              </select>
            </div>

            <!-- Ketersediaan dengan radio hitam -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Ketersediaan</label>
              <div class="flex items-center gap-4">
                <label class="flex items-center">
                  <input type="radio" v-model="editingProduct.ketersediaan" value="tersedia" :disabled="isViewMode" class="h-4 w-4 accent-black" />
                  <span class="ml-2 text-sm text-gray-700">Tersedia</span>
                </label>
                <label class="flex items-center">
  <input type="radio" v-model="editingProduct.ketersediaan" value="tidak_tersedia" :disabled="isViewMode" class="h-4 w-4 accent-black" />
  <span class="ml-2 text-sm text-gray-700">Tidak Tersedia (Pre-Order)</span>
</label>
              </div>
            </div>

            <!-- Estimasi dengan radio hitam -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Estimasi</label>
              <div class="flex items-center gap-4">
                <label class="flex items-center">
                  <input type="radio" v-model="editingProduct.estimasi" value="langsung_ambil" :disabled="isViewMode" class="h-4 w-4 accent-black" />
                  <span class="ml-2 text-sm text-gray-700">Langsung Ambil</span>
                </label>
                <label class="flex items-center">
                  <input type="radio" v-model="editingProduct.estimasi" value="menunggu_7_hari" :disabled="isViewMode" class="h-4 w-4 accent-black" />
                  <span class="ml-2 text-sm text-gray-700">Menunggu 7 Hari</span>
                </label>
              </div>
              <div v-if="!isViewMode && editingProduct.ketersediaan === 'tidak_tersedia'" class="text-xs text-blue-600 mt-1">
  * Pre-Order: estimasi otomatis "Menunggu 7 Hari".
</div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
              <textarea
                v-model="editingProduct.deskripsi"
                rows="3"
                :class="['w-full px-3 py-2 border rounded-md', isViewMode ? 'bg-gray-50 border-gray-200' : 'border-gray-300 focus:ring-1 focus:ring-blue-500 focus:border-blue-500']"
                :readonly="isViewMode"
                placeholder="Deskripsi produk"
              ></textarea>
            </div>

            <!-- Barcode hanya muncul di mode Lihat -->
            <div v-if="isViewMode" class="mt-2">
              <label class="block text-sm font-medium text-gray-700 mb-1">Barcode</label>
              <div class="border border-gray-300 rounded-md p-3 bg-white">
                <canvas
                  ref="barcodeCanvas"
                  class="w-full h-16"
                  v-if="editingProduct.barcode"
                ></canvas>
                <div v-else class="text-gray-500 text-sm">Belum ada barcode</div>
                <div v-if="editingProduct.barcode" class="text-center mt-1 text-xs text-gray-600">
                  {{ editingProduct.barcode }}
                </div>
              </div>
            </div>

            <!-- Upload Gambar -->
            <div v-if="!isViewMode">
              <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Gambar (opsional)</label>
              <input
                type="file"
                accept="image/*"
                @change="handleFileUpload"
                class="w-full text-sm text-gray-600 file:mr-2 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
              />
            </div>
          </div>
        </div>

        <!-- Tombol -->
        <div class="px-5 py-4 bg-gray-50 flex justify-end gap-3 rounded-b-lg">
          <button @click="closeEditModal" class="px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-200 rounded-md">
            {{ isViewMode ? 'Tutup' : 'Batal' }}
          </button>
          <button
            v-if="!isViewMode"
            @click="submitEdit"
            class="px-3 py-1.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md shadow-sm"
          >
            Simpan
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, nextTick, watch } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import JsBarcode from 'jsbarcode'

const router = useRouter()
const route = useRoute()

const getProductStatus = (prod) => {
  if (prod.ketersediaan === 'tidak_tersedia') {
    return { label: 'Pre-Order', color: 'bg-yellow-100 text-yellow-800' }
  } else if (prod.stok <= 0) {
    return { label: 'Habis', color: 'bg-red-100 text-red-800' }
  } else {
    return { label: 'Tersedia', color: 'bg-green-100 text-green-800' }
  }
}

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

// Data
const products = ref([])
const categories = ref([])
const showDropdown = ref(false)
const userName = ref('Kasir')
const userAvatar = ref('/logo.png')
const currentPage = ref(1)
const itemsPerPage = 5

const filterCategory = ref('')
const searchQuery = ref('')

const showEditModal = ref(false)
const isViewMode = ref(false)
const editingProduct = ref({
  id: null,
  nama_produk: '',
  stok: 0,
  modal: 0,
  harga_jual: 0,
  keuntungan: 0,
  fid_kategori: null,
  gambar: null,
  deskripsi: '',
  ketersediaan: 'tersedia',
  estimasi: 'langsung_ambil',
  barcode: null
})
const imagePreview = ref(null)
const selectedFile = ref(null)

// 🔻 BARCODE SCAN - VARIABEL
let barcodeBuffer = ''
let barcodeTimer = null

onMounted(() => {
  loadUserProfile()
  getCategories()
  getProducts()
  document.addEventListener('click', clickOutside)
  document.addEventListener('keypress', handleBarcodeInput)
})


onUnmounted(() => {
  document.removeEventListener('click', clickOutside)
  document.removeEventListener('keypress', handleBarcodeInput)
})


// 🔻 FUNGSI TAMBAH KE KERANJANG - DIPERBAIKI UNTUK PRE-ORDER
function addToCart(product, stokSaatIni) {
  // ✅ PRE-ORDER: abaikan pengecekan stok (stok tidak terbatas)
  if (product.ketersediaan !== 'tidak_tersedia') {
    if (stokSaatIni <= 0) {
      alert('Stok produk habis! Tidak bisa menambahkan ke keranjang.')
      return false
    }
  }

  let cart = JSON.parse(localStorage.getItem('cart') || '[]')
  const existing = cart.find(item => item.id === product.id)

  if (existing) {
    // ✅ PRE-ORDER: tidak ada batas stok
    if (product.ketersediaan !== 'tidak_tersedia' && existing.quantity >= stokSaatIni) {
      alert('Stok tidak mencukupi untuk menambahkan lagi.')
      return false
    }
    existing.quantity += 1
    existing.total = existing.quantity * existing.harga_jual
  } else {
    cart.push({
      id: product.id,
      nama_produk: product.nama_produk,
      harga_jual: product.harga_jual,
      modal: product.modal,
      gambar: product.gambar,
      quantity: 1,
      total: product.harga_jual,
      stok_total: stokSaatIni,
      is_preorder: product.ketersediaan === 'tidak_tersedia' // ✅ Tandai sebagai pre-order
    })
  }

  localStorage.setItem('cart', JSON.stringify(cart))
  return true
}

// 🔻 FUNGSI TAMBAH MANUAL - DIPERBAIKI
function addToCartManual(product) {
  // ✅ PRE-ORDER: BOLEH dimasukkan ke keranjang tanpa alert penghalang
  const success = addToCart(product, product.stok)
  if (success) {
    // ✅ Tampilkan pesan khusus untuk pre-order
    if (product.ketersediaan === 'tidak_tersedia') {
      alert(`${product.nama_produk} (Pre-Order) berhasil ditambahkan ke keranjang!\nEstimasi: ${product.estimasi === 'menunggu_7_hari' ? '7 hari' : 'Langsung Ambil'}`)
    } else {
      alert(`${product.nama_produk} berhasil ditambahkan ke keranjang!`)
    }
  }
}

// 🔻 FUNGSI HANDLE SCAN BARCODE
function handleBarcodeInput(e) {
  if (['INPUT', 'TEXTAREA', 'SELECT'].includes(e.target.tagName)) return

  const key = e.key

  if (key === 'Enter' && barcodeBuffer.trim()) {
    const scannedCode = barcodeBuffer.trim()
    const product = products.value.find(p => 
      p.barcode != null && p.barcode.toString() === scannedCode
    )

    if (product) {
      const success = addToCart(product, product.stok)
      if (success) {
        alert(`${product.nama_produk} berhasil ditambahkan ke keranjang!`)
      }
    } else {
      alert('Produk tidak ditemukan! Pastikan barcode sudah terdaftar.')
    }

    barcodeBuffer = ''
    if (barcodeTimer) clearTimeout(barcodeTimer)
    return
  }

  if (key.length === 1) {
    barcodeBuffer += key
    if (barcodeTimer) clearTimeout(barcodeTimer)
    barcodeTimer = setTimeout(() => {
      barcodeBuffer = ''
    }, 300)
  }
}

function resolveImageUrl(path) {
  if (!path) return '/placeholder.png'
  if (path.startsWith('http')) return path
  return `http://localhost:8000/storage/${path}`
}

function clickOutside(e) {
  if (showDropdown.value && userDropdown.value && !userDropdown.value.contains(e.target)) {
    showDropdown.value = false
  }
}

const userDropdown = ref(null)

function toggleDropdown() {
  showDropdown.value = !showDropdown.value
}

function goToProfile() {
  showDropdown.value = false
  router.push('/kasir/profile')
}

function logout() {
  showDropdown.value = false
  localStorage.removeItem('token')
  localStorage.removeItem('user_id')
  localStorage.removeItem('user_role')
  localStorage.removeItem('user_name')
  localStorage.removeItem('user_avatar')
  router.push('/')
}

function loadUserProfile() {
  const name = localStorage.getItem('user_name') || 'Kasir'
  const avatarPath = localStorage.getItem('user_avatar')
  userName.value = name
  userAvatar.value = avatarPath
    ? resolveImageUrl(avatarPath)
    : '/login.png'
}

function fallbackAvatar() {
  userAvatar.value = '/logo.png'
}

async function getCategories() {
  try {
    const res = await fetch("http://localhost:8000/api/kategori")
    const data = await res.json()
    categories.value = data.data || []
  } catch (err) {
    console.error("Error fetching categories:", err)
  }
}

async function getProducts() {
  try {
    const res = await fetch("http://localhost:8000/api/produk")
    const data = await res.json()
    products.value = data.data || []
  } catch (err) {
    console.error("Error fetching products:", err)
    alert('Gagal memuat produk.')
  }
}

const checkProductNameExistsForEdit = async (namaProduk, currentId) => {
  try {
    const response = await fetch(
      `http://localhost:8000/api/produk?nama_produk=${encodeURIComponent(namaProduk)}&exclude_id=${currentId}`
    )
    const data = await response.json()
    return data.data && data.data.length > 0
  } catch (err) {
    console.error('Error saat cek duplikat edit:', err)
    return false
  }
}

function renderBarcode(canvasRef, barcodeText) {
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
    })
  } catch (err) {
    console.error("Gagal render barcode:", err)
  }
}

function editProduct(id) {
  const prod = products.value.find(p => p.id === id)
  if (prod) {
    editingProduct.value = { ...prod }
    imagePreview.value = null
    selectedFile.value = null
    isViewMode.value = false
    showEditModal.value = true
  }
}

function viewProduct(id) {
  const prod = products.value.find(p => p.id === id)
  if (prod) {
    editingProduct.value = { ...prod }
    imagePreview.value = null
    selectedFile.value = null
    isViewMode.value = true
    showEditModal.value = true

    nextTick(() => {
      renderBarcode(barcodeCanvas.value, prod.barcode)
    })
  }
}

async function deleteProduct(id) {
  const product = products.value.find(p => p.id === id)
  if (!product) {
    alert('Produk tidak ditemukan.')
    return
  }

  if (product.stok > 0) {
    const confirmed = confirm('⚠️ Produk ini masih memiliki stok tersedia. Yakin ingin menghapus?')
    if (!confirmed) return
  }

  try {
    const response = await fetch(`http://localhost:8000/api/produk/${id}`, {
      method: 'DELETE',
      headers: { 'Accept': 'application/json' }
    })

    if (response.ok) {
      products.value = products.value.filter(p => p.id !== id)
      alert('Produk berhasil dihapus!')
    } else {
      const errorData = await response.json().catch(() => ({}))
      alert('Gagal menghapus: ' + (errorData.message || 'Error tidak diketahui'))
    }
  } catch (err) {
    console.error('Error delete:', err)
    alert('Gagal menghubungi server. Pastikan Laravel berjalan.')
  }
}

function handleFileUpload(event) {
  const file = event.target.files[0]
  if (file) {
    selectedFile.value = file
    const reader = new FileReader()
    reader.onload = (e) => {
      imagePreview.value = e.target.result
    }
    reader.readAsDataURL(file)
  }
}

function removePhoto() {
  selectedFile.value = null
  imagePreview.value = null
}

async function submitEdit() {
  const namaProduk = editingProduct.value.nama_produk.trim()
  if (!namaProduk) {
    alert('Nama produk wajib diisi.')
    return
  }

  const isDuplicate = await checkProductNameExistsForEdit(namaProduk, editingProduct.value.id)
  if (isDuplicate) {
    alert('Nama produk sudah digunakan oleh produk lain. Silakan gunakan nama lain.')
    return
  }

  const formData = new FormData()
  formData.append('nama_produk', namaProduk)
  formData.append('stok', editingProduct.value.stok)
  formData.append('modal', editingProduct.value.modal)
  formData.append('harga_jual', editingProduct.value.harga_jual)
  formData.append('keuntungan', editingProduct.value.keuntungan)
  formData.append('fid_kategori', editingProduct.value.fid_kategori)
  formData.append('deskripsi', editingProduct.value.deskripsi)
  formData.append('ketersediaan', editingProduct.value.ketersediaan)
  formData.append('estimasi', editingProduct.value.estimasi)

  if (selectedFile.value) {
    formData.append('gambar', selectedFile.value)
  }
  formData.append('_method', 'PUT')

  try {
    const response = await fetch(`http://localhost:8000/api/produk/${editingProduct.value.id}`, {
      method: 'POST',
      body: formData
    })

    if (response.ok) {
      alert('Produk berhasil diperbarui!')
      getProducts()
      closeEditModal()
    } else {
      const errorData = await response.json().catch(() => ({}))
      alert(errorData.message || 'Gagal memperbarui produk.')
    }
  } catch (err) {
    console.error('Error:', err)
    alert('Terjadi kesalahan saat menyimpan.')
  }
}

function closeEditModal() {
  showEditModal.value = false
  selectedFile.value = null
  imagePreview.value = null
  isViewMode.value = false
}

function formatPrice(price) {
  return new Intl.NumberFormat('id-ID').format(price)
}
// Tambahkan fungsi format stok
function formatStock(product) {
  if (product.ketersediaan === 'tidak_tersedia') {
    return 'Tidak Terbatas'
  }
  return product.stok
}

// Filter lalu paginate
const filteredProductList = computed(() => {
  let list = products.value

  if (filterCategory.value) {
    list = list.filter(p => p.fid_kategori == filterCategory.value)
  }

  if (searchQuery.value) {
    const q = searchQuery.value.toLowerCase()
    list = list.filter(p => p.nama_produk.toLowerCase().includes(q))
  }

  return list
})

const paginatedProducts = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage
  const end = start + itemsPerPage
  return filteredProductList.value.slice(start, end)
})

const totalPages = computed(() => {
  return Math.ceil(filteredProductList.value.length / itemsPerPage)
})

function goToPage(page) {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page
  }
}

// Ref untuk barcode
const barcodeCanvas = ref(null)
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

.main-content {
  flex: 1;
  padding: 32px;
  background: #F7F4D5; /* Beige */
  overflow-y: auto;
}

.header-actions {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 28px;
}

.header-actions h2 {
  margin: 0;
  font-size: 26px;
  font-weight: 700;
  color: #105666; /* Midnight Green */
  letter-spacing: -0.5px;
}

.filter-select,
.search-input {
  padding: 12px 16px;
  border: 1px solid #D3968C; /* Rosy Brown */
  border-radius: 8px;
  font-size: 14px;
  background: #F7F4D5; /* Beige */
  color: #0A3323; /* Dark Green */
  transition: all 0.25s ease;
}

.filter-select:focus,
.search-input:focus {
  outline: none;
  border-color: #839958; /* Moss Green */
  background: white;
  box-shadow: 0 0 0 3px rgba(131, 153, 88, 0.15);
}

.btn-add {
  background: #839958; /* Moss Green */
  color: #0A3323; /* Dark Green */
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: 600;
  font-size: 14px;
  border: 1px solid #839958; /* Moss Green */
  cursor: pointer;
  transition: all 0.25s ease;
  box-shadow: 0 2px 6px rgba(131, 153, 88, 0.15);
}

.btn-add:hover {
  background: #758D4F; /* Darker Moss Green */
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
}

/* === Grid Produk === */
.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 24px;
}

.product-card {
  background: white;
  border-radius: 14px;
  padding: 20px;
  text-align: center;
  box-shadow: 0 4px 16px rgba(10, 51, 35, 0.08);
  transition: all 0.3s ease;
  border: 1px solid #D3968C; /* Rosy Brown */
  position: relative;
  cursor: pointer;
}

.product-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(10, 51, 35, 0.12);
  border-color: #839958; /* Moss Green */
}

/* Status Label */
.product-card .bg-green-100 {
  background: #F0F9F1;
  color: #0A3323; /* Dark Green */
  border: 1px solid #839958; /* Moss Green */
}

.product-card .bg-red-100 {
  background: #FFF5F5;
  color: #B33C3C;
  border: 1px solid #D3968C; /* Rosy Brown */
}

.product-card .bg-yellow-100 {
  background: #FFFBEA;
  color: #839958; /* Moss Green */
  border: 1px solid #D3968C; /* Rosy Brown */
}

.product-card .inline-block {
  display: inline-block;
  padding: 4px 10px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  margin-bottom: 12px;
}

.product-image {
  height: 130px;
  overflow: hidden;
  background: #F7F4D5; /* Beige */
  margin-bottom: 16px;
  border-radius: 12px;
}

.product-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 12px;
  transition: transform 0.3s ease;
}

.product-card:hover .product-image img {
  transform: scale(1.05);
}

.product-info h3 {
  margin: 0.5rem 0;
  font-size: 15px;
  font-weight: 600;
  color: #0A3323; /* Dark Green */
  min-height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  line-height: 1.4;
}

.price {
  margin: 0.5rem 0;
  font-size: 16px;
  font-weight: 700;
  color: #105666; /* Midnight Green */
}

/* Stok Display */
.text-xs.text-gray-600.mt-1 {
  font-size: 12px;
  color: #0A3323; /* Dark Green */
  opacity: 0.7;
  margin-top: 6px;
}

.actions {
  margin-top: 16px;
  display: flex;
  justify-content: center;
  gap: 10px;
}

.btn-edit,
.btn-delete,
.btn-cart,
.btn-view {
  padding: 8px 14px;
  font-size: 13px;
  border-radius: 8px;
  border: none;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.25s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  min-width: 32px;
  height: 32px;
  padding: 0;
}

.btn-edit {
  background: #839958; /* Moss Green */
  color: #0A3323; /* Dark Green */
  border: 1px solid #839958; /* Moss Green */
}

.btn-edit:hover {
  background: #758D4F;
  transform: scale(1.05);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
}

.btn-delete {
  background: #D3968C; /* Rosy Brown */
  color: #0A3323; /* Dark Green */
  border: 1px solid #D3968C; /* Rosy Brown */
}

.btn-delete:disabled {
  background: #E6E0D5;
  color: #8a8a8a;
  cursor: not-allowed;
  opacity: 0.6;
  border-color: #D3968C;
}

.btn-delete:hover:not(:disabled) {
  background: #C4837A;
  transform: scale(1.05);
  box-shadow: 0 4px 12px rgba(211, 150, 140, 0.15);
}

.btn-cart {
  background: #839958; /* Moss Green */
  color: #0A3323; /* Dark Green */
  border: 1px solid #839958; /* Moss Green */
}

.btn-cart:hover {
  background: #758D4F;
  transform: scale(1.05);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
}

.btn-view {
  background: #F7F4D5; /* Beige */
  color: #0A3323; /* Dark Green */
  border: 1px solid #D3968C; /* Rosy Brown */
}

.btn-view:hover {
  background: #F0E9D2;
  border-color: #839958; /* Moss Green */
  transform: scale(1.05);
}

/* SVG Icons */
.btn-edit svg,
.btn-delete svg,
.btn-cart svg,
.btn-view svg {
  width: 16px;
  height: 16px;
  stroke: currentColor;
  stroke-width: 2;
}

/* === Modal Edit/View === */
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
  padding-bottom: 12px;
}

.fixed.inset-0 label {
  color: #0A3323; /* Dark Green */
  font-weight: 600;
}

.fixed.inset-0 input,
.fixed.inset-0 select,
.fixed.inset-0 textarea {
  border: 1px solid #D3968C; /* Rosy Brown */
  transition: all 0.25s ease;
  background: #F7F4D5; /* Beige */
  color: #0A3323; /* Dark Green */
}

.fixed.inset-0 input:focus,
.fixed.inset-0 select:focus,
.fixed.inset-0 textarea:focus {
  outline: none;
  border-color: #839958; /* Moss Green */
  background: white;
  box-shadow: 0 0 0 3px rgba(131, 153, 88, 0.15);
}

.fixed.inset-0 .bg-gray-50 {
  background: #F7F4D5; /* Beige */
}

.fixed.inset-0 .bg-blue-600 {
  background: #839958; /* Moss Green */
  color: #0A3323; /* Dark Green */
  border: 1px solid #839958; /* Moss Green */
}

.fixed.inset-0 .bg-blue-600:hover {
  background: #758D4F;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
}

.fixed.inset-0 .text-gray-700 {
  color: #0A3323; /* Dark Green */
}

.fixed.inset-0 .hover\:bg-gray-200:hover {
  background: #F0E9D2;
  color: #105666; /* Midnight Green */
}

/* === Pagination === */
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

/* === Helper Text === */
.text-xs.text-blue-600.mt-1 {
  font-size: 12px;
  color: #839958; /* Moss Green */
  margin-top: 6px;
  font-weight: 500;
}
</style>
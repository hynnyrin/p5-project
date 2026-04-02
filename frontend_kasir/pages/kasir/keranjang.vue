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
        <!-- Ikon Keranjang -->
        <router-link to="/kasir/keranjang" class="cart-icon">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#1677ff" stroke-width="2">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 12.39A2 2 0 0 0 9.62 15h9.76a2 2 0 0 0 1.94-1.61L23 6H6"></path>
          </svg>
        </router-link>

        <!-- Foto Profil + Dropdown -->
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
      <!-- Sidebar -->
      <aside class="sidebar">
        <nav>
          <router-link to="/kasir" exact class="menu-item">
            <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M5 8h14V6H5v2z"/>
              <path d="M5 8v10c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V8H5z"/>
            </svg>
            <span>Kategori</span>
          </router-link>

          <router-link to="/kasir/produk" exact class="menu-item">
            <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M9 17H5c-1.1 0-2-.9-2-2V9c0-1.1.9-2 2-2h4m14 12v-2M9 17v-2m14 2H9M9 7h14v2H9V7z"/>
            </svg>
            <span>Produk</span>
          </router-link>

          <router-link to="/kasir/transaksi" class="menu-item">
            <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <rect x="2" y="5" width="20" height="14" rx="2" ry="2"/>
              <path d="M6 10h12v4H6z"/>
            </svg>
            <span>Transaksi</span>
          </router-link>

          <router-link to="/kasir/laporan" class="menu-item">
            <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9M9 9a2 2 0 00-2-2H5a2 2 0 00-2 2v6h8z"/>
              <path d="M15 19h2a2 2 0 002-2v-6a2 2 0 00-2-2h-2M15 9h2M15 9a2 2 0 00-2-2H9a2 2 0 00-2 2v6h8z"/>
            </svg>
            <span>Laporan</span>
          </router-link>
        </nav>
      </aside>

      <!-- Konten -->
      <main class="main-content">
        <div class="flex justify-between items-center mb-6">
          <h2>Keranjang</h2>
          <div class="flex gap-2">
            <button @click="clearCart" class="btn btn-secondary">Bersihkan Keranjang</button>
            <button @click="goToTransaksi" class="btn btn-primary">Lihat Invoice</button>
          </div>
        </div>

        <!-- Daftar Produk di Keranjang -->
        <div class="cart-items">
          <div v-for="(item, index) in cartItems" :key="item.id || index" class="cart-item">
            <div class="item-checkbox">
              <input
                type="checkbox"
                :id="'item-' + index"
                v-model="selectedItems"
                :value="item"
              />
            </div>
            <div class="item-image">
              <img :src="resolveImageUrl(item.gambar)" alt="Gambar Produk" />
            </div>
            <div class="item-details">
              <h3 class="item-name">{{ item.nama_produk }}</h3>
              <p class="item-price">{{ formatRupiah(item.harga_jual) }}</p>
              <!-- ✅ Tampilkan informasi pre-order dengan tanggal pengambilan -->
              <div v-if="isPreOrder(item)" class="preorder-info">
                <p class="text-xs text-yellow-600 font-medium">Pre-Order</p>
                <p class="text-xs text-gray-600">
                  <span class="font-semibold">Tanggal Beli:</span> {{ formatDate(new Date()) }}
                </p>
                <div class="pickup-date-control">
                  <label class="text-xs font-semibold text-moss-green">Tanggal Ambil:</label>
                  <div class="date-picker-wrapper">
                    <input
                      type="date"
                      v-model="item.custom_pickup_date"
                      @change="updatePickupDate(index)"
                      class="date-input"
                      :min="getMinDate()"
                    />
                    <button
                      @click="resetToDefaultDate(index)"
                      class="reset-date-btn"
                      title="Reset ke estimasi default (7 hari)"
                    >
                      🔄
                    </button>
                  </div>
                  <p class="text-xs text-gray-600 mt-1">
                    Estimasi: {{ item.estimasi || '7 hari' }}
                  </p>
                </div>
              </div>
            </div>
            <div class="item-quantity">
              <button @click="decreaseQuantity(index)" class="qty-btn">-</button>
              <span class="qty-value">{{ item.quantity }}</span>
              <button @click="increaseQuantity(index)" class="qty-btn" :disabled="isPreOrder(item) && item.quantity >= 99">
                +
              </button>
            </div>
            <div class="item-total">
              {{ formatRupiah(item.total) }}
            </div>
            <button @click="removeItem(index)" class="item-remove">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
            </button>
          </div>
        </div>

        <!-- Ringkasan Total + Tombol Konfirmasi -->
        <div class="cart-summary">
          <div class="summary-row">
            <span>Total Item:</span>
            <span>{{ totalSelectedItems }}</span>
          </div>
          <div class="summary-row">
            <span>Total Harga:</span>
            <span>{{ formatRupiah(totalPriceSelected) }}</span>
          </div>
          
          <!-- ✅ Informasi Pre-Order Summary -->
          <div v-if="hasPreOrderItems" class="preorder-summary">
            <div class="info-box">
              <h4 class="info-title">ℹ️ Informasi Pre-Order</h4>
              <p class="info-text">
                <span class="font-semibold">Produk Pre-Order:</span> {{ preOrderItemCount }} item
              </p>
              <p class="info-text">
                <span class="font-semibold">Estimasi Pengambilan:</span> 
                <span v-if="hasCustomDates">Custom (lihat detail)</span>
                <span v-else>7 hari setelah pembayaran</span>
              </p>
              <div v-if="preOrderItemsWithCustomDates.length > 0" class="custom-dates-list">
                <p class="info-text font-semibold mt-2">📅 Tanggal Pengambilan Custom:</p>
                <ul class="date-list">
                  <li v-for="(item, idx) in preOrderItemsWithCustomDates" :key="idx" class="date-item">
                    <span class="product-name">{{ item.nama_produk }}</span>
                    <span class="pickup-date">{{ formatDate(item.custom_pickup_date) }}</span>
                  </li>
                </ul>
              </div>
              <p class="info-text warning">
                ⚠️ Harap simpan invoice sebagai bukti pengambilan
              </p>
            </div>
          </div>

          <div class="flex justify-end mt-4">
            <button
              @click="confirmCheckout"
              :disabled="selectedItems.length === 0"
              class="btn btn-confirm"
              :class="{ 'opacity-50 cursor-not-allowed': selectedItems.length === 0 }"
            >
              Konfirmasi
            </button>
          </div>
        </div>
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'

// Barcode scanner buffer
let barcodeBuffer = ''
let barcodeTimer = null

const router = useRouter()

// Data
const cartItems = ref([])
const allProducts = ref([])
const selectedItems = ref([])

// User
const userName = ref('Kasir')
const userAvatar = ref('/logo.png')

// Dropdown
const showDropdown = ref(false)
const userDropdown = ref(null)

// === UTILS ===
function resolveImageUrl(path) {
  if (!path) return '/placeholder.jpg'
  if (path.startsWith('http')) return path
  return `http://localhost:8000/storage/${path}`
}

function formatRupiah(angka) {
  if (angka == null) angka = 0
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(angka)
}

// ✅ Format tanggal Indonesia
function formatDate(dateString) {
  const date = new Date(dateString)
  return date.toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}

// ✅ Format tanggal untuk input date (YYYY-MM-DD)
function formatForDateInput(date) {
  const d = new Date(date)
  const year = d.getFullYear()
  const month = String(d.getMonth() + 1).padStart(2, '0')
  const day = String(d.getDate()).padStart(2, '0')
  return `${year}-${month}-${day}`
}

// ✅ Hitung tanggal pengambilan default (7 hari setelah sekarang)
function calculateDefaultPickupDate() {
  const today = new Date()
  const pickupDate = new Date(today)
  pickupDate.setDate(pickupDate.getDate() + 7)
  return formatForDateInput(pickupDate)
}

// ✅ Hitung tanggal pengambilan berdasarkan estimasi produk
function calculatePickupDateByEstimasi(estimasiDays = 7) {
  const today = new Date()
  const pickupDate = new Date(today)
  pickupDate.setDate(pickupDate.getDate() + estimasiDays)
  return formatForDateInput(pickupDate)
}

// ✅ Helper untuk cek pre-order
function isPreOrder(item) {
  const product = allProducts.value.find(p => p.id === item.id)
  return product && product.ketersediaan === 'tidak_tersedia'
}

// ✅ Helper untuk mendapatkan estimasi hari
function getEstimasiDays(item) {
  const product = allProducts.value.find(p => p.id === item.id)
  if (!product) return 7
  
  // Parsing estimasi dari string seperti "7 hari" atau "14 hari"
  const match = product.estimasi?.match(/(\d+)/)
  return match ? parseInt(match[1]) : 7
}

// ✅ Helper untuk mendapatkan tanggal minimum (besok)
function getMinDate() {
  const tomorrow = new Date()
  tomorrow.setDate(tomorrow.getDate() + 1)
  return formatForDateInput(tomorrow)
}

// === BARCODE SCAN ===
function handleBarcodeInput(e) {
  if (['INPUT', 'TEXTAREA', 'SELECT'].includes(e.target.tagName)) return

  const key = e.key

  if (key === 'Enter' && barcodeBuffer.trim()) {
    const scannedCode = barcodeBuffer.trim()

    // Coba ambil dari localStorage dulu
    let productList = JSON.parse(localStorage.getItem('allProducts') || '[]')
    if (productList.length === 0) {
      productList = allProducts.value || []
    }

    const product = productList.find(p => 
      p.barcode != null && 
      p.barcode !== '' && 
      p.barcode.toString().trim() === scannedCode
    )

    if (product) {
      const success = addToCart(product)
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

// ✅ Diperbaiki: Tidak ada pengecekan stok untuk pre-order
function addToCart(product) {
  // ✅ Untuk pre-order, abaikan pengecekan stok
  if (product.ketersediaan !== 'tidak_tersedia' && product.stok <= 0) {
    alert('Stok produk habis! Tidak bisa menambahkan ke keranjang.')
    return false
  }

  let cart = JSON.parse(localStorage.getItem('cart') || '[]')
  const existing = cart.find(item => item.id === product.id)

  if (existing) {
    // ✅ Untuk pre-order, tidak ada batas maksimal (kecuali 99 untuk UI)
    if (product.ketersediaan !== 'tidak_tersedia' && existing.quantity >= product.stok) {
      alert('Stok tidak mencukupi untuk menambahkan lagi.')
      return false
    }
    existing.quantity += 1
    existing.total = existing.quantity * existing.harga_jual
  } else {
    // Tentukan tanggal pengambilan default berdasarkan estimasi produk
    const estimasiDays = product.estimasi ? parseInt(product.estimasi) : 7
    const defaultPickupDate = calculatePickupDateByEstimasi(estimasiDays)
    
    cart.push({
      id: product.id,
      nama_produk: product.nama_produk,
      harga_jual: product.harga_jual,
      modal: product.modal,
      gambar: product.gambar,
      quantity: 1,
      total: product.harga_jual,
      // ✅ Simpan status ketersediaan untuk keperluan validasi nanti
      ketersediaan: product.ketersediaan,
      estimasi: product.estimasi,
      // ✅ Tambahkan tanggal informasi untuk pre-order
      tanggal_beli: new Date().toISOString(),
      tanggal_ambil: product.ketersediaan === 'tidak_tersedia' ? defaultPickupDate : null,
      custom_pickup_date: product.ketersediaan === 'tidak_tersedia' ? defaultPickupDate : null
    })
  }

  localStorage.setItem('cart', JSON.stringify(cart))
  loadCartFromStorage()
  return true
}

// ✅ Update tanggal pengambilan custom
function updatePickupDate(index) {
  const item = cartItems.value[index]
  if (item.custom_pickup_date) {
    // Validasi: tanggal tidak boleh kurang dari estimasi minimum
    const selectedDate = new Date(item.custom_pickup_date)
    const today = new Date()
    const minDate = new Date(today)
    minDate.setDate(minDate.getDate() + 1) // Minimal besok
    
    if (selectedDate < minDate) {
      alert('Tanggal pengambilan minimal adalah besok!')
      item.custom_pickup_date = calculateDefaultPickupDate()
      return
    }
    
    // Update tanggal ambil
    item.tanggal_ambil = item.custom_pickup_date
    saveCartToStorage()
  }
}

// ✅ Reset ke tanggal default
function resetToDefaultDate(index) {
  const item = cartItems.value[index]
  const estimasiDays = getEstimasiDays(item)
  const defaultDate = calculatePickupDateByEstimasi(estimasiDays)
  
  item.custom_pickup_date = defaultDate
  item.tanggal_ambil = defaultDate
  saveCartToStorage()
}

// === PROFIL ===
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

// === DROPDOWN ===
function toggleDropdown() {
  showDropdown.value = !showDropdown.value
}

function clickOutside(e) {
  if (showDropdown.value && userDropdown.value && !userDropdown.value.contains(e.target)) {
    showDropdown.value = false
  }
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

// === PRODUK & KERANJANG ===
async function loadProductsFromApi() {
  try {
    const res = await fetch('http://localhost:8000/api/produk')
    if (!res.ok) throw new Error('Gagal mengambil data produk')
    const data = await res.json()
    allProducts.value = data.data || []
    localStorage.setItem('allProducts', JSON.stringify(allProducts.value))
  } catch (err) {
    console.error('Gagal muat data produk:', err)
    alert('Gagal memuat daftar produk. Scan barcode mungkin tidak berfungsi.')
  }
}

function loadCartFromStorage() {
  const savedCart = localStorage.getItem('cart')
  if (!savedCart) {
    cartItems.value = []
    return
  }

  try {
    const parsed = JSON.parse(savedCart)
    const syncedCart = []

    for (const item of parsed) {
      const product = allProducts.value.find(p => p.id === item.id)

      if (product) {
        let finalQty = item.quantity
        
        // ✅ Hanya batasi kuantitas jika BUKAN pre-order
        if (product.ketersediaan !== 'tidak_tersedia') {
          const maxAllowed = product.stok
          finalQty = Math.min(item.quantity, maxAllowed)
        } else {
          // Batasi maksimal 99 untuk UI (pre-order tetap tidak terbatas secara logika)
          finalQty = Math.min(item.quantity, 99)
        }
        
        // Tentukan tanggal pengambilan
        const estimasiDays = product.estimasi ? parseInt(product.estimasi) : 7
        const defaultPickupDate = calculatePickupDateByEstimasi(estimasiDays)
        
        syncedCart.push({
          ...item,
          harga_jual: Number(item.harga_jual),
          quantity: finalQty,
          total: finalQty * Number(item.harga_jual),
          stok_total: product.stok,
          // ✅ Pastikan status ketersediaan tetap tersimpan
          ketersediaan: product.ketersediaan || item.ketersediaan,
          estimasi: product.estimasi || item.estimasi,
          // ✅ Pastikan tanggal tetap tersimpan dengan fallback
          tanggal_beli: item.tanggal_beli || new Date().toISOString(),
          custom_pickup_date: product.ketersediaan === 'tidak_tersedia' 
            ? (item.custom_pickup_date || defaultPickupDate)
            : null,
          tanggal_ambil: product.ketersediaan === 'tidak_tersedia' 
            ? (item.tanggal_ambil || defaultPickupDate)
            : null
        })
      }
    }

    cartItems.value = syncedCart
    saveCartToStorage()
  } catch (e) {
    console.error('Error parsing cart:', e)
    cartItems.value = []
    localStorage.removeItem('cart')
  }
}

function saveCartToStorage() {
  localStorage.setItem('cart', JSON.stringify(cartItems.value))
}

// === OPERASI KERANJANG ===
function removeItem(index) {
  cartItems.value.splice(index, 1)
  saveCartToStorage()
}

// ✅ Diperbaiki: Tidak ada batas stok untuk pre-order
function increaseQuantity(index) {
  const item = cartItems.value[index]
  const product = allProducts.value.find(p => p.id === item.id)

  if (!product) {
    alert('Produk tidak ditemukan di database.')
    return
  }

  // ✅ Untuk pre-order, tidak ada batas stok (kecuali 99 untuk UI)
  if (product.ketersediaan !== 'tidak_tersedia') {
    if (item.quantity >= product.stok) {
      alert(`Stok ${item.nama_produk} hanya tersedia ${product.stok} pcs.`)
      return
    }
  } else {
    // Batas maksimal 99 untuk UI pre-order
    if (item.quantity >= 99) {
      alert('Maksimal kuantitas pre-order: 99 pcs')
      return
    }
  }

  item.quantity += 1
  item.total = item.quantity * item.harga_jual
  saveCartToStorage()
}

function decreaseQuantity(index) {
  if (cartItems.value[index].quantity > 1) {
    cartItems.value[index].quantity -= 1
    cartItems.value[index].total = cartItems.value[index].quantity * cartItems.value[index].harga_jual
    saveCartToStorage()
  } else {
    removeItem(index)
  }
}

function clearCart() {
  cartItems.value = []
  selectedItems.value = []
  saveCartToStorage()
}

// === COMPUTED ===
const totalSelectedItems = computed(() => {
  return selectedItems.value.reduce((sum, item) => sum + item.quantity, 0)
})

const totalPriceSelected = computed(() => {
  return selectedItems.value.reduce((sum, item) => sum + item.total, 0)
})

// ✅ Cek apakah ada produk pre-order yang dipilih
const hasPreOrderItems = computed(() => {
  return selectedItems.value.some(item => isPreOrder(item))
})

// ✅ Hitung jumlah produk pre-order yang dipilih
const preOrderItemCount = computed(() => {
  return selectedItems.value.filter(item => isPreOrder(item)).length
})

// ✅ Hitung total kuantitas produk pre-order
const preOrderTotalQuantity = computed(() => {
  return selectedItems.value
    .filter(item => isPreOrder(item))
    .reduce((sum, item) => sum + item.quantity, 0)
})

// ✅ Cek apakah ada tanggal custom
const hasCustomDates = computed(() => {
  return preOrderItemsWithCustomDates.value.length > 0
})

// ✅ Daftar item pre-order dengan tanggal custom
const preOrderItemsWithCustomDates = computed(() => {
  return selectedItems.value.filter(item => {
    if (!isPreOrder(item)) return false
    
    const defaultDate = calculatePickupDateByEstimasi(getEstimasiDays(item))
    return item.custom_pickup_date !== defaultDate
  })
})

// === NAVIGASI ===
function goToTransaksi() {
  if (cartItems.value.length === 0) {
    alert('Keranjang kosong!')
    return
  }
  router.push('/kasir/transaksi')
}

async function confirmCheckout() {
  if (selectedItems.value.length === 0) {
    alert('Belum ada produk yang dipilih!')
    return
  }

  // ✅ Validasi stok HANYA untuk produk non-pre-order
  for (const item of selectedItems.value) {
    const product = allProducts.value.find(p => p.id === item.id)
    if (!product) {
      alert(`Produk ${item.nama_produk} tidak ditemukan di database.`)
      return
    }
    
    // ✅ Abaikan validasi stok untuk pre-order
    if (product.ketersediaan !== 'tidak_tersedia' && item.quantity > product.stok) {
      alert(`Stok ${item.nama_produk} tidak mencukupi. Harap perbarui keranjang.`)
      return
    }
    
    // ✅ Validasi tanggal custom untuk pre-order
    if (isPreOrder(item) && item.custom_pickup_date) {
      const selectedDate = new Date(item.custom_pickup_date)
      const today = new Date()
      const minDate = new Date(today)
      minDate.setDate(minDate.getDate() + 1)
      
      if (selectedDate < minDate) {
        alert(`Tanggal pengambilan ${item.nama_produk} tidak valid! Minimal besok.`)
        return
      }
    }
  }

  try {
    // ✅ Filter hanya produk non-pre-order untuk pengurangan stok
    const itemsToUpdate = selectedItems.value.filter(item => {
      const product = allProducts.value.find(p => p.id === item.id)
      return product && product.ketersediaan !== 'tidak_tersedia'
    })

    // Kirim hanya produk yang perlu dikurangi stoknya
    if (itemsToUpdate.length > 0) {
      const response = await fetch('http://localhost:8000/api/produk/kurangi-stok', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        body: JSON.stringify({
          items: itemsToUpdate.map(item => ({
            id: item.id,
            quantity: item.quantity
          }))
        })
      })

      const result = await response.json()
      if (!response.ok) {
        throw new Error(result.message || 'Gagal memperbarui stok')
      }
    }

    // ✅ Simpan transaksi dengan informasi tanggal
    const now = new Date()
    const transaction = {
      id: Date.now(),
      date: now.toISOString(),
      tanggal_beli: formatDate(now),
      cashier: userName.value,
      items: selectedItems.value.map(item => {
        const isPO = isPreOrder(item)
        return {
          ...item,
          // ✅ Tambahkan informasi tanggal untuk setiap item pre-order
          tanggal_beli: formatDate(now),
          tanggal_ambil: isPO ? formatDate(item.custom_pickup_date || item.tanggal_ambil) : null,
          custom_pickup: isPO && item.custom_pickup_date !== calculatePickupDateByEstimasi(getEstimasiDays(item))
        }
      }),
      grandTotal: totalPriceSelected.value,
      uang_dibayar: totalPriceSelected.value,
      kembalian: 0,
      payment: 'Tunai',
      has_preorder: hasPreOrderItems.value,
      pre_order_count: preOrderItemCount.value,
      pre_order_quantity: preOrderTotalQuantity.value,
      has_custom_dates: hasCustomDates.value
    }

    const history = JSON.parse(localStorage.getItem('transactions') || '[]')
    history.push(transaction)
    localStorage.setItem('transactions', JSON.stringify(history))

    // Kosongkan keranjang
    cartItems.value = cartItems.value.filter(item => {
      const product = allProducts.value.find(p => p.id === item.id)
      return product && product.ketersediaan === 'tidak_tersedia' && !selectedItems.value.includes(item)
    })
    
    selectedItems.value = []
    saveCartToStorage()

    // ✅ Tampilkan notifikasi untuk pre-order
    let message = `✅ Transaksi berhasil!`
    
    if (hasPreOrderItems.value) {
      message += `\n\n⚠️ Perhatian:`
      message += `\n- ${preOrderItemCount.value} produk pre-order`
      
      if (hasCustomDates.value) {
        message += `\n- Tanggal pengambilan custom telah diset`
      } else {
        message += `\n- Tanggal pengambilan: ${formatDate(calculateDefaultPickupDate())}`
      }
      
      message += `\n- Harap simpan invoice sebagai bukti`
    }

    alert(message)
    router.push('/kasir/transaksi')
  } catch (error) {
    console.error('Error saat konfirmasi checkout:', error)
    alert('Terjadi kesalahan: ' + error.message)
  }
}

// === LIFECYCLE ===
onMounted(async () => {
  loadUserProfile()
  await loadProductsFromApi()
  loadCartFromStorage()
  document.addEventListener('click', clickOutside)
  document.addEventListener('keypress', handleBarcodeInput)
})

onUnmounted(() => {
  document.removeEventListener('click', clickOutside)
  document.removeEventListener('keypress', handleBarcodeInput)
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

/* === HEADER === */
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

/* === LAYOUT UTAMA === */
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

.sidebar .menu-item.router-link-active {
  background: #839958; /* Moss Green */
  color: #0A3323; /* Dark Green */
  font-weight: 600;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
  border-left: 3px solid #105666; /* Midnight Green */
  padding-left: 21px;
}

.menu-icon {
  width: 24px;
  height: 24px;
  stroke: currentColor;
  stroke-width: 2;
  transition: stroke 0.2s ease;
}

.sidebar .menu-item.router-link-active .menu-icon {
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

.main-content h2 {
  margin-top: 0;
  font-size: 26px;
  font-weight: 700;
  color: #105666; /* Midnight Green */
  margin-bottom: 28px;
  letter-spacing: -0.5px;
}

/* === BUTTONS === */
.btn-primary {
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

.btn-primary:hover {
  background: #758D4F;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
}

.btn-secondary {
  background: #F7F4D5; /* Beige */
  color: #0A3323; /* Dark Green */
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: 600;
  font-size: 14px;
  border: 1px solid #D3968C; /* Rosy Brown */
  cursor: pointer;
  transition: all 0.25s ease;
}

.btn-secondary:hover {
  background: #F0E9D2;
  border-color: #839958; /* Moss Green */
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.15);
}

/* === CART ITEMS === */
.cart-items {
  background: white;
  border: 1px solid #D3968C; /* Rosy Brown */
  border-radius: 12px;
  padding: 20px;
  margin-bottom: 24px;
  box-shadow: 0 4px 16px rgba(10, 51, 35, 0.08);
}

.cart-item {
  display: flex;
  align-items: center;
  padding: 16px;
  border-bottom: 1px solid #D3968C; /* Rosy Brown */
  gap: 16px;
}

.cart-item:last-child {
  border-bottom: none;
}

.item-checkbox {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 30px;
}

.item-checkbox input[type="checkbox"] {
  width: 18px;
  height: 18px;
  accent-color: #839958; /* Moss Green */
  cursor: pointer;
}

.item-image img {
  width: 70px;
  height: 70px;
  object-fit: cover;
  border-radius: 8px;
  border: 1px solid #D3968C; /* Rosy Brown */
}

.item-details {
  flex: 1;
}

.item-name {
  font-weight: 600;
  margin: 0;
  color: #0A3323; /* Dark Green */
  font-size: 15px;
}

.item-price {
  color: #105666; /* Midnight Green */
  margin: 6px 0;
  font-weight: 600;
  font-size: 14px;
}

/* ✅ Pre-order Info Box */
.preorder-info {
  margin-top: 10px;
  padding: 12px;
  background: #FFFBEA; /* Kuning lembut */
  border-radius: 8px;
  border-left: 3px solid #839958; /* Moss Green */
  border: 1px solid #D3968C; /* Rosy Brown */
}

.preorder-info p {
  margin: 3px 0;
  line-height: 1.4;
  font-size: 12px;
  color: #0A3323; /* Dark Green */
}

.preorder-info .font-semibold {
  color: #839958; /* Moss Green */
  font-weight: 600;
}

.preorder-info .text-red-600 {
  color: #B33C3C;
  font-weight: 600;
}

/* ✅ Pickup Date Control */
.pickup-date-control {
  margin-top: 8px;
}

.pickup-date-control label {
  display: block;
  margin-bottom: 6px;
  color: #0A3323;
  font-weight: 600;
}

.date-picker-wrapper {
  display: flex;
  align-items: center;
  gap: 8px;
}

.date-input {
  padding: 6px 10px;
  border: 1px solid #D3968C;
  border-radius: 6px;
  font-size: 12px;
  color: #0A3323;
  background: white;
  cursor: pointer;
  transition: all 0.2s ease;
  min-width: 140px;
}

.date-input:hover {
  border-color: #839958;
  box-shadow: 0 2px 6px rgba(131, 153, 88, 0.1);
}

.date-input:focus {
  outline: none;
  border-color: #839958;
  box-shadow: 0 0 0 3px rgba(131, 153, 88, 0.15);
}

.reset-date-btn {
  width: 28px;
  height: 28px;
  background: #839958;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
  flex-shrink: 0;
}

.reset-date-btn:hover {
  background: #758D4F;
  transform: scale(1.05);
}

.item-quantity {
  display: flex;
  align-items: center;
  gap: 10px;
  min-width: 90px;
}

.qty-btn {
  width: 28px;
  height: 28px;
  background: #F7F4D5; /* Beige */
  border: 1px solid #D3968C; /* Rosy Brown */
  border-radius: 6px;
  cursor: pointer;
  font-weight: bold;
  color: #0A3323; /* Dark Green */
  transition: all 0.25s ease;
  display: flex;
  align-items: center;
  justify-content: center;
}

.qty-btn:hover:not(:disabled) {
  background: #F0E9D2;
  border-color: #839958; /* Moss Green */
  transform: scale(1.05);
}

.qty-btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
  background: #E6E0D5;
}

.qty-value {
  font-weight: 600;
  min-width: 24px;
  text-align: center;
  color: #0A3323; /* Dark Green */
}

.item-total {
  font-weight: 600;
  color: #105666; /* Midnight Green */
  min-width: 80px;
  text-align: right;
}

.item-remove {
  width: 36px;
  height: 36px;
  border-radius: 8px;
  background: #FFF5F5; /* Merah muda lembut */
  border: 1px solid #D3968C; /* Rosy Brown */
  color: #B33C3C;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.25s ease;
}

.item-remove:hover {
  background: #FFE0E0;
  color: #A02C2C;
  border-color: #C4837A; /* Rosy Brown lebih gelap */
  transform: scale(1.05);
}

/* === CART SUMMARY === */
.cart-summary {
  background: white;
  border: 1px solid #D3968C; /* Rosy Brown */
  border-radius: 12px;
  padding: 24px;
  margin-top: 24px;
  box-shadow: 0 4px 16px rgba(10, 51, 35, 0.08);
}

.summary-row {
  display: flex;
  justify-content: space-between;
  padding: 12px 0;
  border-bottom: 1px solid #D3968C; /* Rosy Brown */
  font-weight: 600;
}

.summary-row span:first-child {
  color: #0A3323; /* Dark Green */
}

.summary-row span:last-child {
  color: #105666; /* Midnight Green */
}

.summary-row:last-child {
  border-bottom: none;
}

/* ✅ Pre-order Summary Box */
.preorder-summary {
  margin-top: 20px;
  padding: 16px;
  background: #FFFBEA; /* Kuning lembut */
  border-radius: 10px;
  border: 1px solid #D3968C; /* Rosy Brown */
  border-left: 4px solid #839958; /* Moss Green */
}

.preorder-summary .info-box {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.preorder-summary .info-title {
  font-weight: 700;
  color: #839958; /* Moss Green */
  margin: 0;
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 16px;
}

.preorder-summary .info-text {
  margin: 0;
  color: #0A3323; /* Dark Green */
  font-size: 14px;
  opacity: 0.9;
}

.preorder-summary .info-text .font-semibold {
  color: #105666; /* Midnight Green */
  font-weight: 600;
}

/* ✅ Custom Dates List */
.custom-dates-list {
  margin-top: 12px;
  padding-top: 12px;
  border-top: 1px solid #D3968C;
}

.date-list {
  list-style: none;
  padding: 0;
  margin: 8px 0 0 0;
}

.date-item {
  display: flex;
  justify-content: space-between;
  padding: 6px 0;
  font-size: 13px;
  border-bottom: 1px dashed #D3968C;
}

.date-item:last-child {
  border-bottom: none;
}

.date-item .product-name {
  color: #0A3323;
  font-weight: 500;
}

.date-item .pickup-date {
  color: #839958;
  font-weight: 600;
  background: #F7F4D5;
  padding: 2px 8px;
  border-radius: 4px;
}

.preorder-summary .info-text.warning {
  color: #B33C3C;
  font-weight: 600;
  margin-top: 10px;
  padding-top: 10px;
  border-top: 1px dashed #D3968C; /* Rosy Brown */
}

/* === Confirm Button === */
.btn-confirm {
  background: #839958; /* Moss Green */
  color: #0A3323; /* Dark Green */
  padding: 12px 28px;
  font-weight: 600;
  font-size: 15px;
  border-radius: 8px;
  border: 1px solid #839958; /* Moss Green */
  cursor: pointer;
  transition: all 0.25s ease;
  box-shadow: 0 2px 6px rgba(131, 153, 88, 0.15);
  width: 100%;
  max-width: 200px;
}

.btn-confirm:hover:not(:disabled) {
  background: #758D4F;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
}

.btn-confirm:disabled {
  background: #D3968C; /* Rosy Brown */
  border-color: #D3968C; /* Rosy Brown */
  cursor: not-allowed;
  opacity: 0.6;
}

.btn-confirm.opacity-50 {
  opacity: 0.5;
  cursor: not-allowed;
}

/* === Responsive === */
@media (max-width: 768px) {
  .cart-item {
    flex-direction: column;
    text-align: center;
    gap: 12px;
  }

  .item-checkbox, .item-image, .item-quantity, .item-total, .item-remove {
    width: 100%;
    justify-content: center;
  }

  .item-details {
    width: 100%;
  }

  .date-picker-wrapper {
    flex-direction: column;
    align-items: stretch;
  }

  .date-input {
    width: 100%;
    min-width: auto;
  }

  .reset-date-btn {
    width: 100%;
  }

  .btn-confirm {
    max-width: 100%;
  }
}
</style>
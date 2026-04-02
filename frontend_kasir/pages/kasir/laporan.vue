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

    <div class="app-layout">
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
              <path v-if="item.icon === 'folder'" d="M5 8h14V6H5v2z"/>
              <path v-if="item.icon === 'folder'" d="M5 8v10c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V8H5z"/>
              <path v-if="item.icon === 'produk'" d="M9 17H5c-1.1 0-2-.9-2-2V9c0-1.1.9-2 2-2h4m14 12v-2M9 17v-2m14 2H9M9 7h14v2H9V7z"/>
              <rect v-if="item.icon === 'transaksi'" x="2" y="5" width="20" height="14" rx="2" ry="2"/>
              <path v-if="item.icon === 'transaksi'" d="M6 10h12v4H6z"/>
              <path v-if="item.icon === 'laporan'" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9M9 9a2 2 0 00-2-2H5a2 2 0 00-2 2v6h8z"/>
              <path v-if="item.icon === 'laporan'" d="M15 19h2a2 2 0 002-2v-6a2 2 0 00-2-2h-2M15 9h2M15 9a2 2 0 00-2-2H9a2 2 0 00-2 2v6h8z"/>
            </svg>
            <span>{{ item.label }}</span>
          </router-link>
        </nav>
      </aside>

      <main class="main-content">
        <div class="flex justify-between items-center mb-6">
          <h2>Riwayat Transaksi</h2>
          <div class="flex gap-2">
            <button @click="refreshAll" class="btn-refresh">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path d="M8 3a5 5 0 1 0 5 5H3a5 5 0 0 0 0-10h1A1 1 0 0 1 5 1v1a4 4 0 0 1 8 0v1a1 1 0 0 1-1-1H3a1 1 0 0 1-1-1V1a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v3z"/>
                <path d="M3 6a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6z"/>
              </svg>
              Refresh
            </button>
          </div>
        </div>

        <!-- Filter -->
        <div class="filter-section mb-6">
          <div class="flex gap-4">
            <div>
              <label class="block text-sm font-medium mb-1">Tanggal Mulai</label>
              <input
                v-model="startDate"
                type="date"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg"
              />
            </div>
            <div>
              <label class="block text-sm font-medium mb-1">Tanggal Akhir</label>
              <input
                v-model="endDate"
                type="date"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg"
              />
            </div>
            <div>
              <label class="block text-sm font-medium mb-1">Metode Pembayaran</label>
              <select
                v-model="paymentFilter"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg"
              >
                <option value="">Semua</option>
                <option value="tunai">Tunai</option>
                <option value="pre-order">Pre-Order</option>
                <option value="transfer">Transfer</option>
              </select>
            </div>
            <div class="flex items-end">
              <button @click="applyFilters" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Terapkan
              </button>
            </div>
          </div>
        </div>

        <!-- Daftar Transaksi -->
        <div class="transaction-list">
          <div v-for="trans in filteredTransactions" :key="trans.id || trans.date" class="transaction-item">
            <div class="transaction-header">
              <div class="transaction-info">
                <div class="info-row">
                  <span class="label">Tanggal:</span>
                  <span class="value">{{ formatDateDisplay(trans.date) }}</span>
                </div>
                <div class="info-row">
                  <span class="label">Kasir:</span>
                  <span class="value">{{ trans.cashier }}</span>
                </div>
                <div class="info-row">
                  <span class="label">Pembayaran:</span>
                  <span class="value">{{ trans.payment || 'Tidak Diketahui' }}</span>
                </div>
                <div class="info-row">
                  <span class="label">Total:</span>
                  <span class="value">{{ formatRupiah(trans.grandTotal) }}</span>
                </div>
                <!-- Pre-Order Badge di list -->
                <div v-if="hasPreOrder(trans)" class="info-row preorder-badge-small">
                  <span class="label">Pre-Order:</span>
                  <span class="value">{{ preOrderCount(trans) }} item</span>
                </div>
              </div>
              <div class="transaction-actions">
                <button @click="viewInvoice(trans)" class="btn-action">Lihat Struk</button>
                <button @click="downloadStruk(trans)" class="btn-action download">Download Struk</button>
              </div>
            </div>

            <div v-if="trans.items && trans.items.length > 0" class="transaction-details">
              <table class="detail-table">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(item, idx) in trans.items" :key="idx">
                    <td>{{ idx + 1 }}</td>
                    <td>
                      <span>{{ item.nama_produk }}</span>
                      <span v-if="isPreOrderItem(item)" class="preorder-table-badge">PRE-ORDER</span>
                    </td>
                    <td>{{ item.quantity }}</td>
                    <td>{{ formatRupiah(item.harga_jual) }}</td>
                    <td>{{ formatRupiah(item.total) }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </main>
    </div>

    <!-- Modal Struk (DENGAN SCROLL) -->
    <div v-if="showInvoiceModal" class="modal-overlay" @click.self="closeInvoiceModal">
      <div class="modal-scroll-container">
        <div class="modal-content">
          <div class="modal-header">
            <h3 class="text-center font-bold">Struk Pembayaran</h3>
            <button @click="closeInvoiceModal" class="close-btn">×</button>
          </div>
          
          <div class="struk-scrollable">
            <div class="struk-content">
              <div class="struk-header">
                <h4 class="store-name">Kasir SMK Negeri 71</h4>
                <p class="store-address">Jl. Dr. KRT Radjiman Widyodiningrat, Jatinegara, Kec. Cakung, Kota Jakarta Timur</p>
                <p class="store-date">Tanggal: {{ formatDateDisplay(currentInvoice.date) }}</p>
                <p class="store-cashier">Kasir: {{ currentInvoice.cashier }}</p>
              </div>
              
              <div class="struk-items">
                <div v-for="(item, idx) in currentInvoice.items" :key="idx" class="struk-item">
                  <div class="item-row">
                    <div class="item-left">
                      <span class="item-name">{{ item.nama_produk }}</span>
                      <span v-if="isPreOrderItem(item)" class="struk-preorder-badge">[PRE-ORDER]</span>
                    </div>
                    <span class="item-right">{{ item.quantity }} × {{ formatRupiah(item.harga_jual) }} = {{ formatRupiah(item.total) }}</span>
                  </div>
                </div>
              </div>

              <!-- Informasi Pre-Order -->
              <div v-if="hasPreOrder(currentInvoice)" class="struk-preorder-info">
                <div class="info-divider">────────────────────────</div>
                <p class="info-title">INFORMASI PRE-ORDER</p>
                <div v-for="(item, idx) in preOrderItems(currentInvoice)" :key="idx" class="preorder-item">
                  <p class="item-name">{{ item.nama_produk }}</p>
                  <p class="item-date">
                    <span class="label">Beli:</span>
                    <span class="value">{{ formatDateDisplay(item.tanggal_beli || currentInvoice.date) }}</span>
                  </p>
                  <p class="item-date">
                    <span class="label">Ambil:</span>
                    <span class="value pickup">{{ formatDateDisplay(item.tanggal_ambil) }}</span>
                  </p>
                </div>
                <p class="warning-text">HARAP SIMPAN STRUK INI SEBAGAI BUKTI PENGAMBILAN</p>
                <div class="info-divider">────────────────────────</div>
              </div>
              
              <!-- Summary -->
              <div class="struk-summary">
                <div class="summary-row">
                  <span class="summary-label">Grand Total</span>
                  <span class="summary-value">{{ formatRupiah(currentInvoice.grandTotal) }}</span>
                </div>

                <!-- Tunai & Kembali hanya muncul jika pembayaran = "Tunai" DAN cashPaid > 0 -->
                <div v-if="currentInvoice.payment === 'Tunai' && (currentInvoice.cashPaid || 0) > 0" class="summary-row">
                  <span class="summary-label">Tunai</span>
                  <span class="summary-value">{{ formatRupiah(currentInvoice.cashPaid || 0) }}</span>
                </div>
                <div v-if="currentInvoice.payment === 'Tunai' && (currentInvoice.change || 0) !== 0" class="summary-row">
                  <span class="summary-label">Kembali</span>
                  <span class="summary-value">{{ formatRupiah(currentInvoice.change || 0) }}</span>
                </div>
              </div>

              <div class="struk-footer">
                <p class="footer-text">TERIMA KASIH ATAS KUNJUNGANNYA</p>
                <p v-if="hasPreOrder(currentInvoice)" class="preorder-footer">
                  Produk Pre-Order dapat diambil sesuai tanggal di atas
                </p>
              </div>
            </div>
          </div>
          
          <div class="modal-footer">
            <button @click="downloadStruk(currentInvoice)" class="btn-print">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" class="mr-2">
                <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>
                <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/>
              </svg>
              Print Struk
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, nextTick } from 'vue'
import { useRouter, useRoute } from 'vue-router'

const router = useRouter()
const route = useRoute()

const menuItems = [
  { path: '/kasir', label: 'Kategori', icon: 'folder', exact: true },
  { path: '/kasir/produk', label: 'Produk', icon: 'produk', exact: true },
  { path: '/kasir/transaksi', label: 'Transaksi', icon: 'transaksi', exact: false },
  { path: '/kasir/laporan', label: 'Laporan', icon: 'laporan', exact: false }
]

function isActive(path) {
  if (path === '/kasir') return route.path === path
  return route.path.startsWith(path)
}

// State
const transactions = ref([])
const currentInvoice = ref({})
const showInvoiceModal = ref(false)
const allProducts = ref([])

// Filter
const startDate = ref('')
const endDate = ref('')
const paymentFilter = ref('')

// User
const userName = ref('Kasir')
const userAvatar = ref('/logo.png')
const showDropdown = ref(false)
const userDropdown = ref(null)

onMounted(async () => {
  loadUserProfile()
  await loadProductsFromApi()
  loadTransactions()
  document.addEventListener('click', clickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', clickOutside)
})

// === USER ===
function resolveImageUrl(path) {
  if (!path) return '/placeholder.png'
  if (path.startsWith('http')) return path
  return `http://localhost:8000/storage/${path}`
}

function loadUserProfile() {
  const name = localStorage.getItem('user_name') || 'Kasir'
  const avatarPath = localStorage.getItem('user_avatar')
  userName.value = name
  userAvatar.value = avatarPath ? resolveImageUrl(avatarPath) : '/login.png'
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
  localStorage.clear()
  router.push('/')
}

// === LOAD PRODUCTS ===
async function loadProductsFromApi() {
  try {
    const res = await fetch('http://localhost:8000/api/produk')
    if (!res.ok) throw new Error('Gagal mengambil data produk')
    const data = await res.json()
    allProducts.value = data.data || []
  } catch (err) {
    console.error('Gagal muat data produk:', err)
    // Fallback: buat produk dummy jika API gagal
    allProducts.value = [
      { id: 1, nama_produk: 'Kopi', ketersediaan: 'tersedia' },
      { id: 2, nama_produk: 'Roti', ketersediaan: 'tidak_tersedia' }
    ]
  }
}

// ✅ Helper untuk cek pre-order
function isPreOrderItem(item) {
  // Prioritas: cek tanggal_ambil dulu → lalu ketersediaan
  if (item.tanggal_ambil && typeof item.tanggal_ambil === 'string') {
    return true
  }
  const product = allProducts.value.find(p => p.id === item.id)
  return product && product.ketersediaan === 'tidak_tersedia'
}

// ✅ Cek apakah transaksi memiliki pre-order
function hasPreOrder(transaction) {
  return transaction.items?.some(item => isPreOrderItem(item)) || false
}

// ✅ Hitung jumlah pre-order items
function preOrderCount(transaction) {
  return transaction.items?.filter(item => isPreOrderItem(item)).length || 0
}

// ✅ Ambil daftar pre-order items
function preOrderItems(transaction) {
  return transaction.items?.filter(item => isPreOrderItem(item)) || []
}

// ✅ Format tanggal untuk ditampilkan (31 Januari 2026)
function formatDateDisplay(dateString) {
  if (!dateString) return '-'
  
  try {
    // Handle ISO format (YYYY-MM-DDTHH:mm:ss)
    if (dateString.includes('T')) {
      const date = new Date(dateString)
      if (isNaN(date.getTime())) throw new Error('Invalid date')
      return date.toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      })
    }
    
    // Handle format "31 Januari 2026"
    const regex = /(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})/
    const match = dateString.match(regex)
    if (match) {
      const day = parseInt(match[1])
      const monthName = match[2].toLowerCase()
      const year = parseInt(match[3])
      
      const monthMap = {
        'januari': 0, 'februari': 1, 'maret': 2, 'april': 3, 'mei': 4, 'juni': 5,
        'juli': 6, 'agustus': 7, 'september': 8, 'oktober': 9, 'november': 10, 'desember': 11
      }
      
      const month = monthMap[monthName] ?? 0
      const date = new Date(year, month, day)
      return date.toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
      })
    }
    
    // Handle format YYYY-MM-DD
    if (dateString.match(/^\d{4}-\d{2}-\d{2}$/)) {
      const date = new Date(dateString)
      return date.toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
      })
    }
    
    // Default fallback
    return dateString
  } catch (e) {
    return dateString
  }
}

// === PARSING TANGGAL (untuk filter) ===
function parseDateString(dateStr) {
  if (!dateStr) return null

  try {
    // Handle ISO format
    if (dateStr.includes('T')) {
      return new Date(dateStr)
    }
    
    // Handle format "31 Januari 2026"
    const regex = /(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})/
    const match = dateStr.match(regex)
    
    if (match) {
      const day = parseInt(match[1])
      const monthName = match[2].toLowerCase()
      const year = parseInt(match[3])
      
      const monthMap = {
        'januari': 0, 'februari': 1, 'maret': 2, 'april': 3, 'mei': 4, 'juni': 5,
        'juli': 6, 'agustus': 7, 'september': 8, 'oktober': 9, 'november': 10, 'desember': 11
      }
      
      const month = monthMap[monthName] ?? 0
      return new Date(year, month, day)
    }
    
    // Handle format YYYY-MM-DD
    if (dateStr.match(/^\d{4}-\d{2}-\d{2}$/)) {
      return new Date(dateStr)
    }
    
    return null
  } catch (e) {
    return null
  }
}

// === LOAD & FILTER TRANSAKSI ===
function loadTransactions() {
  try {
    const raw = localStorage.getItem('transactions') || '[]'
    let history = JSON.parse(raw)
    
    // Pastikan setiap transaksi punya field default
    history = history.map(t => ({
      ...t,
      cashPaid: t.cashPaid != null ? Number(t.cashPaid) : 0,
      change: t.change != null ? Number(t.change) : 0,
      payment: t.payment || 'Tidak Diketahui'
    }))

    let filtered = [...history]

    // Filter berdasarkan rentang tanggal
    if (startDate.value || endDate.value) {
      filtered = filtered.filter(t => {
        const transDate = parseDateString(t.date)
        if (!transDate) return false

        let inRange = true
        if (startDate.value) {
          const start = new Date(startDate.value).setHours(0, 0, 0, 0)
          inRange = inRange && transDate.getTime() >= start
        }
        if (endDate.value) {
          const end = new Date(endDate.value).setHours(23, 59, 59, 999)
          inRange = inRange && transDate.getTime() <= end
        }
        return inRange
      })
    }

    // Filter metode pembayaran
    if (paymentFilter.value) {
      filtered = filtered.filter(t =>
        t.payment && t.payment.toLowerCase().includes(paymentFilter.value)
      )
    }

    // SORTING: terbaru di atas (berdasarkan id atau timestamp)
    filtered.sort((a, b) => {
      const idA = a.id ?? 0
      const idB = b.id ?? 0
      return idB - idA
    })

    transactions.value = filtered
  } catch (e) {
    console.error('Gagal memuat transaksi:', e)
    transactions.value = []
  }
}

function applyFilters() {
  loadTransactions()
}

function refreshAll() {
  startDate.value = ''
  endDate.value = ''
  paymentFilter.value = ''
  loadTransactions()
}

// === MODAL ===
function viewInvoice(transaction) {
  // Pastikan field numerik ada
  const safeTrans = {
    ...transaction,
    cashPaid: transaction.cashPaid != null ? Number(transaction.cashPaid) : 0,
    change: transaction.change != null ? Number(transaction.change) : 0
  }
  currentInvoice.value = safeTrans
  showInvoiceModal.value = true
}

function closeInvoiceModal() {
  showInvoiceModal.value = false
}

// === DOWNLOAD & PRINT ===
async function downloadStruk(transaction) {
  const safeTrans = {
    ...transaction,
    cashPaid: transaction.cashPaid != null ? Number(transaction.cashPaid) : 0,
    change: transaction.change != null ? Number(transaction.change) : 0
  }
  currentInvoice.value = safeTrans
  showInvoiceModal.value = true
  await nextTick()

  const strukContent = document.querySelector('.struk-content')
  if (!strukContent) {
    alert('Gagal membuat struk. Coba lagi.')
    showInvoiceModal.value = false
    return
  }

  try {
    // Clone struk content untuk print
    const printContent = strukContent.cloneNode(true)
    document.body.appendChild(printContent)
    printContent.style.position = 'absolute'
    printContent.style.left = '-9999px'
    printContent.style.width = '300px'
    printContent.style.padding = '10px'
    printContent.style.fontFamily = "'Courier New', monospace"
    printContent.style.fontSize = '14px'
    printContent.style.lineHeight = '1.4'
    printContent.style.backgroundColor = '#fff'
    
    const originalTitle = document.title
    document.title = `Struk_${transaction.id || 'unknown'}`
    
    setTimeout(() => {
      window.print()
      document.body.removeChild(printContent)
      document.title = originalTitle
      showInvoiceModal.value = false
    }, 500)
  } catch (err) {
    console.error('Error print struk:', err)
    alert('Gagal mencetak struk. Pastikan browser mendukung print.')
    showInvoiceModal.value = false
  }
}

// === FORMAT ===
function formatRupiah(angka) {
  if (angka == null || isNaN(angka)) angka = 0
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(angka)
}

const filteredTransactions = computed(() => {
  return transactions.value
})
</script>

<style scoped>
.kasir-app {
  min-height: 100vh;
  background: #F7F4D5;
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
  border-bottom: 1px solid #D3968C;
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
  background: #F7F4D5;
  padding: 4px;
  border: 1px solid #D3968C;
}

.header-text .line1 {
  font-weight: 700;
  font-size: 20px;
  color: #0A3323;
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
  background: #F7F4D5;
  display: flex;
  align-items: center;
  justify-content: center;
  text-decoration: none;
  transition: all 0.25s ease;
  border: 1px solid #D3968C;
}

.cart-icon:hover {
  background: #F0E9D2;
  transform: scale(1.05);
  border-color: #839958;
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.15);
}

.cart-icon svg {
  width: 24px;
  height: 24px;
  stroke: #0A3323;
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
  color: #0A3323;
}

.avatar {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid #F7F4D5;
  box-shadow: 0 2px 6px rgba(10, 51, 35, 0.08);
}

.dropdown-menu {
  position: absolute;
  top: 50px;
  right: 0;
  background: white;
  border: 1px solid #D3968C;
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
  color: #0A3323;
  transition: all 0.2s ease;
  font-weight: 500;
}

.dropdown-menu button:hover {
  background: #F7F4D5;
  color: #105666;
  border-left: 3px solid #839958;
}

/* === Layout Utama === */
.app-layout {
  display: flex;
  flex: 1;
  height: calc(100vh - 78px);
}

.sidebar {
  width: 240px;
  background: #F7F4D5;
  border-right: 1px solid #D3968C;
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
  color: #0A3323;
  text-decoration: none;
  font-weight: 500;
  font-size: 15px;
  transition: all 0.25s ease;
  border-radius: 10px;
  margin-bottom: 4px;
}

.sidebar .menu-item:hover {
  background: #F0E9D2;
  color: #105666;
}

.sidebar .menu-item.active {
  background: #839958;
  color: #0A3323;
  font-weight: 600;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
  border-left: 3px solid #105666;
}

.menu-icon {
  width: 24px;
  height: 24px;
  stroke: currentColor;
  stroke-width: 2;
  transition: stroke 0.2s ease;
}

.sidebar .menu-item.active .menu-icon {
  stroke: #0A3323;
}

.sidebar .menu-item:hover .menu-icon {
  stroke: #105666;
}

/* === Main Content === */
.main-content {
  flex: 1;
  padding: 32px;
  background: #F7F4D5;
  overflow-y: auto;
}

.main-content h2 {
  margin-top: 0;
  font-size: 26px;
  font-weight: 700;
  color: #105666;
  margin-bottom: 28px;
  letter-spacing: -0.5px;
}

/* === Buttons === */
.btn-refresh {
  display: flex;
  align-items: center;
  gap: 6px;
  background: #F7F4D5;
  color: #0A3323;
  border: 1px solid #D3968C;
  padding: 8px 16px;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.25s ease;
  box-shadow: 0 2px 6px rgba(131, 153, 88, 0.1);
}

.btn-refresh:hover {
  background: #F0E9D2;
  border-color: #839958;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.15);
}

.btn-action {
  background: #F7F4D5;
  color: #0A3323;
  border: 1px solid #D3968C;
  padding: 6px 12px;
  border-radius: 6px;
  font-size: 13px;
  font-weight: 500;
  transition: all 0.25s ease;
  cursor: pointer;
  min-width: auto;
  margin-left: 8px;
}

.btn-action:hover {
  background: #F0E9D2;
  border-color: #839958;
  transform: translateY(-2px);
  box-shadow: 0 2px 6px rgba(131, 153, 88, 0.1);
}

.btn-action.download {
  background: #F7F4D5;
  color: #0A3323;
  border: 1px solid #D3968C;
}

.btn-action.download:hover {
  background: #F0E9D2;
  border-color: #839958;
}

/* === Filter Section === */
.filter-section {
  background: white;
  border-radius: 12px;
  padding: 24px;
  margin-bottom: 28px;
  border: 1px solid #D3968C;
  box-shadow: 0 4px 16px rgba(10, 51, 35, 0.08);
}

.filter-section label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #0A3323;
  font-size: 14px;
  letter-spacing: -0.2px;
}

.filter-section input,
.filter-section select {
  width: 100%;
  padding: 12px 14px;
  border: 1px solid #D3968C;
  border-radius: 8px;
  font-size: 14px;
  transition: all 0.25s ease;
  background: #F7F4D5;
  color: #0A3323;
}

.filter-section input:focus,
.filter-section select:focus {
  outline: none;
  border-color: #839958;
  background: white;
  box-shadow: 0 0 0 3px rgba(131, 153, 88, 0.15);
}

.filter-section button {
  padding: 10px 20px;
  background: #839958;
  color: #0A3323;
  border: 1px solid #839958;
  border-radius: 8px;
  font-weight: 600;
  font-size: 14px;
  cursor: pointer;
  transition: all 0.25s ease;
  box-shadow: 0 2px 6px rgba(131, 153, 88, 0.15);
}

.filter-section button:hover {
  background: #758D4F;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
}

/* === Transaction List === */
.transaction-list {
  background: white;
  border-radius: 14px;
  padding: 24px;
  box-shadow: 0 4px 16px rgba(10, 51, 35, 0.08);
  border: 1px solid #D3968C;
}

.transaction-item {
  padding: 20px 0;
  border-bottom: 1px solid #D3968C;
}

.transaction-item:last-child {
  border-bottom: none;
}

.transaction-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 20px;
}

.transaction-info {
  flex: 1;
}

.info-row {
  display: flex;
  margin-bottom: 10px;
  font-size: 14px;
}

.label {
  font-weight: 600;
  color: #0A3323;
  width: 100px;
  letter-spacing: -0.2px;
}

.value {
  color: #4b5563;
}

/* Pre-order Badge di List */
.preorder-badge-small {
  margin-top: 8px;
  padding: 6px 10px;
  background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
  border: 1px solid #f59e0b;
  border-radius: 6px;
  width: fit-content;
}

.preorder-badge-small .label {
  color: #92400e;
  font-weight: 600;
}

.preorder-badge-small .value {
  color: #92400e;
  font-weight: 600;
}

.detail-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 16px;
}

.detail-table th,
.detail-table td {
  padding: 12px 14px;
  text-align: left;
  font-size: 14px;
}

.detail-table th {
  background: #F7F4D5;
  font-weight: 600;
  color: #0A3323;
  border-bottom: 1px solid #D3968C;
}

.detail-table td {
  border-bottom: 1px solid #D3968C;
  color: #0A3323;
}

/* Badge Pre-Order di Tabel */
.preorder-table-badge {
  display: inline-block;
  margin-left: 8px;
  padding: 2px 6px;
  background: #fffbeb;
  border: 1px solid #f59e0b;
  border-radius: 4px;
  font-size: 10px;
  font-weight: 600;
  color: #92400e;
  vertical-align: middle;
}

/* === MODAL DENGAN SCROLL === */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(10, 51, 35, 0.7);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 2000;
  backdrop-filter: blur(4px);
  padding: 20px;
}

.modal-scroll-container {
  width: 100%;
  max-width: 480px;
  max-height: 90vh;
  display: flex;
  flex-direction: column;
}

.modal-content {
  background: white;
  border-radius: 16px;
  box-shadow: 0 12px 48px rgba(10, 51, 35, 0.18);
  border: 1px solid #D3968C;
  display: flex;
  flex-direction: column;
  max-height: 90vh;
  overflow: hidden;
}

.modal-header {
  padding: 20px 24px;
  border-bottom: 1px solid #D3968C;
  display: flex;
  justify-content: space-between;
  align-items: center;
  position: relative;
}

.modal-header h3 {
  margin: 0;
  color: #0A3323;
  font-size: 20px;
}

.close-btn {
  background: none;
  border: none;
  font-size: 32px;
  color: #B33C3C;
  cursor: pointer;
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  transition: all 0.2s ease;
}

.close-btn:hover {
  background: #FFF5F5;
  color: #A02C2C;
  transform: scale(1.1);
}

.struk-scrollable {
  flex: 1;
  overflow-y: auto;
  padding: 0 24px;
  max-height: calc(90vh - 140px);
}

/* === Struk Content === */
.struk-content {
  font-family: 'Courier New', monospace;
  font-size: 14px;
  line-height: 1.6;
  text-align: center;
  padding: 24px 0;
  min-height: 400px;
  width: 100%;
  max-width: 300px;
}

.struk-header {
  text-align: center;
  margin-bottom: 20px;
}

.store-name {
  font-size: 20px;
  font-weight: 700;
  margin: 0 0 6px 0;
  color: #0A3323;
}

.store-address {
  font-size: 12px;
  margin: 0 0 6px 0;
  color: #0A3323;
}

.store-date {
  font-size: 13px;
  margin: 0 0 6px 0;
  color: #0A3323;
}

.store-cashier {
  font-size: 13px;
  margin: 0 0 10px 0;
  color: #0A3323;
}

.struk-items {
  margin: 20px 0;
  text-align: left;
}

.struk-item .item-row {
  display: flex;
  justify-content: space-between;
  margin-bottom: 10px;
  font-size: 13px;
}

.struk-item .item-row .item-left {
  display: flex;
  flex-direction: column;
  gap: 2px;
  max-width: 60%;
}

.struk-item .item-row .item-left .item-name {
  font-weight: 600;
  color: #0A3323;
}

.struk-item .item-row .item-left .struk-preorder-badge {
  font-size: 10px;
  color: #f59e0b;
  font-weight: bold;
  margin-left: 4px;
}

.struk-item .item-row .item-right {
  text-align: right;
  min-width: 40%;
  font-weight: 600;
  color: #0A3323;
}

.struk-preorder-info {
  margin: 20px 0;
  padding: 16px;
  background: #FFFBEA;
  border-radius: 8px;
  border: 1px solid #D3968C;
}

.info-divider {
  font-size: 14px;
  color: #D3968C;
  margin: 8px 0;
  letter-spacing: 1px;
  text-align: center;
}

.info-title {
  font-weight: 700;
  color: #839958;
  margin: 0 0 12px 0;
  font-size: 14px;
  text-align: center;
}

.preorder-item {
  margin-bottom: 12px;
  padding-bottom: 12px;
  border-bottom: 1px dashed #D3968C;
}

.preorder-item .item-name {
  font-weight: 600;
  color: #0A3323;
  margin: 0 0 6px 0;
  font-size: 13px;
  text-align: left;
}

.preorder-item .item-date {
  margin: 2px 0;
  font-size: 12px;
  color: #0A3323;
  text-align: left;
}

.preorder-item .item-date .label {
  font-weight: 600;
  color: #839958;
  display: inline-block;
  width: 70px;
}

.preorder-item .item-date .value {
  margin-left: 4px;
}

.preorder-item .item-date .value.pickup {
  color: #105666;
  font-weight: 600;
}

.warning-text {
  font-weight: 600;
  color: #B33C3C;
  margin: 12px 0 0 0;
  font-size: 12px;
  padding-top: 8px;
  border-top: 1px dashed #D3968C;
  text-align: center;
}

.struk-summary {
  margin-top: 20px;
  padding-top: 16px;
  border-top: 2px solid #D3968C;
  text-align: center;
}

.summary-row {
  display: flex;
  justify-content: space-between;
  margin-bottom: 8px;
  font-size: 14px;
}

.summary-label {
  font-weight: 600;
  color: #0A3323;
  text-align: left;
  width: 130px;
}

.summary-value {
  font-weight: 600;
  color: #105666;
  text-align: right;
  width: 120px;
}

.struk-footer {
  margin-top: 20px;
  padding-top: 16px;
  border-top: 2px solid #D3968C;
  padding-bottom: 20px;
  text-align: center;
}

.footer-text {
  font-size: 13px;
  font-weight: 600;
  color: #0A3323;
  margin: 0;
}

.preorder-footer {
  font-size: 12px;
  color: #839958;
  font-weight: 600;
  margin-top: 8px;
}

.modal-footer {
  padding: 16px 24px;
  border-top: 1px solid #D3968C;
  background: #F7F4D5;
  display: flex;
  justify-content: center;
  flex-shrink: 0;
}

.btn-print {
  background: #839958;
  color: #0A3323;
  border: 1px solid #839958;
  padding: 14px 28px;
  border-radius: 10px;
  cursor: pointer;
  font-weight: 600;
  font-size: 15px;
  transition: all 0.25s ease;
  box-shadow: 0 3px 8px rgba(131, 153, 88, 0.25);
  display: flex;
  align-items: center;
  gap: 8px;
  width: 100%;
  max-width: 300px;
}

.btn-print:hover {
  background: #758D4F;
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(131, 153, 88, 0.3);
}

.btn-print:active {
  transform: translateY(0);
}
</style>

<style>
/* Print Styles */
@media print {
  @page {
    size: auto;
    margin: 0;
  }
  
  body * {
    visibility: hidden;
  }
  
  .struk-content,
  .struk-content * {
    visibility: visible;
  }
  
  .struk-content {
    position: absolute;
    left: 0;
    top: 0;
    width: 300px !important;
    margin: 0 auto;
    padding: 15px !important;
    font-family: 'Courier New', monospace !important;
    font-size: 14px !important;
    line-height: 1.4 !important;
    background: white !important;
    box-shadow: none !important;
    border: none !important;
    border-radius: 0 !important;
  }
  
  .store-name {
    font-size: 18px !important;
    font-weight: 700 !important;
  }
  
  .store-address {
    font-size: 12px !important;
  }
  
  .store-date,
  .store-cashier {
    font-size: 13px !important;
  }
  
  .struk-items {
    margin: 15px 0 !important;
  }
  
  .item-row {
    margin-bottom: 8px !important;
  }
  
  .item-name {
    font-size: 13px !important;
  }
  
  .struk-preorder-badge {
    font-size: 10px !important;
  }
  
  .info-divider {
    font-size: 12px !important;
  }
  
  .info-title {
    font-size: 14px !important;
  }
  
  .preorder-item {
    margin-bottom: 10px !important;
  }
  
  .item-date {
    font-size: 12px !important;
  }
  
  .summary-label {
    width: 110px !important;
    font-size: 13px !important;
  }
  
  .summary-value {
    width: 100px !important;
    font-size: 13px !important;
  }
  
  .footer-text {
    font-size: 13px !important;
  }
  
  .preorder-footer {
    font-size: 12px !important;
  }
}
</style>
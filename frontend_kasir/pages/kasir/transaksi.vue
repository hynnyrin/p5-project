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

    <!-- Layout Utama -->
    <div class="app-layout">
      <!-- Sidebar -->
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
        <!-- Judul halaman -->
        <h2 class="mb-6">Invoice Penjualan</h2>

        <!-- Jika tidak ada transaksi -->
        <div v-if="!transaction" class="empty-state-card">
          <p class="text-gray-500 text-center py-8">Belum ada transaksi untuk ditampilkan.</p>
          <div class="text-center">
            <button @click="goToKeranjang" class="btn btn-secondary">Kembali ke Keranjang</button>
          </div>
        </div>

        <!-- Jika ada transaksi -->
        <div v-else class="invoice-container">
          <div class="invoice-header">
            <div class="invoice-logo">
              <img src="/logo.png" alt="Logo SMK" class="logo-img" />
            </div>
            <div class="invoice-title">
              <h3>Invoice Penjualan</h3>
            </div>
            <div class="invoice-actions">
              <div class="user-info">
                <span>{{ userName }}</span>
              </div>
            </div>
          </div>

          <div class="invoice-details">
            <div class="detail-row">
              <label>Tanggal</label>
              <span>: {{ transaction.tanggal_beli || transaction.date }}</span>
            </div>
            <div class="detail-row">
              <label>Kasir</label>
              <span>: {{ transaction.cashier }}</span>
            </div>
            <div class="detail-row">
              <label>Pembayaran</label>
              <span>: <strong>{{ transaction.payment }}</strong></span>
            </div>

            <!-- ✅ Tampilkan info pre-order jika ada -->
            <div v-if="hasPreOrderItems" class="preorder-info-box">
              <div class="info-icon">ℹ️</div>
              <div class="info-content">
                <p class="info-title">Informasi Pre-Order</p>
                <p class="info-text">
                  <span class="font-semibold">Produk Pre-Order:</span> {{ preOrderItemCount }} item
                </p>
                <p v-if="transaction.tanggal_ambil" class="info-text">
                  <span class="font-semibold">Tanggal Pengambilan:</span> {{ transaction.tanggal_ambil }}
                </p>
                <p class="info-text warning">
                  ⚠️ Harap simpan invoice sebagai bukti pengambilan
                </p>
              </div>
            </div>
          </div>

          <!-- Tabel Produk -->
          <div class="invoice-table">
            <table>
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
                <tr v-for="(item, index) in transaction.items" :key="index">
                  <td>{{ index + 1 }}</td>
                  <td>
                    <div class="product-cell">
                      <span>{{ item.nama_produk }}</span>
                      <!-- ✅ Tampilkan label pre-order -->
                      <div v-if="isPreOrderItem(item)" class="preorder-badge">
                        Pre-Order
                      </div>
                    </div>
                  </td>
                  <td>{{ item.quantity }}</td>
                  <td>{{ formatRupiah(item.harga_jual) }}</td>
                  <td>{{ formatRupiah(item.total) }}</td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- ✅ Detail Pre-Order Items -->
          <div v-if="hasPreOrderItems" class="preorder-detail-section">
            <h4 class="section-title">📋 Detail Produk Pre-Order</h4>
            <div class="preorder-detail-list">
              <div v-for="(item, index) in preOrderItems" :key="index" class="preorder-detail-item">
                <div class="detail-left">
                  <span class="product-name">{{ item.nama_produk }}</span>
                  <span class="quantity">Qty: {{ item.quantity }}</span>
                </div>
                <div class="detail-right">
                  <div class="date-info">
                    <span class="label">Beli:</span>
                    <span class="value">{{ item.tanggal_beli || formatDate(new Date()) }}</span>
                  </div>
                  <div class="date-info">
                    <span class="label">Ambil:</span>
                    <span class="value pickup-date">{{ item.tanggal_ambil || '-' }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Ringkasan Total -->
          <div class="invoice-summary">
            <div class="summary-row">
              <span>Grand Total:</span>
              <span>{{ formatRupiah(transaction.grandTotal) }}</span>
            </div>
            <div class="summary-row">
              <span>Total Keuntungan:</span>
              <span class="positive">{{ formatRupiah(totalKeuntungan) }}</span>
            </div>
            <div class="summary-row">
              <span>Tunai:</span>
              <input
                v-model.number="cashPayment"
                type="number"
                min="0"
                class="cash-input"
                placeholder="Masukkan jumlah tunai"
              />
            </div>
            <!-- ✅ TAMBAHAN: Estimasi Pre-Order -->
            <div v-if="isPreOrder" class="summary-row">
              <span>Pre-order:</span>
              <span>{{ preOrderDays }}</span>
            </div>
            <!-- ✅ PESAN ERROR JIKA TUNAI KURANG -->
            <div v-if="cashPayment < transaction.grandTotal" class="text-red-500 text-sm mt-1">
              ⚠ Tunai harus ≥ {{ formatRupiah(transaction.grandTotal) }}
            </div>
            <div v-if="cashPayment > 0" class="summary-row">
              <span>Kembali:</span>
              <span :class="{ positive: changeAmount > 0 }">{{ formatRupiah(changeAmount) }}</span>
            </div>
          </div>

          <!-- ✅ TOMBOL KONFIRMASI DI BAWAH CARD INVOICE -->
          <div class="invoice-actions-bottom">
            <button
              @click="printInvoice"
              :disabled="!canPrint"
              class="btn btn-primary"
            >
              Konfirmasi
            </button>
          </div>
        </div>
      </main>
    </div>

    <!-- Modal Cetak Struk (DENGAN SCROLL) -->
    <div v-if="showPrintModal" class="modal-overlay" @click.self="closeModal">
      <div class="modal-scroll-container">
        <div class="modal-content">
          <div class="modal-header">
            <h3 class="text-center font-bold">Struk Pembayaran</h3>
            <button @click="closeModal" class="close-btn">×</button>
          </div>
          <div class="struk-scrollable">
            <div class="struk-content">
              <div class="struk-header">
                <h4>Kasir SMK Negeri 71</h4>
                <p>Jl. Dr. KRT Radjiman Widyodiningrat, Jatinegara, Kec. Cakung, Kota Jakarta Timur</p>
                <p>Tanggal: {{ transaction?.tanggal_beli || transaction?.date }}</p>
                <p>Kasir: {{ transaction?.cashier }}</p>
              </div>
              <div class="struk-items">
                <div v-for="(item, index) in transaction?.items" :key="index" class="struk-item">
                  <div class="item-row">
                    <div class="item-left">
                      <span>{{ item.nama_produk }}</span>
                      <!-- ✅ Tampilkan label pre-order di struk -->
                      <span v-if="isPreOrderItem(item)" class="struk-preorder-badge">[PRE-ORDER]</span>
                       <span v-else class="struk-ready-badge">[AMBIL LANGSUNG]</span>
                    </div>
                    <span class="item-right">{{ item.quantity }} × {{ formatRupiah(item.harga_jual) }} = {{ formatRupiah(item.total) }}</span>
                  </div>
                </div>
              </div>

              <!-- ✅ Informasi Pre-Order di Struk -->
              <div v-if="hasPreOrderItems" class="struk-preorder-info">
                <div class="info-divider">━━━━━━━━━━━━━━━━━━━━━━━━</div>
                <p class="info-title">ℹ️ INFORMASI PRE-ORDER</p>
                <div v-for="(item, index) in preOrderItems" :key="index" class="preorder-item">
                  <p class="item-name">{{ item.nama_produk }}</p>
                  <p class="item-date">
                    <span class="label">Tanggal Beli:</span>
                    <span class="value">{{ item.tanggal_beli || '-' }}</span>
                  </p>
                  <p class="item-date">
                    <span class="label">Tanggal Ambil:</span>
                    <span class="value pickup">{{ item.tanggal_ambil || '-' }}</span>
                  </p>
                </div>
                <p class="warning-text">⚠️ HARAP SIMPAN STRUK INI SEBAGAI BUKTI PENGAMBILAN</p>
                <div class="info-divider">━━━━━━━━━━━━━━━━━━━━━━━━</div>
              </div>

              <div class="struk-summary">
                <div class="summary-row">
                  <span>Grand Total</span>
                  <span>{{ formatRupiah(transaction?.grandTotal) }}</span>
                </div>
                <div class="summary-row">
                  <span>Tunai</span>
                  <span>{{ formatRupiah(cashPayment) }}</span>
                </div>
                <!-- ✅ TAMBAHAN: Estimasi Pre-Order di Struk -->
                <div v-if="isPreOrder" class="summary-row">
                  <span>Pre-order</span>
                  <span>{{ preOrderDays }}</span>
                </div>
                <div class="summary-row">
                  <span>Kembali</span>
                  <span>{{ formatRupiah(changeAmount) }}</span>
                </div>
              </div>
              <div class="struk-footer">
                <p>TERIMA KASIH ATAS KUNJUNGANNYA</p>
                <p v-if="hasPreOrderItems" class="preorder-footer">
                  Produk Pre-Order dapat diambil sesuai tanggal di atas
                </p>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button @click="downloadStruk" class="btn-print">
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
import html2canvas from 'html2canvas'

const router = useRouter()
const route = useRoute()

const menuItems = [
  { path: '/kasir', label: 'Kategori', icon: 'folder', exact: true },
  { path: '/kasir/produk', label: 'Produk', icon: 'produk', exact: true },
  { path: '/kasir/transaksi', label: 'Transaksi', icon: 'transaksi', exact: false },
  { path: '/kasir/laporan', label: 'Laporan', icon: 'laporan', exact: false }
]

function isActive(path) {
  if (path === '/kasir') {
    return route.path === path
  }
  return route.path.startsWith(path)
}

const transaction = ref(null)
const cashPayment = ref(0)
const showPrintModal = ref(false)
const allProducts = ref([])
const userName = ref('Kasir')
const userAvatar = ref('/logo.png')
const userDropdown = ref(null)
const showDropdown = ref(false)

// ✅ TAMBAHAN: Estimasi Pre-Order
const preOrderDays = computed(() => {
  return transaction.value?.estimasiPreOrder || ''
})

const isPreOrder = computed(() => {
  return transaction.value?.items?.some(item => item.stok === -1)
})

onMounted(async () => {
  loadUserProfile()
  await loadProductsFromApi()
  loadLastTransaction()
  document.addEventListener('click', clickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', clickOutside)
})

function clickOutside(e) {
  if (showDropdown.value && userDropdown.value && !userDropdown.value.contains(e.target)) {
    showDropdown.value = false
  }
}

function toggleDropdown() {
  showDropdown.value = !showDropdown.value
}

function goToProfile() {
  showDropdown.value = false
  router.push('/kasir/profile')
}

function goToKeranjang() {
  router.push('/kasir/keranjang')
}

function logout() {
  showDropdown.value = false
  localStorage.clear()
  router.push('/')
}

// ✅ DIPERBAIKI: gunakan backtick (`) untuk template literal
function resolveImageUrl(path) {
  if (!path) return '/placeholder.png'
  if (path.startsWith('http')) return path
  return `http://localhost:8000/storage/${path}`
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

async function loadProductsFromApi() {
  try {
    const res = await fetch('http://localhost:8000/api/produk')
    if (!res.ok) throw new Error('Gagal mengambil data produk')
    const data = await res.json()
    allProducts.value = data.data || []
  } catch (err) {
    console.error('Gagal muat data produk:', err)
  }
}

function loadLastTransaction() {
  try {
    const saved = localStorage.getItem('transactions')
    if (!saved) {
      transaction.value = null
      return
    }
    const history = JSON.parse(saved)
    if (Array.isArray(history) && history.length > 0) {
      transaction.value = history[history.length - 1]
    } else {
      transaction.value = null
    }
  } catch (err) {
    console.error('Error loading transactions:', err)
    transaction.value = null
  }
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

// ✅ Helper untuk cek pre-order
function isPreOrderItem(item) {
  const product = allProducts.value.find(p => p.id === item.id)
  return product && product.ketersediaan === 'tidak_tersedia'
}

// ✅ Format RP SESUAI STANDAR INDONESIA: Rp 40.000
function formatRupiah(angka) {
  if (angka == null) angka = 0
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(angka)
}

function calculateTotalProfit(items) {
  if (!items || items.length === 0) return 0
  return items.reduce((total, item) => {
    const profitPerItem = (item.harga_jual - (item.modal || 0)) * item.quantity
    return total + profitPerItem
  }, 0)
}

const totalKeuntungan = computed(() => {
  return calculateTotalProfit(transaction.value?.items || [])
})

// ✅ Cek apakah ada produk pre-order
const hasPreOrderItems = computed(() => {
  return transaction.value?.items?.some(item => isPreOrderItem(item)) || false
})

// ✅ Hitung jumlah produk pre-order
const preOrderItemCount = computed(() => {
  return transaction.value?.items?.filter(item => isPreOrderItem(item)).length || 0
})

// ✅ Daftar produk pre-order
const preOrderItems = computed(() => {
  return transaction.value?.items?.filter(item => isPreOrderItem(item)) || []
})

async function sendToDatabase() {
  if (!transaction.value) return

  const today = new Date().toISOString().split('T')[0]
  let shortDetail = ""
  if (transaction.value.items && transaction.value.items.length > 0) {
    const productNames = transaction.value.items.map(item => item.nama_produk).join(", ")
    shortDetail = `Produk: ${productNames.substring(0, 200)}...`
  }

  const totalHargaStr = String(transaction.value.grandTotal)
  const totalKeuntunganStr = String(totalKeuntungan.value)
  const firstProductId = transaction.value.items.length > 0 ? String(transaction.value.items[0].id) : null

  const payload = {
    tanggal_pembelian: today,
    total_harga: totalHargaStr,
    total_keuntungan: totalKeuntunganStr,
    fid_admin: "10",
    fid_produk: firstProductId,
    detail: shortDetail
  }

  try {
    const response = await fetch('http://localhost:8000/api/transaksi', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    })

    const data = await response.json()
    if (!data.success) {
      alert('Gagal simpan ke database: ' + (data.message || 'Unknown error'))
    } else {
      alert('✅ Data berhasil disimpan ke database!')
    }
  } catch (err) {
    console.error('Error kirim ke database:', err)
    alert('❌ Pastikan Laravel berjalan di port 8000.')
  }
}

// ✅ VALIDASI TUNAI SEBELUM KONFIRMASI
function printInvoice() {
  if (!transaction.value) {
    alert('Tidak ada transaksi untuk dicetak.')
    return
  }

  if (cashPayment.value < transaction.value.grandTotal) {
    alert('Jumlah tunai tidak mencukupi!')
    return
  }

  sendToDatabase()
  showPrintModal.value = true
}

// ✅ Tutup modal
function closeModal() {
  showPrintModal.value = false
}

// ✅ DOWNLOAD STRUK + SIMPAN KE LOCALSTORAGE UNTUK LAPORAN
async function downloadStruk() {
  if (!transaction.value) return

  // ✅ SIMPAN DATA LENGKAP KE LOCALSTORAGE
  const newRecord = {
    id: Date.now(),
    date: transaction.value.date,
    tanggal_beli: transaction.value.tanggal_beli || transaction.value.date,
    cashier: userName.value,
    payment: 'Tunai',
    grandTotal: transaction.value.grandTotal,
    items: transaction.value.items,
    cashPaid: cashPayment.value,
    change: Math.max(0, cashPayment.value - transaction.value.grandTotal),
    has_preorder: hasPreOrderItems.value,
    pre_order_count: preOrderItemCount.value,
    pre_order_items: preOrderItems.value
  }

  const saved = localStorage.getItem('transactions') || '[]'
  const history = JSON.parse(saved)
  history.push(newRecord)
  localStorage.setItem('transactions', JSON.stringify(history))

  await nextTick()

  const strukContent = document.querySelector('.struk-content')
  if (!strukContent) {
    alert('Gagal membuat struk. Coba lagi.')
    showPrintModal.value = false
    router.push('/kasir/laporan')
    return
  }

  try {
    // Clone struk content untuk print
    const printContent = strukContent.cloneNode(true)
    document.body.appendChild(printContent)
    printContent.style.position = 'absolute'
    printContent.style.left = '-9999px'
    printContent.style.width = '300px'
    printContent.style.padding = '20px'
    printContent.style.fontFamily = "'Courier New', monospace"
    printContent.style.fontSize = '14px'
    printContent.style.lineHeight = '1.6'
    printContent.style.backgroundColor = '#fff'

    // Print menggunakan window.print()
    const originalTitle = document.title
    document.title = `Struk_${newRecord.id}`

    // Gunakan setTimeout untuk memastikan konten siap
    setTimeout(() => {
      window.print()
      document.body.removeChild(printContent)
      document.title = originalTitle

      // ✅ RESET SEMUA DATA SETELAH PRINT
      localStorage.removeItem('cart')
      transaction.value = null
      cashPayment.value = 0
      showPrintModal.value = false
      alert('✅ Struk berhasil dicetak!')
    }, 500)
  } catch (err) {
    console.error('Error print struk:', err)
    alert('Gagal mencetak struk. Pastikan browser mendukung print.')
    showPrintModal.value = false
    router.push('/kasir/laporan')
  }
}

// ✅ TOMBOL HANYA AKTIF JIKA TUNAI CUKUP
const canPrint = computed(() => {
  return !!transaction.value &&
    cashPayment.value >= (transaction.value.grandTotal || 0) &&
    cashPayment.value > 0
})

const changeAmount = computed(() => {
  return Math.max(0, cashPayment.value - (transaction.value?.grandTotal || 0))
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
  box-shadow: 0 2px 6px rgba(10, 51, 35, 0.08);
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

.main-content h2 {
  margin-top: 0;
  font-size: 26px;
  font-weight: 700;
  color: #105666; /* Midnight Green */
  margin-bottom: 28px;
  letter-spacing: -0.5px;
}

/* === Button Primary === */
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

.btn-primary:hover:not(:disabled) {
  background: #758D4F;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
}

.btn-primary:disabled {
  background: #D3968C; /* Rosy Brown */
  border-color: #D3968C; /* Rosy Brown */
  cursor: not-allowed;
  opacity: 0.6;
}

/* === Button Secondary === */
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

/* === Invoice Container === */
.invoice-container {
  background: white;
  border-radius: 14px;
  padding: 32px;
  box-shadow: 0 6px 24px rgba(10, 51, 35, 0.08);
  margin-bottom: 28px;
  border: 1px solid #D3968C; /* Rosy Brown */
}

.invoice-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 32px;
}

.invoice-logo img {
  width: 48px;
  height: 48px;
  border-radius: 10px;
  border: 1px solid #D3968C; /* Rosy Brown */
  padding: 4px;
  background: #F7F4D5; /* Beige */
}

.invoice-title h3 {
  font-size: 24px;
  font-weight: 700;
  color: #0A3323; /* Dark Green */
  letter-spacing: -0.5px;
}

/* === Invoice Details === */
.invoice-details {
  background: #F7F4D5; /* Beige */
  border-radius: 12px;
  padding: 24px;
  margin-bottom: 32px;
  border: 1px solid #D3968C; /* Rosy Brown */
}

.detail-row {
  display: flex;
  margin-bottom: 14px;
  font-size: 15px;
}

.detail-row label {
  width: 110px;
  font-weight: 600;
  color: #0A3323; /* Dark Green */
  letter-spacing: -0.2px;
}

.detail-row span {
  flex: 1;
  color: #4b5563;
}

/* ✅ Pre-order Info Box */
.preorder-info-box {
  margin-top: 16px;
  padding: 16px;
  background: #FFFBEA;
  border-radius: 10px;
  border: 1px solid #D3968C;
  border-left: 4px solid #839958;
  display: flex;
  gap: 12px;
  align-items: flex-start;
}

.preorder-info-box .info-icon {
  font-size: 24px;
  flex-shrink: 0;
}

.preorder-info-box .info-content {
  flex: 1;
}

.preorder-info-box .info-title {
  font-weight: 700;
  color: #839958;
  margin: 0 0 8px 0;
  font-size: 15px;
}

.preorder-info-box .info-text {
  margin: 4px 0;
  font-size: 13px;
  color: #0A3323;
}

.preorder-info-box .info-text .font-semibold {
  color: #105666;
  font-weight: 600;
}

.preorder-info-box .info-text.warning {
  color: #B33C3C;
  font-weight: 600;
  margin-top: 8px;
  padding-top: 8px;
  border-top: 1px dashed #D3968C;
}

/* ✅ Badge Ambil Langsung di Struk */
.struk-item .item-row .item-left .struk-ready-badge {
  font-size: 10px;
  color: #22c55e; /* Hijau */
  font-weight: bold;
}

/* === Invoice Table === */
.invoice-table {
  border-radius: 12px;
  overflow: hidden;
  margin-bottom: 32px;
  box-shadow: 0 4px 16px rgba(10, 51, 35, 0.08);
  border: 1px solid #D3968C; /* Rosy Brown */
}

.invoice-table table {
  width: 100%;
  border-collapse: collapse;
}

.invoice-table th,
.invoice-table td {
  padding: 14px 16px;
  text-align: left;
  font-size: 14px;
}

.invoice-table th {
  background: #F7F4D5; /* Beige */
  font-weight: 600;
  color: #0A3323; /* Dark Green */
  border-bottom: 1px solid #D3968C; /* Rosy Brown */
}

.invoice-table td {
  border-bottom: 1px solid #D3968C; /* Rosy Brown */
  color: #0A3323; /* Dark Green */
}

.invoice-table tr:last-child td {
  border-bottom: none;
}

/* ✅ Product Cell with Pre-order Badge */
.product-cell {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.preorder-badge {
  display: inline-block;
  padding: 2px 8px;
  background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
  border: 1px solid #f59e0b;
  border-radius: 4px;
  font-size: 11px;
  font-weight: 600;
  color: #92400e;
  width: fit-content;
}

/* ✅ Pre-order Detail Section */
.preorder-detail-section {
  background: #FFFBEA;
  border-radius: 12px;
  padding: 20px;
  margin-bottom: 32px;
  border: 1px solid #D3968C;
}

.preorder-detail-section .section-title {
  font-size: 16px;
  font-weight: 700;
  color: #839958;
  margin: 0 0 16px 0;
}

.preorder-detail-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.preorder-detail-item {
  display: flex;
  justify-content: space-between;
  padding: 12px;
  background: white;
  border-radius: 8px;
  border: 1px solid #D3968C;
}

.preorder-detail-item .detail-left {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.preorder-detail-item .product-name {
  font-weight: 600;
  color: #0A3323;
  font-size: 14px;
}

.preorder-detail-item .quantity {
  font-size: 12px;
  color: #6b7280;
}

.preorder-detail-item .detail-right {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 4px;
}

.preorder-detail-item .date-info {
  display: flex;
  gap: 6px;
  font-size: 12px;
}

.preorder-detail-item .date-info .label {
  font-weight: 600;
  color: #839958;
}

.preorder-detail-item .date-info .value {
  color: #0A3323;
}

.preorder-detail-item .date-info .value.pickup-date {
  color: #105666;
  font-weight: 600;
}

/* === Invoice Summary === */
.invoice-summary {
  background: #F7F4D5; /* Beige */
  border-radius: 12px;
  padding: 24px;
  border: 1px solid #D3968C; /* Rosy Brown */
}

.summary-row {
  display: flex;
  justify-content: space-between;
  padding: 12px 0;
  font-size: 15px;
}

.summary-row span:first-child {
  font-weight: 600;
  color: #0A3323; /* Dark Green */
}

.summary-row span:last-child {
  font-weight: 600;
  color: #105666; /* Midnight Green */
}

/* === Cash Input === */
.cash-input {
  width: 100%;
  max-width: 120px;
  padding: 12px 14px;
  border: 1px solid #D3968C; /* Rosy Brown */
  border-radius: 8px;
  font-size: 15px;
  background: #F7F4D5; /* Beige */
  color: #0A3323; /* Dark Green */
  transition: all 0.25s ease;
}

.cash-input:focus {
  outline: none;
  border-color: #839958; /* Moss Green */
  background: white;
  box-shadow: 0 0 0 3px rgba(131, 153, 88, 0.15);
}

.positive {
  color: #839958; /* Moss Green */
  font-weight: 600;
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
  border: 1px solid #D3968C; /* Rosy Brown */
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

/* ✅ AREA YANG BISA DI-SCROLL */
.struk-scrollable {
  flex: 1;
  overflow-y: auto;
  padding: 0 24px;
  max-height: calc(90vh - 140px); /* Header + Footer height */
}

/* === Struk Content === */
.struk-content {
  font-family: 'Courier New', monospace;
  font-size: 14px;
  line-height: 1.6;
  text-align: center;
  padding: 24px 0;
  min-height: 400px; /* Minimum height untuk konten */
}

.struk-header h4 {
  font-size: 22px;
  font-weight: 700;
  margin: 0 0 14px;
  color: #0A3323; /* Dark Green */
}

.struk-header p {
  font-size: 14px;
  margin: 6px 0;
  color: #0A3323; /* Dark Green */
}

.struk-items {
  margin: 24px 0;
  text-align: left;
}

.struk-item .item-row {
  display: flex;
  justify-content: space-between;
  margin-bottom: 12px;
  font-size: 14px;
}

.struk-item .item-row .item-left {
  display: flex;
  flex-direction: column;
  gap: 2px;
  max-width: 60%;
}

.struk-item .item-row .item-left .struk-preorder-badge {
  font-size: 10px;
  color: #f59e0b;
  font-weight: bold;
}

.struk-item .item-row .item-right {
  text-align: right;
  min-width: 40%;
}

/* ✅ Struk Pre-order Info */
.struk-preorder-info {
  margin: 20px 0;
  padding: 16px;
  background: #FFFBEA;
  border-radius: 8px;
  border: 1px solid #D3968C;
}

.struk-preorder-info .info-divider {
  font-size: 18px;
  color: #D3968C;
  margin: 8px 0;
  letter-spacing: 2px;
}

.struk-preorder-info .info-title {
  font-weight: bold;
  color: #839958;
  margin: 0 0 12px 0;
  font-size: 14px;
}

.struk-preorder-info .preorder-item {
  margin-bottom: 12px;
  padding-bottom: 12px;
  border-bottom: 1px dashed #D3968C;
}

.struk-preorder-info .preorder-item:last-child {
  margin-bottom: 0;
  padding-bottom: 0;
  border-bottom: none;
}

.struk-preorder-info .preorder-item .item-name {
  font-weight: bold;
  color: #0A3323;
  margin: 0 0 6px 0;
  font-size: 13px;
}

.struk-preorder-info .preorder-item .item-date {
  margin: 2px 0;
  font-size: 12px;
  color: #0A3323;
}

.struk-preorder-info .preorder-item .item-date .label {
  font-weight: bold;
  color: #839958;
}

.struk-preorder-info .preorder-item .item-date .value {
  margin-left: 4px;
}

.struk-preorder-info .preorder-item .item-date .value.pickup {
  color: #105666;
  font-weight: bold;
}

.struk-preorder-info .warning-text {
  font-weight: bold;
  color: #B33C3C;
  margin: 12px 0 0 0;
  font-size: 12px;
  padding-top: 8px;
  border-top: 1px dashed #D3968C;
}

.struk-summary {
  margin-top: 20px;
  padding-top: 16px;
  border-top: 2px solid #D3968C;
}

.struk-summary .summary-row {
  display: flex;
  justify-content: space-between;
  margin-bottom: 8px;
  font-size: 14px;
}

.struk-summary .summary-row span:first-child {
  font-weight: bold;
  color: #0A3323;
}

.struk-summary .summary-row span:last-child {
  font-weight: bold;
  color: #105666;
}

.struk-footer {
  margin-top: 24px;
  padding-top: 16px;
  border-top: 2px solid #D3968C;
  padding-bottom: 24px;
}

.struk-footer p {
  font-size: 13px;
  margin: 4px 0;
  color: #0A3323;
}

.struk-footer .preorder-footer {
  font-size: 12px;
  color: #839958;
  font-weight: bold;
  margin-top: 8px;
}

/* === Modal Footer === */
.modal-footer {
  padding: 16px 24px;
  border-top: 1px solid #D3968C;
  background: #F7F4D5;
  display: flex;
  justify-content: center;
  flex-shrink: 0;
}

.btn-print {
  background: #839958; /* Moss Green */
  color: #0A3323; /* Dark Green */
  border: 1px solid #839958; /* Moss Green */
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

/* === Empty State Card === */
.empty-state-card {
  background: white;
  border-radius: 14px;
  padding: 36px;
  text-align: center;
  box-shadow: 0 6px 24px rgba(10, 51, 35, 0.08);
  border: 1px solid #D3968C; /* Rosy Brown */
}

/* === Invoice Actions Bottom === */
.invoice-actions-bottom {
  display: flex;
  justify-content: center;
  margin-top: 32px;
}

.invoice-actions-bottom .btn-primary {
  width: 100%;
  max-width: 300px;
}

/* === Responsive === */
@media (max-width: 480px) {
  .struk-item .item-row .item-left {
    max-width: 55%;
  }
  .struk-item .item-row .item-right {
    min-width: 45%;
    font-size: 13px;
  }
  .struk-content {
    padding: 20px 0;
    font-size: 13px;
  }
  .struk-header h4 {
    font-size: 20px;
  }
  .struk-preorder-info .preorder-item .item-date {
    font-size: 11px;
  }
  .modal-content {
    border-radius: 12px;
  }
  .modal-header {
    padding: 16px 20px;
  }
  .struk-scrollable {
    padding: 0 16px;
    max-height: calc(90vh - 120px);
  }
}
</style>

<style>
/* Print Styles - PERBAIKAN */
@media print {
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
    width: 320px !important; /* Diperlebar dari 300px ke 320px */
    margin: 0 auto;
    padding: 24px !important; /* Diperbesar padding */
    font-family: 'Courier New', monospace !important;
    font-size: 13px !important; /* Sedikit diperkecil */
    line-height: 1.5 !important;
    background: white !important;
    box-shadow: none !important;
    border: none !important;
    border-radius: 0 !important;
  }
  .struk-header h4 {
    font-size: 18px !important;
    margin-bottom: 8px !important;
  }
  .struk-header p {
    font-size: 12px !important;
    margin: 4px 0 !important;
  }
  .struk-items {
    margin: 12px 0 !important;
  }
  /* PERBAIKAN UNTUK PRE-ORDER INFO */
  .struk-preorder-info {
    margin: 16px 0 !important;
    padding: 14px !important;
    background: #fffbeb !important;
    border: 1px dashed #f59e0b !important;
    border-radius: 6px !important;
    page-break-inside: avoid !important; /* Mencegah pemotongan di tengah box */
  }
  .struk-preorder-info .info-divider {
    font-size: 14px !important;
    color: #D3968C !important;
    margin: 6px 0 !important;
    letter-spacing: 1px !important;
    text-align: center !important;
  }
  .struk-preorder-info .info-title {
    font-weight: bold !important;
    color: #839958 !important;
    margin: 0 0 8px 0 !important;
    font-size: 13px !important;
    text-align: center !important;
  }
  .struk-preorder-info .preorder-item {
    margin-bottom: 10px !important;
    padding-bottom: 10px !important;
    border-bottom: 1px dashed #D3968C !important;
  }
  .struk-preorder-info .preorder-item:last-child {
    margin-bottom: 0 !important;
    padding-bottom: 0 !important;
    border-bottom: none !important;
  }
  .struk-preorder-info .preorder-item .item-name {
    font-weight: bold !important;
    color: #0A3323 !important;
    margin: 0 0 4px 0 !important;
    font-size: 12px !important;
    text-align: left !important;
  }
  .struk-preorder-info .preorder-item .item-date {
    margin: 3px 0 !important;
    font-size: 11px !important;
    color: #0A3323 !important;
    text-align: left !important;
  }
  .struk-preorder-info .preorder-item .item-date .label {
    font-weight: bold !important;
    color: #839958 !important;
    display: inline-block !important;
    width: 70px !important; /* Menetapkan lebar untuk label */
  }
  .struk-preorder-info .preorder-item .item-date .value {
    margin-left: 4px !important;
  }
  .struk-preorder-info .preorder-item .item-date .value.pickup {
    color: #105666 !important;
    font-weight: bold !important;
  }
  .struk-preorder-info .warning-text {
    font-weight: bold !important;
    color: #B33C3C !important;
    margin: 10px 0 0 0 !important;
    font-size: 12px !important;
    padding-top: 8px !important;
    border-top: 1px dashed #D3968C !important;
    text-align: center !important;
  }

  
  /* ✅ Badge Ambil Langsung di Print */
  .struk-item .item-row .struk-ready-badge {
    font-size: 10px !important;
    color: #22c55e !important; /* Hijau */
    font-weight: bold !important;
    margin-left: 5px !important;
    display: inline-block !important;
  }
  
  /* PERBAIKAN UNTUK TABEL PRODUK */
  .struk-item .item-row {
    display: flex !important;
    justify-content: space-between !important;
    margin-bottom: 8px !important;
    font-size: 12px !important;
    page-break-inside: avoid !important;
  }
  .struk-item .item-row .item-left {
    max-width: 65% !important;
    text-align: left !important;
  }
  .struk-item .item-row .item-right {
    text-align: right !important;
    min-width: 35% !important;
  }
  .struk-item .item-row .struk-preorder-badge {
    font-size: 10px !important;
    color: #f59e0b !important;
    font-weight: bold !important;
    margin-left: 5px !important;
    display: inline-block !important;
  }
  /* PERBAIKAN UNTUK SUMMARY */
  .struk-summary {
    margin-top: 14px !important;
    padding-top: 12px !important;
  }
  .struk-summary .summary-row {
    display: flex !important;
    justify-content: space-between !important;
    margin-bottom: 6px !important;
    font-size: 12px !important;
  }
  /* PERBAIKAN UNTUK FOOTER */
  .struk-footer {
    margin-top: 16px !important;
    padding-top: 12px !important;
  }
  .struk-footer p {
    font-size: 12px !important;
    margin: 3px 0 !important;
  }
  .struk-footer .preorder-footer {
    font-size: 11px !important;
    color: #839958 !important;
    font-weight: bold !important;
    margin-top: 6px !important;
  }
}
</style>
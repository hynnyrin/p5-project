<template>
  <div class="min-h-screen bg-gray-50 p-6">
    <!-- Header -->
    <div class="mb-6 text-center">
      <h1 class="text-2xl font-bold text-gray-900">Laporan Penjualan</h1>
      <p class="text-sm text-gray-500">Detail transaksi berdasarkan tanggal dan kasir</p>
    </div>

    <!-- Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 max-w-7xl mx-auto">
      
      <!-- Controls -->
      <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-5 gap-4">
        
        <!-- Dropdowns -->
        <div class="flex flex-wrap items-center gap-3">
          <select v-model="selectedMonth" class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            <option v-for="(m, idx) in months" :key="idx" :value="idx + 1">{{ m }}</option>
          </select>

          <select v-model="selectedYear" class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            <option v-for="y in years" :key="y" :value="y">{{ y }}</option>
          </select>

          <!-- Dropdown Kasir -->
          <select v-model="selectedKasir" class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none min-w-[140px]">
            <option value="">Semua Kasir</option>
            <option v-for="kasir in kasirList" :key="kasir.id" :value="kasir.id">
              {{ kasir.nama }}
            </option>
          </select>

          <button @click="loadTable" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
            Terapkan
          </button>

          <button @click="resetFilter" class="px-3 py-2 bg-yellow-100 text-yellow-700 rounded-md hover:bg-yellow-200 transition">
            Reset
          </button>
        </div>

        <!-- Buttons -->
        <div class="flex items-center gap-3">
          <button @click="exportExcel" class="px-3 py-2 border border-gray-300 rounded-md text-sm hover:bg-gray-50 transition">
            Export Excel
          </button>

          <button @click="goBack" class="px-3 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 transition">
            ← Back
          </button>
        </div>
      </div>

      <!-- TABLE -->
      <div class="overflow-x-auto border rounded-lg">
        
        <!-- Loading -->
        <div v-if="loading" class="text-center py-6 text-gray-500">
          Memuat data...
        </div>

        <!-- Empty state -->
        <div v-else-if="tableData.length === 0" class="text-center py-6 text-gray-500">
          <p>Tidak ada transaksi di periode ini.</p>
          <p v-if="selectedKasir">Kasir: {{ getKasirName(selectedKasir) }}</p>
        </div>

        <!-- Real Table -->
        <table v-else class="min-w-full border-collapse">
          <thead class="bg-gray-100">
            <tr>
              <th class="border px-4 py-2 text-left text-xs font-medium uppercase tracking-wider">Tanggal</th>
              <th class="border px-4 py-2 text-left text-xs font-medium uppercase tracking-wider">Kasir</th>
              <th class="border px-4 py-2 text-left text-xs font-medium uppercase tracking-wider">Nama Produk</th>
              <th class="border px-4 py-2 text-left text-xs font-medium uppercase tracking-wider">Total Harga</th>
              <th class="border px-4 py-2 text-left text-xs font-medium uppercase tracking-wider">Detail</th>
              <th class="border px-4 py-2 text-left text-xs font-medium uppercase tracking-wider">Keuntungan</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(item, index) in tableData" :key="index" class="hover:bg-gray-50">
              <td class="border px-4 py-2 text-sm">{{ formatDate(item.tanggal_pembelian) }}</td>
              <td class="border px-4 py-2 text-sm">{{ item.kasir_nama || '-' }}</td>
              <td class="border px-4 py-2 text-sm">{{ item.nama_produk }}</td>
              <td class="border px-4 py-2 text-sm">Rp {{ formatNumber(item.total_harga) }}</td>
              <td class="border px-4 py-2 text-sm">{{ item.detail }}</td>
              <td class="border px-4 py-2 text-sm">Rp {{ formatNumber(item.total_keuntungan) }}</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Summary -->
      <div class="mt-5 text-right">
        <p class="text-sm text-gray-600">Total Pendapatan:</p>
        <p class="text-2xl font-bold text-gray-800">Rp {{ formattedTotal }}</p>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

// =========================
// BULAN & TAHUN
// ==========================
const months = [
  'Januari','Februari','Maret','April','Mei','Juni',
  'Juli','Agustus','September','Oktober','November','Desember'
]

const now = new Date()
const selectedMonth = ref(now.getMonth() + 1)
const selectedYear = ref(now.getFullYear())
const selectedKasir = ref('') // string kosong = semua kasir

const years = []
for (let y = now.getFullYear(); y >= now.getFullYear() - 5; y--) years.push(y)

// =========================
// DAFTAR KASIR
// =========================
const kasirList = ref([])

async function loadKasirList() {
  try {
    const res = await fetch("http://localhost:8000/api/admin")
    const data = await res.json()

    const admins = Array.isArray(data) ? data : (data?.data || [])
    kasirList.value = admins
      .filter(user => user.level === "kasir")
      .map(user => ({
        id: user.id,
        nama: user.username
      }))
  } catch (err) {
    console.error("Gagal memuat daftar kasir:", err)
  }
}

// =========================
// DATA TABEL
// =========================
const tableData = ref([])
const loading = ref(false)
const totalSum = ref(0)

const formattedTotal = computed(() => {
  return Number(totalSum.value || 0).toLocaleString('id-ID')
})

// =========================
// CEK ROLE
// =========================
onMounted(async () => {
  const role = localStorage.getItem('user_role')
  if (role !== 'super_admin') {
    alert('Akses ditolak.')
    router.push('/')
    return
  }
  await loadKasirList()
  loadTable()
})

// =========================
// LOAD DATA TABEL
// =========================
async function loadTable() {
  loading.value = true

  try {
    let url = `http://localhost:8000/api/laporan/tabel?bulan=${selectedMonth.value}&tahun=${selectedYear.value}`
    
    // ✅ Kirim id_kasir hanya jika valid
    if (selectedKasir.value) {
      const id = parseInt(selectedKasir.value)
      if (!isNaN(id) && id > 0) {
        url += `&id_kasir=${id}`
      }
    }

    const res = await fetch(url)
    const data = await res.json()
    tableData.value = data

    totalSum.value = data.reduce((sum, item) => {
      const cleaned = String(item.total_harga).replace(/[^0-9]/g, '')
      return sum + Number(cleaned)
    }, 0)

  } catch (err) {
    console.error('Error:', err)
    alert('Gagal memuat data tabel.')
  }

  loading.value = false
}

// =========================
// FORMAT ANGKA & TANGGAL
// =========================
function formatNumber(num) {
  return Number(String(num).replace(/[^0-9]/g, '')).toLocaleString('id-ID')
}

function formatDate(dateString) {
  return new Date(dateString).toLocaleDateString('id-ID')
}

// =========================
// EXPORT EXCEL
// =========================
function exportExcel() {
  let url = `http://localhost:8000/api/laporan/export-tabel?bulan=${selectedMonth.value}&tahun=${selectedYear.value}`
  if (selectedKasir.value) {
    const id = parseInt(selectedKasir.value)
    if (!isNaN(id) && id > 0) {
      url += `&id_kasir=${id}`
    }
  }
  window.open(url, '_blank')
}

// =========================
// BACK KE GRAFIK
// =========================
function goBack() {
  const query = {
    bulan: selectedMonth.value,
    tahun: selectedYear.value
  }
  if (selectedKasir.value) {
    const id = parseInt(selectedKasir.value)
    if (!isNaN(id) && id > 0) {
      query.id_kasir = id
    }
  }
  router.push({ path: '/super/laporan', query })
}

// =========================
// RESET FILTER
// =========================
function resetFilter() {
  selectedMonth.value = now.getMonth() + 1
  selectedYear.value = now.getFullYear()
  selectedKasir.value = ''
  loadTable()
}

// =========================
// HELPER: GET NAMA KASIR
// =========================
function getKasirName(id) {
  const kasir = kasirList.value.find(k => k.id == id)
  return kasir ? kasir.nama : ''
}
</script>

<style scoped>
table th {
  font-weight: 600;
  background-color: #f3f4f6;
}
</style>
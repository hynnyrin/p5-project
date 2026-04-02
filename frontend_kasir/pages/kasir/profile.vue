<template>
  <div class="min-h-screen bg-gray-50 p-6 flex justify-center">
    <div class="w-full max-w-3xl">
      
      <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-gray-900">Profil Saya</h1>
        <p class="text-sm text-gray-500">Kelola informasi akun Anda</p>
      </div>

      <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        
        <!-- Profil -->
        <div class="flex items-center space-x-6 mb-8">
          <div class="relative">
            <img
              v-if="previewImage"
              :src="previewImage"
              alt="Foto Profil"
              class="w-20 h-20 rounded-full object-cover border-2 border-gray-200"
            />

            <div
              v-else
              class="w-20 h-20 rounded-full bg-blue-100 flex items-center justify-center text-blue-800 font-bold text-lg border-2 border-gray-200"
            >
              {{ profile.username?.charAt(0).toUpperCase() || 'A' }}
            </div>
          </div>

          <div>
            <h2 class="text-xl font-bold text-gray-900">{{ profile.username }}</h2>
            <p class="text-sm text-gray-600">{{ profile.email }}</p>
            <span class="inline-block mt-1 px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
              {{ profile.level }}
            </span>
          </div>
        </div>

        <!-- FORM -->
        <form @submit.prevent="saveProfile" class="space-y-5">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Foto Profil</label>
            <input
              type="file"
              accept="image/*"
              @change="handleImageUpload"
              class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 
                     file:rounded-lg file:border-0 file:text-sm file:font-medium 
                     file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
            />
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
              <input
                v-model="form.email"
                type="email"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 
                       focus:ring-blue-500 focus:border-blue-500 outline-none"
                required
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
              <input
                v-model="form.username"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 
                       focus:ring-blue-500 focus:border-blue-500 outline-none"
                required
              />
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
            <input
              v-model="form.password"
              type="password"
              placeholder="Kosongkan jika tidak ingin mengubah"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 
                     focus:ring-blue-500 focus:border-blue-500 outline-none"
            />
            <p class="mt-1 text-xs text-gray-500">Password minimal 8 karakter.</p>
          </div>

          <div class="flex space-x-3 pt-4">
            <button
              type="submit"
              class="px-5 py-2.5 bg-blue-600 text-white font-medium rounded-lg 
                     hover:bg-blue-700 transition shadow-sm"
            >
              Simpan Perubahan
            </button>

            <router-link
              to="/kasir"
              class="px-5 py-2.5 bg-gray-100 text-gray-700 font-medium rounded-lg 
                     hover:bg-gray-200 transition"
            >
              Kembali ke Beranda
            </router-link>
          </div>
        </form>

      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

const profile = ref({})
const form = ref({
  email: '',
  username: '',
  password: '',
})
let imageFile = null

// Preview gambar: jika data URL, tampilkan langsung; jika path, tambahkan base URL
const previewImage = computed(() => {
  if (!profile.value.gambar) return null

  if (profile.value.gambar.startsWith('data:image/')) {
    return profile.value.gambar // dari upload preview
  }

  // Asumsi backend kembalikan path relatif seperti: avatars/abc.jpg
  return `http://localhost:8000/storage/${profile.value.gambar}`
})

const fetchProfile = async () => {
  try {
    const userId = localStorage.getItem('user_id')
    if (!userId) throw new Error('User ID tidak ditemukan')

    const response = await fetch(`http://localhost:8000/api/admin/${userId}`)
    if (!response.ok) throw new Error('Gagal mengambil data profil')

    const data = await response.json()
    
    profile.value = data
    form.value.email = data.email
    form.value.username = data.username
    form.value.password = ''
  } catch (err) {
    console.error('Gagal memuat profil:', err)
    alert('Sesi Anda telah berakhir. Silakan login ulang.')
    localStorage.clear()
    router.push('/')
  }
}

const handleImageUpload = (e) => {
  const file = e.target.files[0]
  if (!file) return

  imageFile = file

  const reader = new FileReader()
  reader.onload = (event) => {
    // Simpan data URL ke profile untuk preview saja
    profile.value.gambar = event.target.result
  }
  reader.readAsDataURL(file)
}

const saveProfile = async () => {
  try {
    const userId = localStorage.getItem('user_id')
    if (!userId) throw new Error('User tidak terautentikasi')

    const formData = new FormData()
    formData.append('email', form.value.email)
    formData.append('username', form.value.username)
    if (form.value.password) {
      formData.append('password', form.value.password)
    }
    if (imageFile) {
      formData.append('gambar', imageFile)
    }

    const response = await fetch(`http://localhost:8000/api/admin/${userId}`, {
      method: 'POST',
      body: formData,
      // Tidak perlu header khusus jika tidak dipakai backend
    })

    if (!response.ok) {
      const errData = await response.json().catch(() => ({}))
      throw new Error(errData.message || 'Gagal menyimpan profil')
    }

    alert('Profil berhasil diperbarui!')

    // ⭐ PERBAIKAN UTAMA: update localStorage DARI DATA BARU DARI SERVER
    await fetchProfile() // ini akan isi profile.value.gambar dengan path file (bukan data URL)

    // Simpan ke localStorage hanya jika ada gambar dari server (bukan data URL)
    if (profile.value.gambar && !profile.value.gambar.startsWith('data:image/')) {
      localStorage.setItem('user_avatar', profile.value.gambar)
    } else if (!profile.value.gambar) {
      localStorage.removeItem('user_avatar')
    }

    // Opsional: update username juga
    if (profile.value.username) {
      localStorage.setItem('user_name', profile.value.username)
    }
  } catch (err) {
    console.error('Error menyimpan profil:', err)
    alert(err.message || 'Terjadi kesalahan. Silakan coba lagi.')
  }
}

onMounted(() => {
  const userId = localStorage.getItem('user_id')
  const role = localStorage.getItem('user_role')

  if (!userId || role !== 'kasir') {
    alert('Silakan login terlebih dahulu.')
    localStorage.clear()
    router.push('/')
    return
  }

  fetchProfile()
})
</script>

<style scoped>
/* === Background & Container === */
.min-h-screen {
  background: #F7F4D5; /* Beige */
  padding: 40px 24px;
  min-height: 100vh;
}

.w-full.max-w-3xl {
  max-width: 768px;
  width: 100%;
  margin: 0 auto;
}

/* === Header === */
.mb-6.text-center {
  margin-bottom: 32px;
}

.mb-6.text-center h1 {
  font-size: 28px;
  font-weight: 700;
  color: #105666; /* Midnight Green */
  letter-spacing: -0.5px;
  margin: 0 0 8px 0;
}

.mb-6.text-center p {
  font-size: 14px;
  color: #0A3323; /* Dark Green */
  opacity: 0.7;
}

/* === Card === */
.bg-white.rounded-xl {
  background: white;
  border-radius: 14px;
  box-shadow: 0 6px 24px rgba(10, 51, 35, 0.08);
  border: 1px solid #D3968C; /* Rosy Brown */
  padding: 32px;
}

/* === Avatar & Info === */
.flex.items-center.space-x-6.mb-8 {
  display: flex;
  align-items: center;
  gap: 24px;
  margin-bottom: 32px;
}

.relative {
  position: relative;
}

.w-20.h-20.rounded-full {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid #D3968C; /* Rosy Brown */
}

.w-20.h-20.rounded-full.bg-blue-100 {
  background: #F7F4D5; /* Beige */
  display: flex;
  align-items: center;
  justify-content: center;
  color: #0A3323; /* Dark Green */
  font-weight: 700;
  font-size: 24px;
}

.flex.items-center.space-x-6.mb-8 > div:nth-child(2) {
  flex: 1;
}

.flex.items-center.space-x-6.mb-8 h2 {
  font-size: 20px;
  font-weight: 700;
  color: #0A3323; /* Dark Green */
  margin: 0 0 6px 0;
}

.flex.items-center.space-x-6.mb-8 p {
  font-size: 14px;
  color: #5a6c8d;
  margin: 0;
}

.inline-block.mt-1 {
  display: inline-block;
  margin-top: 6px;
  padding: 4px 10px;
  font-size: 12px;
  font-weight: 600;
  border-radius: 20px;
  background: #839958; /* Moss Green */
  color: #0A3323; /* Dark Green */
}

/* === Form === */
.space-y-5 {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.space-y-5 > div {
  width: 100%;
}

.block.text-sm.font-medium.text-gray-700.mb-2,
.block.text-sm.font-medium.text-gray-700.mb-1 {
  display: block;
  font-size: 14px;
  font-weight: 600;
  color: #0A3323; /* Dark Green */
  margin-bottom: 8px;
  letter-spacing: -0.2px;
}

/* === File Input === */
input[type="file"] {
  display: block;
  width: 100%;
  font-size: 13px;
  color: #0A3323; /* Dark Green */
  background: #F7F4D5; /* Beige */
  padding: 10px 14px;
  border: 1px solid #D3968C; /* Rosy Brown */
  border-radius: 8px;
  transition: all 0.25s ease;
}

input[type="file"]:hover {
  background: #F0E9D2;
  border-color: #839958; /* Moss Green */
}

/* === Grid Layout === */
.grid.grid-cols-1.md\:grid-cols-2.gap-4 {
  display: grid;
  grid-template-columns: 1fr;
  gap: 20px;
}

@media (min-width: 768px) {
  .grid.grid-cols-1.md\:grid-cols-2.gap-4 {
    grid-template-columns: repeat(2, 1fr);
  }
}

/* === Input Fields === */
input[type="email"],
input[type="text"],
input[type="password"] {
  width: 100%;
  padding: 14px;
  border: 1px solid #D3968C; /* Rosy Brown */
  border-radius: 8px;
  font-size: 14px;
  transition: all 0.25s ease;
  background: #F7F4D5; /* Beige */
  color: #0A3323; /* Dark Green */
}

input[type="email"]:focus,
input[type="text"]:focus,
input[type="password"]:focus {
  outline: none;
  border-color: #839958; /* Moss Green */
  background: white;
  box-shadow: 0 0 0 3px rgba(131, 153, 88, 0.15);
}

/* === Helper Text === */
.mt-1.text-xs.text-gray-500 {
  margin-top: 6px;
  font-size: 12px;
  color: #0A3323; /* Dark Green */
  opacity: 0.7;
}

/* === Buttons === */
.flex.space-x-3.pt-4 {
  display: flex;
  gap: 16px;
  padding-top: 24px;
  justify-content: flex-start;
}

button[type="submit"],
.router-link {
  padding: 12px 24px;
  font-size: 14px;
  font-weight: 600;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.25s ease;
  text-align: center;
  display: inline-block;
  text-decoration: none;
}

button[type="submit"] {
  background: #839958; /* Moss Green */
  color: #0A3323; /* Dark Green */
  border: 1px solid #839958; /* Moss Green */
  flex: 1;
}

button[type="submit"]:hover {
  background: #758D4F; /* Slightly darker Moss Green */
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
}

.router-link {
  background: #F7F4D5; /* Beige */
  color: #0A3323; /* Dark Green */
  border: 1px solid #D3968C; /* Rosy Brown */
  flex: 1;
}

.router-link:hover {
  background: #F0E9D2;
  border-color: #839958; /* Moss Green */
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.15);
}
</style>
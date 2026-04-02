<template>
  <div class="min-h-screen bg-beige flex items-center justify-center p-4">
    <div class="w-full max-w-6xl bg-white rounded-xl shadow-lg overflow-hidden flex flex-col md:flex-row">
      
      <!-- BAGIAN KIRI: FORM -->
      <div class="w-full md:w-1/2 p-8 md:p-10 space-y-6">
        <div>
          <h2 class="text-2xl font-bold text-midnight-green">Daftar Akun Kasir</h2>
          <p class="text-sm text-dark-green mt-1 opacity-70">Isi data untuk mendaftar sebagai kasir</p>
        </div>

        <form @submit.prevent="register" class="space-y-5">
          <!-- Foto Profil -->
          <div class="flex flex-col items-center">
            <div class="w-24 h-24 rounded-full bg-beige flex items-center justify-center overflow-hidden border-2 border-dashed border-rosy-brown">
              <img
                v-if="form.profileImage"
                :src="form.profileImage"
                alt="Foto Profil"
                class="w-full h-full object-cover"
              />
              <span v-else class="text-dark-green text-2xl">👤</span>
            </div>
            <label
              for="profile-upload"
              class="mt-3 text-sm text-moss-green font-medium cursor-pointer hover:text-midnight-green"
            >
              Unggah Foto Profil
            </label>
            <input
              id="profile-upload"
              type="file"
              accept="image/*"
              class="hidden"
              @change="handleImageUpload"
            />
          </div>

          <!-- Email -->
          <div>
            <label class="block text-sm font-medium text-dark-green mb-1">Email</label>
            <input
              v-model="form.email"
              type="email"
              required
              class="w-full px-4 py-2.5 border border-rosy-brown rounded-lg focus:ring-2 focus:ring-moss-green focus:border-moss-green outline-none transition bg-beige"
            />
          </div>

          <!-- Username -->
          <div>
            <label class="block text-sm font-medium text-dark-green mb-1">Username</label>
            <input
              v-model="form.username"
              type="text"
              required
              class="w-full px-4 py-2.5 border border-rosy-brown rounded-lg focus:ring-2 focus:ring-moss-green focus:border-moss-green outline-none transition bg-beige"
            />
          </div>

          <!-- Password -->
          <div>
            <label class="block text-sm font-medium text-dark-green mb-1">Password</label>
            <input
              v-model="form.password"
              type="password"
              minlength="5"
              required
              class="w-full px-4 py-2.5 border border-rosy-brown rounded-lg focus:ring-2 focus:ring-moss-green focus:border-moss-green outline-none transition bg-beige"
            />
            <p class="text-xs text-dark-green mt-1 opacity-70">Minimal 5 karakter</p>
          </div>


          <!-- Status (Read-only) -->
          <div>
            <label class="block text-sm font-medium text-dark-green mb-1">Peran</label>
            <div class="w-full px-4 py-2.5 bg-beige-light border border-rosy-brown rounded-lg text-dark-green">
              Kasir
            </div>
            <p class="text-xs text-dark-green mt-1 opacity-70">Akun perlu diverifikasi oleh super admin</p>
          </div>

          <!-- Tombol Daftar -->
          <button
            type="submit"
            class="w-full bg-moss-green hover:bg-moss-green-dark text-dark-green font-medium py-2.5 px-4 rounded-lg transition border border-moss-green shadow-sm"
          >
            Daftar
          </button>
        </form>

        <div class="pt-4 text-center">
          <button
            @click="goToLogin"
            class="text-sm text-moss-green font-medium hover:text-midnight-green"
          >
            Sudah punya akun? Login di sini
          </button>
        </div>
      </div>

      <!-- BAGIAN KANAN: ILLUSTRASI -->
      <div class="hidden md:flex w-1/2 bg-beige-light p-10 items-center justify-center">
        <div class="text-center max-w-md">
          <img
            src="/register.jpg"
            alt="Ilustrasi Pendaftaran"
            class="mx-auto mb-6 rounded-xl shadow-md w-full max-w-xs border border-rosy-brown"
          />
          <h3 class="text-lg font-semibold text-midnight-green mb-2">Bergabung sebagai Kasir</h3>
          <p class="text-dark-green text-sm opacity-70">
            Setelah mendaftar, akun Anda akan diverifikasi oleh admin sebelum bisa digunakan.
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- MODAL SUKSES -->
  <div
    v-if="showPopup"
    class="fixed inset-0 bg-dark-green bg-opacity-40 flex items-center justify-center p-4 z-50"
  >
    <div class="bg-white rounded-xl shadow-lg p-8 max-w-md text-center border border-rosy-brown">
      <div class="w-16 h-16 bg-beige rounded-full flex items-center justify-center mx-auto mb-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-moss-green" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
      </div>
      <h3 class="text-xl font-bold text-midnight-green mb-2">Pendaftaran Berhasil!</h3>
      <p class="text-dark-green mb-6 opacity-80">
        Akun Anda sedang menunggu verifikasi oleh super admin.
      </p>
      <button
        @click="closePopup"
        class="bg-moss-green hover:bg-moss-green-dark text-dark-green px-6 py-2.5 rounded-lg font-medium transition border border-moss-green"
      >
        Mengerti
      </button>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from "vue"
import { useRouter } from "vue-router"

const router = useRouter()

const form = reactive({
  email: "",
  username: "",
  password: "",
  phone: "", // ← FIELD BARU
  status: "kasir",
  profileImage: null,
  imageFile: null
})

const showPopup = ref(false)

// ✅ Format otomatis: hapus karakter non-digit dan pastikan format +62
const formatPhone = (e) => {
  let value = e.target.value.replace(/\D/g, '') // Hapus non-digit
  
  // Jika ada input, pastikan tidak diawali 0
  if (value && value.startsWith('0')) {
    value = value.substring(1)
  }
  
  // Batasi maksimal 11 digit (setelah +62)
  if (value.length > 11) {
    value = value.substring(0, 11)
  }
  
  form.phone = value
}

const handleImageUpload = (event) => {
  const file = event.target.files[0]
  if (file) {
    form.profileImage = URL.createObjectURL(file)
    form.imageFile = file
  }
}

const closePopup = () => {
  showPopup.value = false
  router.push("/")
}

const goToLogin = () => {
  router.push("/")
}
</script>

<style scoped>
/* === Custom Colors === */
.bg-beige {
  background: #F7F4D5; /* Beige */
}

.bg-beige-light {
  background: #F0E9D2; /* Lighter Beige */
}

.text-dark-green {
  color: #0A3323; /* Dark Green */
}

.text-midnight-green {
  color: #105666; /* Midnight Green */
}

.text-moss-green {
  color: #839958; /* Moss Green */
}

.border-rosy-brown {
  border-color: #D3968C; /* Rosy Brown */
}

.bg-moss-green {
  background: #839958; /* Moss Green */
}

.bg-moss-green-dark {
  background: #758D4F; /* Darker Moss Green */
}

.bg-dark-green {
  background: #0A3323; /* Dark Green */
}

/* === Container === */
.min-h-screen {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 16px;
  font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
}

/* === Card === */
.w-full.max-w-6xl {
  width: 100%;
  max-width: 960px;
}

.bg-white.rounded-xl {
  background: white;
  border-radius: 16px;
  box-shadow: 0 8px 32px rgba(10, 51, 35, 0.12);
  overflow: hidden;
  border: 1px solid #D3968C; /* Rosy Brown */
}

/* === Form Section === */
.w-full.md\:w-1\/2 {
  width: 100%;
}

@media (min-width: 768px) {
  .md\:w-1\/2 {
    width: 50%;
  }
}

.p-8.md\:p-10 {
  padding: 32px;
}

@media (min-width: 768px) {
  .md\:p-10 {
    padding: 40px;
  }
}

/* === Heading === */
.text-2xl.font-bold {
  font-size: 28px;
  font-weight: 700;
  letter-spacing: -0.5px;
}

/* === Description === */
.text-sm.text-dark-green {
  font-size: 14px;
  opacity: 0.7;
}

.mt-1 {
  margin-top: 4px;
}

/* === Profile Image === */
.w-24.h-24 {
  width: 96px;
  height: 96px;
  border-radius: 50%;
  background: #F7F4D5; /* Beige */
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  border: 2px dashed #D3968C; /* Rosy Brown */
}

.w-24.h-24 img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* === Label === */
.block.text-sm.font-medium {
  display: block;
  font-size: 14px;
  font-weight: 600;
  letter-spacing: -0.2px;
}

.mb-1 {
  margin-bottom: 4px;
}

/* === Input Fields === */
.w-full.px-4.py-2\.5 {
  width: 100%;
  padding: 12px 16px;
  border: 1px solid #D3968C; /* Rosy Brown */
  border-radius: 10px;
  font-size: 14px;
  transition: all 0.25s ease;
  background: #F7F4D5; /* Beige */
  color: #0A3323; /* Dark Green */
}

/* ✅ Input dengan prefix +62 */
.relative {
  position: relative;
}

.relative span {
  pointer-events: none;
}

.w-full.pl-12.pr-4.py-2\.5 {
  padding-left: 48px;
  padding-right: 16px;
}

.w-full.px-4.py-2\.5:focus {
  outline: none;
  border-color: #839958; /* Moss Green */
  background: white;
  box-shadow: 0 0 0 3px rgba(131, 153, 88, 0.15);
}

/* === Helper Text === */
.text-xs.text-dark-green {
  font-size: 12px;
  opacity: 0.7;
}

.mt-1 {
  margin-top: 4px;
}

/* === Status Badge === */
.bg-beige-light {
  background: #F0E9D2; /* Lighter Beige */
  border: 1px solid #D3968C; /* Rosy Brown */
  color: #0A3323; /* Dark Green */
  padding: 12px 16px;
  border-radius: 10px;
}

/* === Button === */
.w-full.bg-moss-green {
  width: 100%;
  background: #839958; /* Moss Green */
  color: #0A3323; /* Dark Green */
  font-weight: 600;
  padding: 12px 16px;
  border-radius: 10px;
  border: 1px solid #839958; /* Moss Green */
  cursor: pointer;
  transition: all 0.25s ease;
  box-shadow: 0 2px 6px rgba(131, 153, 88, 0.15);
}

.w-full.bg-moss-green:hover {
  background: #758D4F; /* Darker Moss Green */
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
}

/* === Link === */
.text-sm.text-moss-green {
  font-size: 14px;
  color: #839958; /* Moss Green */
  font-weight: 500;
  background: none;
  border: none;
  cursor: pointer;
  transition: color 0.2s ease;
}

.text-sm.text-moss-green:hover {
  color: #105666; /* Midnight Green */
}

/* === Illustration Section === */
.hidden.md\:flex {
  display: none;
}

@media (min-width: 768px) {
  .hidden.md\:flex {
    display: flex;
  }
}

.bg-beige-light {
  background: #F0E9D2; /* Lighter Beige */
}

.max-w-md {
  max-width: 480px;
  margin: 0 auto;
}

img.mx-auto {
  display: block;
  margin: 0 auto 24px;
  border-radius: 12px;
  border: 1px solid #D3968C; /* Rosy Brown */
  box-shadow: 0 4px 16px rgba(10, 51, 35, 0.08);
}

.text-lg.font-semibold {
  font-size: 18px;
  font-weight: 600;
  margin-bottom: 8px;
}

/* === Modal Popup === */
.fixed.inset-0 {
  position: fixed;
  inset: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 16px;
  z-index: 50;
  backdrop-filter: blur(4px);
}

.bg-white.rounded-xl.shadow-lg {
  background: white;
  border-radius: 16px;
  box-shadow: 0 12px 48px rgba(10, 51, 35, 0.18);
  padding: 32px;
  max-width: 480px;
  text-align: center;
  border: 1px solid #D3968C; /* Rosy Brown */
}

.w-16.h-16 {
  width: 64px;
  height: 64px;
  border-radius: 50%;
  background: #F7F4D5; /* Beige */
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 16px;
}

.text-xl.font-bold {
  font-size: 20px;
  font-weight: 700;
  margin-bottom: 8px;
}

.mb-6 {
  margin-bottom: 24px;
}

.bg-moss-green.px-6.py-2\.5 {
  background: #839958; /* Moss Green */
  color: #0A3323; /* Dark Green */
  padding: 12px 24px;
  border-radius: 10px;
  font-weight: 600;
  border: 1px solid #839958; /* Moss Green */
  cursor: pointer;
  transition: all 0.25s ease;
  box-shadow: 0 2px 6px rgba(131, 153, 88, 0.15);
}

.bg-moss-green.px-6.py-2\.5:hover {
  background: #758D4F; /* Darker Moss Green */
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
}

/* === Space Utilities === */
.space-y-6 > * + * {
  margin-top: 24px;
}

.space-y-5 > * + * {
  margin-top: 20px;
}

.pt-4 {
  padding-top: 16px;
}

.mb-2 {
  margin-bottom: 8px;
}

.mb-4 {
  margin-bottom: 16px;
}
</style>
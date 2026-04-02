<template>
  <div class="min-h-screen bg-beige flex items-center justify-center p-4">
    <div class="w-full max-w-3xl bg-white rounded-xl shadow-lg overflow-hidden flex flex-col md:flex-row">

      <!-- BAGIAN KIRI: FORM -->
      <div class="w-full md:w-1/2 p-6 md:p-8 space-y-4">
        <h2 class="text-xl font-bold text-midnight-green">Lupa Password</h2>
        <p class="text-xs text-dark-green opacity-70">Pilih metode pengiriman OTP</p>

        <form @submit.prevent="submitForm" class="space-y-3">
          <div>
            <input
              v-model="email"
              type="email"
              placeholder="Email"
              class="w-full px-4 py-2 border border-rosy-brown rounded-lg focus:ring-2 focus:ring-moss-green focus:border-moss-green outline-none text-sm bg-beige"
              required
            />
          </div>

          <!-- Pilih Metode -->
          <div>
            <label class="block text-sm font-medium text-dark-green mb-2">Kirim OTP via:</label>
            <div class="space-y-2">
              <label class="flex items-center cursor-pointer">
                <input
                  type="radio"
                  v-model="metode"
                  value="email"
                  class="h-4 w-4 accent-moss-green focus:ring-moss-green"
                  required
                />
                <span class="ml-2 text-sm text-dark-green">📧 Email</span>
              </label>
              <label class="flex items-center cursor-pointer">
                <input
                  type="radio"
                  v-model="metode"
                  value="whatsapp"
                  class="h-4 w-4 accent-moss-green focus:ring-moss-green"
                  required
                />
                <span class="ml-2 text-sm text-dark-green">📱 WhatsApp</span>
              </label>
            </div>
          </div>

          <!-- Input Nomor WhatsApp (muncul jika pilih WhatsApp) -->
          <div v-if="metode === 'whatsapp'">
            <input
              v-model="nomorHp"
              type="tel"
              placeholder="Nomor WhatsApp (081234567890)"
              class="w-full px-4 py-2 border border-rosy-brown rounded-lg focus:ring-2 focus:ring-moss-green focus:border-moss-green outline-none text-sm bg-beige"
              required
            />
          </div>

          <button
            type="submit"
            class="w-full bg-moss-green hover:bg-moss-green-dark text-dark-green font-medium py-2 px-4 rounded-lg transition text-sm border border-moss-green"
          >
            Kirim OTP
          </button>

          <div class="text-center pt-2">
            <NuxtLink to="/" class="text-xs text-moss-green hover:text-midnight-green hover:underline">
              ← Kembali ke Login
            </NuxtLink>
          </div>
        </form>
      </div>

      <!-- BAGIAN KANAN: ILLUSTRASI -->
      <div class="hidden md:block w-full md:w-1/2 bg-beige-light p-4 flex items-center justify-center">
        <div class="bg-white rounded-xl shadow-md p-4 w-full max-w-sm border border-rosy-brown">
          <img src="/register.jpg" alt="Ilustrasi" class="w-full h-auto rounded-lg border border-rosy-brown" />
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
const router = useRouter()

const email = ref('')
const metode = ref('email')
const nomorHp = ref('')

// Reset nomor HP saat metode berubah
watch(metode, () => {
  nomorHp.value = ''
})

const submitForm = async () => {
  // Validasi nomor HP jika pilih WhatsApp
  if (metode.value === 'whatsapp') {
    if (!/^\d{10,13}$/.test(nomorHp.value.replace('0', ''))) {
      alert('Nomor WhatsApp tidak valid! Format: 081234567890')
      return
    }
  }

  try {
    const payload = { email: email.value, metode: metode.value }
    if (metode.value === 'whatsapp') {
      payload.nomor_hp = nomorHp.value
    }

    const response = await $fetch("http://localhost:8000/api/forgot-password", {
      method: "POST",
      body: payload
    })

    if (response.success) {
      alert(response.message)
      router.push(`/verify-otp?email=${email.value}`)
    } else {
      alert(response.message)
    }

  } catch (err) {
    alert(err?.data?.message || "Gagal mengirim OTP!")
  }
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

.accent-moss-green {
  accent-color: #839958; /* Moss Green untuk radio/checkbox */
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
.w-full.max-w-3xl {
  width: 100%;
  max-width: 768px;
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

.p-6.md\:p-8 {
  padding: 24px;
}

@media (min-width: 768px) {
  .md\:p-8 {
    padding: 32px;
  }
}

/* === Heading === */
.text-xl.font-bold {
  font-size: 24px;
  font-weight: 700;
  letter-spacing: -0.5px;
}

/* === Description === */
.text-xs.text-dark-green {
  font-size: 12px;
  opacity: 0.7;
}

/* === Label === */
.block.text-sm.font-medium {
  display: block;
  font-size: 14px;
  font-weight: 600;
  letter-spacing: -0.2px;
}

.mb-2 {
  margin-bottom: 8px;
}

/* === Input Fields === */
.w-full.px-4.py-2 {
  width: 100%;
  padding: 14px;
  border: 1px solid #D3968C; /* Rosy Brown */
  border-radius: 10px;
  font-size: 14px;
  transition: all 0.25s ease;
}

.w-full.px-4.py-2:focus {
  outline: none;
  border-color: #839958; /* Moss Green */
  background: white;
  box-shadow: 0 0 0 3px rgba(131, 153, 88, 0.15);
}

/* === Radio Buttons === */
input[type="radio"] {
  cursor: pointer;
}

/* === Radio Label === */
.flex.items-center.cursor-pointer {
  display: flex;
  align-items: center;
  cursor: pointer;
  padding: 8px 0;
  transition: color 0.2s ease;
}

.flex.items-center.cursor-pointer:hover {
  color: #105666; /* Midnight Green */
}

.ml-2.text-sm.text-dark-green {
  margin-left: 10px;
  font-size: 14px;
}

/* === Button === */
.w-full.bg-moss-green {
  width: 100%;
  background: #839958; /* Moss Green */
  color: #0A3323; /* Dark Green */
  font-weight: 600;
  padding: 14px;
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
.text-xs.text-moss-green {
  font-size: 12px;
  text-decoration: none;
  transition: color 0.2s ease;
}

.text-xs.text-moss-green:hover {
  color: #105666; /* Midnight Green */
  text-decoration: underline;
}

/* === Illustration Section === */
.hidden.md\:block {
  display: none;
}

@media (min-width: 768px) {
  .hidden.md\:block {
    display: block;
  }
}

.bg-beige-light {
  background: #F0E9D2; /* Lighter Beige */
}

.bg-white.rounded-xl.shadow-md {
  background: white;
  border-radius: 14px;
  box-shadow: 0 4px 16px rgba(10, 51, 35, 0.08);
  padding: 16px;
  border: 1px solid #D3968C; /* Rosy Brown */
}

img.w-full {
  width: 100%;
  height: auto;
  border-radius: 10px;
  border: 1px solid #D3968C; /* Rosy Brown */
}

/* === Space Utilities === */
.space-y-4 > * + * {
  margin-top: 16px;
}

.space-y-3 > * + * {
  margin-top: 12px;
}

.space-y-2 > * + * {
  margin-top: 8px;
}

.pt-2 {
  padding-top: 8px;
}
</style>
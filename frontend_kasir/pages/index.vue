<template>
  <div class="min-h-screen bg-beige flex items-center justify-center p-4">
    <div class="w-full max-w-3xl bg-white rounded-xl shadow-lg overflow-hidden flex flex-col md:flex-row">

      <!-- BAGIAN KIRI: FORM LOGIN -->
      <div class="w-full md:w-1/2 p-8 space-y-6">
        <h2 class="text-2xl font-bold text-midnight-green text-center">Sign In</h2>

        <!-- Pilih Role -->
        <div>
          <label class="block text-sm font-medium text-dark-green mb-1">Level</label>
          <select
            v-model="role"
            class="w-full px-4 py-2 border border-rosy-brown rounded-lg focus:ring-2 focus:ring-moss-green focus:border-moss-green outline-none bg-beige"
          >
            <option value="super_admin">Super Admin</option>
            <option value="kasir">Kasir</option>
          </select>
        </div>

        <!-- Form Login -->
        <form @submit.prevent="login" class="space-y-4">
          <div>
            <input
              v-model="form.email"
              type="email"
              placeholder="Email"
              class="w-full px-4 py-2 border border-rosy-brown rounded-lg focus:ring-2 focus:ring-moss-green focus:border-moss-green outline-none bg-beige"
              required
            />
          </div>

          <div>
            <input
              v-model="form.password"
              type="password"
              placeholder="Password"
              class="w-full px-4 py-2 border border-rosy-brown rounded-lg focus:ring-2 focus:ring-moss-green focus:border-moss-green outline-none bg-beige"
              required
            />
          </div>

          <!-- Lupa Password - BEDA LINK BERDASARKAN ROLE -->
          <div class="text-left -mt-2">
            <NuxtLink 
              :to="role === 'kasir' ? '/forgot-kasir' : '/forgot'" 
              class="text-xs text-moss-green hover:text-midnight-green hover:underline"
            >
              LUPA PASSWORD?
            </NuxtLink>
          </div>

          <!-- Tombol Login & Daftar -->
          <div class="flex gap-4 pt-2">
            <button
              v-if="role === 'kasir'"
              @click="goToRegister"
              class="flex-1 bg-beige border border-rosy-brown text-dark-green font-medium py-2 px-4 rounded-lg hover:bg-beige-light transition"
            >
              Daftar
            </button>
            <button
              type="submit"
              class="flex-1 bg-moss-green hover:bg-moss-green-dark text-dark-green font-medium py-2 px-4 rounded-lg transition border border-moss-green"
            >
              Log in
            </button>
          </div>
        </form>
      </div>

      <!-- BAGIAN KANAN: ILLUSTRASI -->
      <div class="hidden md:block w-full md:w-1/2 bg-beige-light p-8 flex items-center justify-center">
        <div class="bg-white rounded-xl shadow-md p-4 w-full max-w-sm border border-rosy-brown">
          <img src="/login.jpg" alt="Ilustrasi Pendaftaran" class="w-full h-auto rounded-lg border border-rosy-brown" />
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, reactive, watch } from 'vue'
import { useRouter } from 'vue-router'

const role = ref('super_admin')
const form = reactive({
  email: '',
  password: ''
})

const router = useRouter()

// Reset form saat role berubah
watch(role, () => {
  form.email = ''
  form.password = ''
})

const login = async () => {
  try {
    const response = await $fetch('http://localhost:8000/api/login', {
      method: 'POST',
      body: {
        email: form.email,
        password: form.password,
        level: role.value
      }
    })

    // Simpan data user ke localStorage
    localStorage.setItem('user_id', response.admin.id)
    localStorage.setItem('user_role', response.admin.level)
    localStorage.setItem('user_name', response.admin.username)
    localStorage.setItem('user_avatar', response.admin.gambar || '')

    // Redirect sesuai role
    if (response.admin.level === 'super_admin') {
      router.push('/super')
    } else if (response.admin.level === 'kasir') {
      router.push('/kasir')
    }

  } catch (err) {
    alert(err?.data?.message || 'Login gagal!')
  }
}

const goToRegister = () => {
  router.push('/register')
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

.p-8 {
  padding: 32px;
}

/* === Heading === */
.text-2xl.font-bold {
  font-size: 28px;
  font-weight: 700;
  letter-spacing: -0.5px;
}

.text-center {
  text-align: center;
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

/* === Select & Input Fields === */
.w-full.px-4.py-2 {
  width: 100%;
  padding: 14px;
  border: 1px solid #D3968C; /* Rosy Brown */
  border-radius: 10px;
  font-size: 14px;
  transition: all 0.25s ease;
  background: #F7F4D5; /* Beige */
  color: #0A3323; /* Dark Green */
}

.w-full.px-4.py-2:focus {
  outline: none;
  border-color: #839958; /* Moss Green */
  background: white;
  box-shadow: 0 0 0 3px rgba(131, 153, 88, 0.15);
}

/* === Buttons === */
.flex-1 {
  flex: 1;
}

.bg-moss-green {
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

.bg-moss-green:hover {
  background: #758D4F; /* Darker Moss Green */
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
}

.bg-beige {
  background: #F7F4D5; /* Beige */
  color: #0A3323; /* Dark Green */
  font-weight: 600;
  padding: 14px;
  border-radius: 10px;
  border: 1px solid #D3968C; /* Rosy Brown */
  cursor: pointer;
  transition: all 0.25s ease;
}

.bg-beige:hover {
  background: #F0E9D2; /* Lighter Beige */
  border-color: #839958; /* Moss Green */
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.1);
}

/* === Link === */
.text-xs.text-moss-green {
  font-size: 12px;
  color: #839958; /* Moss Green */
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
.space-y-6 > * + * {
  margin-top: 24px;
}

.space-y-4 > * + * {
  margin-top: 16px;
}

.pt-2 {
  padding-top: 8px;
}

.gap-4 {
  gap: 16px;
}

.-mt-2 {
  margin-top: -8px;
}

.p-4 {
  padding: 16px;
}

.max-w-sm {
  max-width: 384px;
}
</style>
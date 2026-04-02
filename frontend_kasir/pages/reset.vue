<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-cyan-100 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-xl shadow-lg overflow-hidden p-6 md:p-8">
      <h2 class="text-xl font-bold text-gray-800 mb-4">Reset Password</h2>
      <p class="text-sm text-gray-600 mb-6">Buat password baru untuk akun Anda</p>

      <form @submit.prevent="resetPassword" class="space-y-4">
        <div>
          <input
            v-model="password"
            type="password"
            placeholder="Password Baru"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm"
            required
          />
        </div>

        <div>
          <input
            v-model="password_confirmation"
            type="password"
            placeholder="Konfirmasi Password"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm"
            required
          />
        </div>

        <button
          type="submit"
          class="w-full bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-lg transition text-sm"
        >
          Reset Password
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()

const password = ref('')
const password_confirmation = ref('')
const email = ref(route.query.email || '')

const resetPassword = async () => {
  if (password.value !== password_confirmation.value) {
    alert("Password tidak cocok!")
    return
  }

  try {
    await $fetch("http://localhost:8000/api/reset-password", {
      method: "PUT",
      body: { 
        email: email.value,
        password: password.value,
        password_confirmation: password_confirmation.value
      }
    })

    alert("Password berhasil direset! Silakan login.")
    router.push('/')
  } catch (err) {
    alert(err?.data?.message || "Gagal reset password!")
  }
}

onMounted(() => {
  if (!email.value) {
    router.push('/forgot')
  }
})
</script>

<style scoped>
/* === Custom Colors === */
.bg-beige {
  background: #F7F4D5; /* Beige */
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
  background: #F7F4D5; /* Beige */
}

/* === Card === */
.w-full.max-w-md {
  width: 100%;
  max-width: 480px;
}

.bg-white.rounded-xl {
  background: white;
  border-radius: 16px;
  box-shadow: 0 8px 32px rgba(10, 51, 35, 0.12);
  overflow: hidden;
  padding: 32px;
  border: 1px solid #D3968C; /* Rosy Brown */
}

/* === Heading === */
.text-xl.font-bold {
  font-size: 24px;
  font-weight: 700;
  color: #105666; /* Midnight Green */
  letter-spacing: -0.5px;
}

.mb-4 {
  margin-bottom: 16px;
}

/* === Description === */
.text-sm.text-dark-green {
  font-size: 14px;
  color: #0A3323; /* Dark Green */
  opacity: 0.7;
}

.mb-6 {
  margin-bottom: 24px;
}

/* === Input Fields === */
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

/* === Space Utilities === */
.space-y-4 > * + * {
  margin-top: 16px;
}
</style>
<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-cyan-100 flex items-center justify-center p-4">
    <div class="w-full max-w-lg bg-white rounded-2xl shadow-2xl overflow-hidden p-8">
      
      <!-- Header -->
      <div class="text-center mb-8">
        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
          <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
          </svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Verifikasi OTP</h2>
        <p class="text-sm text-gray-600">Masukkan 6 digit kode OTP yang telah dikirim ke<br>
        <span class="font-semibold text-blue-600">{{ email }}</span></p>
      </div>

      <!-- OTP Input Grid -->
      <form @submit.prevent="verifyOtp" class="space-y-6">
        <div class="flex justify-center gap-2 md:gap-3">
          <input
            v-for="(digit, index) in otpDigits"
            :key="index"
            ref="otpInputs"
            v-model="otpDigits[index]"
            type="text"
            inputmode="numeric"
            maxlength="1"
            @input="handleInput($event, index)"
            @keydown.backspace="handleBackspace($event, index)"
            @paste="handlePaste"
            class="w-12 h-14 md:w-14 md:h-16 text-center text-2xl font-bold border-2 border-gray-300 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-200 outline-none transition-all bg-white hover:border-gray-400"
            :class="{ 'border-blue-500 bg-blue-50': digit }"
          />
        </div>

        <!-- Error Message -->
        <div v-if="errorMessage" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm text-center">
          {{ errorMessage }}
        </div>

        <!-- Verify Button -->
        <button
          type="submit"
          :disabled="isVerifying || otpDigits.join('').length !== 6"
          class="w-full bg-gradient-to-r from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 disabled:from-gray-400 disabled:to-gray-500 disabled:cursor-not-allowed text-white font-semibold py-3 px-6 rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
        >
          <span v-if="!isVerifying">Verifikasi OTP</span>
          <span v-else class="flex items-center justify-center gap-2">
            <svg class="animate-spin h-5 w-5" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Memverifikasi...
          </span>
        </button>

        <!-- Resend OTP -->
        <div class="text-center space-y-2">
          <p class="text-sm text-gray-600">
            Belum menerima kode?
            <button 
              type="button"
              @click="resendOtp"
              :disabled="isResending || countdown > 0"
              class="text-blue-600 hover:text-blue-700 font-semibold disabled:text-gray-400 disabled:cursor-not-allowed"
            >
              <span v-if="countdown > 0">Kirim ulang ({{ countdown }}s)</span>
              <span v-else>Kirim ulang OTP</span>
            </button>
          </p>
          <button 
            type="button"
            @click="router.back()"
            class="text-xs text-gray-500 hover:text-gray-700 underline"
          >
            ← Kembali
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()

const otpDigits = ref(['', '', '', '', '', ''])
const otpInputs = ref([])
const email = ref(route.query.email || '')
const errorMessage = ref('')
const isVerifying = ref(false)
const isResending = ref(false)
const countdown = ref(0)
let countdownInterval = null

// Handle input - auto focus next
const handleInput = (event, index) => {
  const value = event.target.value
  
  // Only allow numbers
  if (!/^\d*$/.test(value)) {
    otpDigits.value[index] = ''
    return
  }
  
  otpDigits.value[index] = value.slice(-1) // Keep only last digit
  errorMessage.value = ''
  
  // Auto focus next input
  if (value && index < 5) {
    otpInputs.value[index + 1]?.focus()
  }
  
  // Auto submit when all 6 digits filled
  if (index === 5 && value && otpDigits.value.slice(0, 5).every(d => d)) {
    setTimeout(() => verifyOtp(), 200)
  }
}

// Handle backspace - go to previous
const handleBackspace = (event, index) => {
  if (!otpDigits.value[index] && index > 0) {
    otpInputs.value[index - 1]?.focus()
  }
}

// Handle paste
const handlePaste = (event) => {
  event.preventDefault()
  const pastedData = event.clipboardData.getData('text').slice(0, 6)
  
  if (!/^\d+$/.test(pastedData)) {
    return
  }
  
  const digits = pastedData.split('')
  otpDigits.value = digits.map((d, i) => d || '')
  
  // Focus next empty input or last input
  const nextIndex = Math.min(digits.length, 5)
  otpInputs.value[nextIndex]?.focus()
}

const verifyOtp = async () => {
  const otp = otpDigits.value.join('')
  
  if (otp.length !== 6) {
    errorMessage.value = 'Mohon masukkan 6 digit kode OTP'
    return
  }
  
  isVerifying.value = true
  errorMessage.value = ''
  
  try {
    const response = await $fetch("http://localhost:8000/api/verify-otp", {
      method: "POST",
      body: { 
        email: email.value,
        otp: otp 
      }
    })

    if (response.success) {
      router.push(`/reset?email=${email.value}`)
    } else {
      errorMessage.value = response.message || 'OTP tidak valid'
    }
  } catch (err) {
    errorMessage.value = err?.data?.message || "OTP tidak valid atau kadaluarsa!"
    // Clear inputs on error
    setTimeout(() => {
      otpDigits.value = ['', '', '', '', '', '']
      otpInputs.value[0]?.focus()
    }, 1000)
  } finally {
    isVerifying.value = false
  }
}

const resendOtp = async () => {
  isResending.value = true
  
  try {
    await $fetch("http://localhost:8000/api/forgot-password", {
      method: "POST",
      body: { 
        email: email.value,
        metode: 'email'
      }
    })
    
    // Start countdown
    countdown.value = 60
    countdownInterval = setInterval(() => {
      countdown.value--
      if (countdown.value <= 0) {
        clearInterval(countdownInterval)
      }
    }, 1000)
    
    // Clear inputs
    otpDigits.value = ['', '', '', '', '', '']
    otpInputs.value[0]?.focus()
    
  } catch (err) {
    alert(err?.data?.message || "Gagal mengirim ulang OTP!")
  } finally {
    isResending.value = false
  }
}

onMounted(() => {
  if (!email.value) {
    router.push('/forgot')
    return
  }
  
  // Focus first input
  setTimeout(() => {
    otpInputs.value[0]?.focus()
  }, 100)
})

onUnmounted(() => {
  if (countdownInterval) {
    clearInterval(countdownInterval)
  }
})
</script>

<style scoped>
/* Smooth transitions */
input {
  transition: all 0.2s ease;
}

/* Remove number input arrows */
input[type="text"]::-webkit-inner-spin-button,
input[type="text"]::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}
</style>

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
.w-full.max-w-lg {
  width: 100%;
  max-width: 600px;
}

.bg-white.rounded-2xl {
  background: white;
  border-radius: 24px;
  box-shadow: 0 12px 40px rgba(10, 51, 35, 0.15);
  overflow: hidden;
  padding: 40px;
  border: 1px solid #D3968C; /* Rosy Brown */
}

/* === Header === */
.text-center.mb-8 {
  text-align: center;
  margin-bottom: 32px;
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
  border: 2px solid #D3968C; /* Rosy Brown */
}

.w-8.h-8 {
  width: 32px;
  height: 32px;
  color: #0A3323; /* Dark Green */
  stroke-width: 1.8;
}

.text-2xl.font-bold {
  font-size: 28px;
  font-weight: 700;
  color: #105666; /* Midnight Green */
  letter-spacing: -0.5px;
  margin-bottom: 8px;
}

.text-sm.text-dark-green {
  font-size: 14px;
  color: #0A3323; /* Dark Green */
  opacity: 0.7;
}

.text-sm.text-dark-green span {
  display: block;
  font-weight: 600;
  color: #839958; /* Moss Green */
  opacity: 1;
  margin-top: 4px;
}

/* === OTP Input Grid === */
.flex.justify-center.gap-2.md\:gap-3 {
  display: flex;
  justify-content: center;
  gap: 12px;
}

input[type="text"] {
  width: 56px;
  height: 64px;
  text-align: center;
  font-size: 28px;
  font-weight: 700;
  border: 2px solid #D3968C; /* Rosy Brown */
  border-radius: 16px;
  color: #0A3323; /* Dark Green */
  background: #F7F4D5; /* Beige */
  transition: all 0.25s ease;
  outline: none;
}

input[type="text"]:focus {
  border-color: #839958; /* Moss Green */
  box-shadow: 0 0 0 4px rgba(131, 153, 88, 0.15);
  transform: scale(1.03);
  background: white;
}

input[type="text"]:not(:focus):not([value=""]) {
  border-color: #839958; /* Moss Green */
  background: #F0E9D2; /* Lighter Beige */
}

/* === Error Message === */
.bg-red-50 {
  background: #FFF5F5;
  border-color: #D3968C; /* Rosy Brown */
  color: #B33C3C;
  padding: 12px 16px;
  border-radius: 12px;
  font-size: 14px;
  text-align: center;
}

/* === Button === */
.w-full.bg-gradient-to-r {
  width: 100%;
  background: linear-gradient(135deg, #839958 0%, #758D4F 100%);
  color: #0A3323; /* Dark Green */
  font-weight: 600;
  padding: 16px;
  border-radius: 16px;
  border: none;
  cursor: pointer;
  transition: all 0.25s ease;
  box-shadow: 0 4px 12px rgba(131, 153, 88, 0.2);
  font-size: 16px;
}

.w-full.bg-gradient-to-r:hover:not(:disabled) {
  transform: translateY(-3px);
  box-shadow: 0 6px 16px rgba(131, 153, 88, 0.25);
}

.w-full.bg-gradient-to-r:disabled {
  background: linear-gradient(135deg, #D3968C 0%, #C4837A 100%);
  cursor: not-allowed;
  transform: none;
  box-shadow: 0 2px 6px rgba(211, 150, 140, 0.2);
}

/* Spinner */
.animate-spin {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

/* === Resend Section === */
.text-center.space-y-2 {
  text-align: center;
  margin-top: 24px;
}

.text-sm.text-gray-600 {
  font-size: 14px;
  color: #0A3323; /* Dark Green */
  opacity: 0.7;
}

.text-sm.text-gray-600 button {
  color: #839958; /* Moss Green */
  font-weight: 600;
  background: none;
  border: none;
  cursor: pointer;
  transition: color 0.2s ease;
}

.text-sm.text-gray-600 button:hover:not(:disabled) {
  color: #105666; /* Midnight Green */
  text-decoration: underline;
}

.text-sm.text-gray-600 button:disabled {
  color: #D3968C; /* Rosy Brown */
  cursor: not-allowed;
}

.text-xs.text-gray-500 {
  font-size: 12px;
  color: #0A3323; /* Dark Green */
  opacity: 0.6;
  background: none;
  border: none;
  cursor: pointer;
  text-decoration: none;
}

.text-xs.text-gray-500:hover {
  color: #105666; /* Midnight Green */
  text-decoration: underline;
  opacity: 1;
}

/* === Space Utilities === */
.space-y-6 > * + * {
  margin-top: 24px;
}

.mb-8 {
  margin-bottom: 32px;
}

/* === Responsive === */
@media (max-width: 640px) {
  .bg-white.rounded-2xl {
    padding: 32px 24px;
  }
  
  input[type="text"] {
    width: 48px;
    height: 56px;
    font-size: 24px;
  }
  
  .w-16.h-16 {
    width: 56px;
    height: 56px;
  }
  
  .text-2xl.font-bold {
    font-size: 24px;
  }
}
</style>
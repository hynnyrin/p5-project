<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Cache;

class ForgotPasswordController extends Controller
{
    protected $waService;

    public function __construct(WhatsAppService $waService = null)
    {
        $this->waService = $waService;
    }

    // ========================================
    // CEK EMAIL (METHOD LAMA - TETAP ADA)
    // ========================================
    public function cekEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin) {
            return response()->json([
                'message' => 'Email tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Email terdaftar',
            'email' => $admin->email
        ]);
    }

    // ========================================
    // KIRIM OTP VIA EMAIL (BARU)
    // ========================================
    public function sendEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Email tidak terdaftar'
            ], 404);
        }

        $email = $request->email;
        $otp = rand(100000, 999999);

        // Simpan OTP di cache (5 menit)
        Cache::put("otp_email_{$email}", $otp, 300);

        // Untuk testing, tampilkan OTP di response
        // HAPUS di production!
        return response()->json([
            'success' => true,
            'message' => 'Kode OTP telah dikirim ke email Anda',
            'debug_otp' => $otp // HAPUS di production!
        ]);
    }

    // ========================================
    // KIRIM OTP VIA WHATSAPP (BARU)
    // ========================================
    public function sendWhatsApp(Request $request)
    {
        $request->validate([
            'phone' => 'required|numeric|digits_between:10,13'
        ]);

        $admin = Admin::where('phone', $request->phone)->first();

        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor WhatsApp tidak terdaftar'
            ], 404);
        }

        $phone = $request->phone;
        $otp = rand(100000, 999999);

        // Simpan OTP di cache (5 menit)
        Cache::put("otp_phone_{$phone}", $otp, 300);

        // Kirim via Ultramsg
        if (!$this->waService) {
            return response()->json([
                'success' => false,
                'message' => 'WhatsApp service tidak tersedia'
            ], 500);
        }

        $result = $this->waService->kirimOTP($phone, $otp);

        if ($result['success']) {
            // Untuk testing, tampilkan OTP di response
            // HAPUS di production!
            return response()->json([
                'success' => true,
                'message' => 'Kode OTP telah dikirim via WhatsApp',
                'debug_otp' => $otp // HAPUS di production!
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal mengirim OTP: ' . ($result['error'] ?? 'Unknown error')
        ], 500);
    }

    // ========================================
    // VERIFIKASI OTP (BARU)
    // ========================================
    public function verifyOTP(Request $request)
    {
        $request->validate([
            'method' => 'required|in:email,whatsapp',
            'otp' => 'required|numeric|digits:6',
            'email' => 'required_if:method,email',
            'phone' => 'required_if:method,whatsapp'
        ]);

        $method = $request->method;
        $otp = $request->otp;
        $email = $request->email;
        $phone = $request->phone;

        // Cek apakah user terdaftar
        if ($method === 'email') {
            $admin = Admin::where('email', $email)->first();
        } else {
            $admin = Admin::where('phone', $phone)->first();
        }

        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Akun tidak ditemukan'
            ], 404);
        }

        // Ambil OTP dari cache
        $storedOtp = $method === 'email' 
            ? Cache::get("otp_email_{$email}") 
            : Cache::get("otp_phone_{$phone}");

        $isValid = $storedOtp && $storedOtp == $otp;

        if ($isValid) {
            // Hapus OTP dari cache setelah berhasil diverifikasi
            if ($method === 'email') {
                Cache::forget("otp_email_{$email}");
            } else {
                Cache::forget("otp_phone_{$phone}");
            }

            return response()->json([
                'success' => true,
                'message' => 'OTP valid'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Kode OTP tidak valid atau sudah kadaluarsa'
        ], 401);
    }

    // ========================================
    // RESET PASSWORD (METHOD LAMA - TETAP ADA)
    // ========================================
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin) {
            return response()->json([
                'message' => 'Email tidak valid'
            ], 404);
        }

        $admin->password = $request->password; // TANPA HASH
        $admin->save();

        return response()->json([
            'message' => 'Password berhasil direset'
        ]);
    }
}
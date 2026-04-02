<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\DB; // ← TAMBAHKAN INI
use Illuminate\Support\Facades\Mail; // ⬅️ Tambahkan baris ini
use Illuminate\Support\Facades\Http; // ← TAMBAHKAN INI

class AuthController extends Controller
{
    // ==========================
    // LOGIN ADMIN & KASIR
    // ==========================    
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'level' => 'required'
        ]);

        $admin = Admin::where('email', $request->email)
            ->where('level', $request->level)
            ->first();

        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau level tidak ditemukan.'
            ], 401);
        }

        // Jika akun belum diverifikasi (status = 'off')
        if ($admin->status === 'off') {
            return response()->json([
                'success' => false,
                'message' => 'Akun belum diverifikasi super admin.'
            ], 403);
        }

        // SUPER ADMIN: tidak ada batas login
        if ($admin->level === 'super_admin') {
            if ($admin->password !== $request->password) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password salah untuk super admin.'
                ], 401);
            }

            // Aktifkan status (jika belum)
            $admin->status = 'on';
            $admin->save();

            return response()->json([
                'success' => true,
                'message' => 'Login super admin berhasil!',
                'admin' => $admin
            ]);
        }

        // KASIR / ADMIN BIASA
        if ($admin->status === 'blokir') {
            return response()->json([
                'success' => false,
                'message' => 'Akun kamu diblokir karena terlalu banyak percobaan login gagal.'
            ], 403);
        }

        // Cek password
        if ($admin->password !== $request->password) {
            $admin->login_attempts += 1;

            if ($admin->login_attempts >= 3) {
                $admin->status = 'blokir';
            }

            $admin->save();

            return response()->json([
                'success' => false,
                'message' => $admin->status === 'blokir'
                    ? 'Akun diblokir karena 3 kali salah password.'
                    : "Password salah. Percobaan ke-{$admin->login_attempts} dari 3."
            ], 401);
        }

        // Password benar → reset dan aktifkan
        $admin->login_attempts = 0;
        $admin->status = 'on';
        $admin->save();

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil!',
            'admin' => $admin
        ]);
    }

    // ========================
    // REGISTER KASIR / ADMIN
    // ========================
  public function register(Request $request)
{
    $request->validate([
        'email' => 'required|email|unique:admin,email',
        'username' => 'required',
        'password' => 'required',
        'level' => 'required|in:kasir',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    try {
        $gambarNama = null;

    // ✅ PAKAI INI (konsisten dengan AdminController)
if ($request->hasFile('gambar')) {
    $path = $request->file('gambar')->store('admin', 'public');
    $gambarNama = $path; // akan jadi: admin/1234567890.jpg
}

        $id = DB::table('admin')->insertGetId([
            'email' => $request->email,
            'username' => $request->username,
            'password' => $request->password,
            'level' => $request->level,
            'status' => 'off',
            'login_attempts' => 0,
            'gambar' => $gambarNama, // ← HANYA NAMA FILE!
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil, menunggu verifikasi.',
            'data' => ['id' => $id]
        ]);

    } catch (\Exception $e) {
        \Log::error('Register gagal: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Gagal mendaftar. Coba lagi nanti.'
        ], 500);
    }
}

    // ========================
    // VERIFIKASI OLEH SUPER ADMIN
    // ========================
    public function verify(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:admin,id'
        ]);

        $admin = Admin::findOrFail($request->id);

        // Hanya verifikasi akun yang statusnya 'off'
        if ($admin->status !== 'off') {
            return response()->json([
                'success' => false,
                'message' => 'Akun ini sudah aktif atau diblokir.'
            ], 400);
        }

        $admin->status = 'on';
        $admin->save();

        return response()->json([
            'success' => true,
            'message' => 'Akun berhasil diverifikasi (status = on).'
        ]);
    }

    // ========================
    // LOGOUT
    // ========================
    public function logout(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        $admin = Admin::find($request->id);
        if ($admin) {
            $admin->status = 'off';
            $admin->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.'
        ]);
    }
    
    // ========================
    // LUPA PASSWORD - PILIH METODE (UNTUK ADMIN/SUPER ADMIN)
    // ========================
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:admin,email',
            'metode' => 'required|in:email,whatsapp'
        ]);

        $admin = Admin::where('email', $request->email)->first();

        $otp = rand(100000, 999999);

        // Simpan OTP ke database
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => $otp, 'created_at' => now()]
        );

        // Kirim OTP berdasarkan metode
        if ($request->metode === 'email') {
            $this->sendOtpViaEmail($admin, $otp);
        } else {
            // Validasi nomor HP untuk WhatsApp
            if (!$request->nomor_hp) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nomor WhatsApp wajib diisi untuk metode WhatsApp.'
                ], 400);
            }

            $phone = $request->nomor_hp;  // Contoh: 081234567890
$this->sendOtpViaWhatsApp($phone, $otp, $admin->username);
        }

        return response()->json([
            'success' => true,
            'message' => "OTP telah dikirim ke {$request->metode}",
            'email' => $request->email,
            'metode' => $request->metode
        ]);
    }

    // ========================
    // FUNGSI KIRIM OTP VIA EMAIL
    // ========================
    private function sendOtpViaEmail($admin, $otp)
    {
        Mail::raw("🔐 Kode OTP Reset Password\n\nHai {$admin->username}!\n\nKode OTP Anda: {$otp}\n\nKode ini berlaku 10 menit.\nJangan berikan kode ini ke siapapun.", function($message) use ($admin) {
            $message->to($admin->email)
                    ->subject('Kode OTP Reset Password - ' . config('app.name'));
        });
    }

    // ========================
// FUNGSI KIRIM OTP VIA WHATSAPP (FONNTE)
// ========================
private function sendOtpViaWhatsApp($phone, $otp, $username)
{
    try {
        $token = env('FONNTE_TOKEN');
        
        \Log::info('Fonnte Token: ' . substr($token ?? '', 0, 10) . '...');
        \Log::info('Phone raw: ' . $phone);
        
        if (!$token) {
            \Log::error('FONNTE_TOKEN tidak ada di .env!');
            throw new \Exception('Token Fonnte tidak dikonfigurasi');
        }

        $url = 'https://api.fonnte.com/send';  // ✅ Tanpa spasi!
        
        // ✅ Format nomor: pastikan hanya 62xxx (tanpa + atau 0 di depan)
        $target = preg_replace('/^[\+0]+/', '', $phone);  // Hapus + atau 0 di awal
        if (strpos($target, '62') !== 0) {
            $target = '62' . $target;  // Tambah 62 jika belum ada
        }
        
        \Log::info('Target setelah format: ' . $target);

        $message = "🔐 *Kode OTP Reset Password*\n\nHai {$username}!\n\nKode OTP Anda: *{$otp}*\n\nKode ini berlaku 10 menit.";

        $response = Http::withHeaders([
            'Authorization' => $token
        ])->post($url, [
            'target' => $target,
            'message' => $message,
            'countryCode' => '62'
        ]);

        \Log::info('Fonnte Response Status: ' . $response->status());
        \Log::info('Fonnte Response Body: ' . $response->body());

        $result = $response->json();
        
        if (!$response->successful()) {
            \Log::error('HTTP Error: ' . $response->status());
            throw new \Exception('HTTP Request Failed: ' . $response->body());
        }
        
        if (isset($result['status']) && !$result['status']) {
            \Log::error('Fonnte API Error: ' . json_encode($result));
            throw new \Exception($result['reason'] ?? 'Fonnte API Error');
        }
        
        return $result;
        
    } catch (\Exception $e) {
        \Log::error('Exception in sendOtpViaWhatsApp: ' . $e->getMessage());
        throw $e;
    }
}

    // ========================
    // VERIFIKASI OTP (EMAIL & WHATSAPP)
    // ========================
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6'
        ]);

        $passwordReset = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$passwordReset) {
            return response()->json([
                'success' => false,
                'message' => 'Email tidak valid'
            ], 404);
        }

        // Verifikasi OTP (plain text)
        if ($request->otp !== $passwordReset->token) {
            return response()->json([
                'success' => false,
                'message' => 'OTP tidak valid'
            ], 400);
        }

        // Cek masa berlaku (10 menit)
        if (now()->diffInMinutes($passwordReset->created_at) > 10) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return response()->json([
                'success' => false,
                'message' => 'OTP telah kadaluarsa'
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'OTP valid',
            'email' => $request->email
        ]);
    }

    // ========================
    // RESET PASSWORD
    // ========================
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed'
        ]);

        // Pastikan OTP sudah diverifikasi
        $passwordReset = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$passwordReset) {
            return response()->json([
                'success' => false,
                'message' => 'Akses tidak valid. Verifikasi OTP terlebih dahulu.'
            ], 403);
        }

        // Update password
        $admin = Admin::where('email', $request->email)->first();
        $admin->password = $request->password; // Plain text
        $admin->save();

        // Hapus OTP setelah berhasil reset
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil direset'
        ]);
    }
}
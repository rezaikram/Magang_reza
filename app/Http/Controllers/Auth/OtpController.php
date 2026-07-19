<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OtpController extends Controller
{
    /** FSD 4.1.1 - Form verifikasi OTP setelah registrasi */
    public function create(Request $request)
    {
        $userId = session('otp_user_id');
        abort_unless($userId, 404);

        return view('auth.otp', ['userId' => $userId]);
    }

    /** FSD 4.1.1 - Verifikasi OTP, maksimal 3x percobaan, berlaku 5 menit */
    public function store(Request $request)
    {
        $data = $request->validate(['otp' => 'required|string']);
        $userId = session('otp_user_id');
        abort_unless($userId, 404);

        $user = User::findOrFail($userId);

        if ($user->otp_attempts >= 3) {
            return back()->withErrors(['otp' => 'Percobaan OTP melebihi batas. Silakan daftar ulang.']);
        }
        if (! $user->otp_expires_at || now()->greaterThan($user->otp_expires_at)) {
            return back()->withErrors(['otp' => 'Kode OTP kedaluwarsa. Klik "Kirim Ulang OTP".']);
        }
        if ($user->otp_code !== $data['otp']) {
            $user->increment('otp_attempts');
            return back()->withErrors(['otp' => 'Kode OTP salah.']);
        }

        $user->update(['phone_verified_at' => now(), 'otp_code' => null, 'otp_attempts' => 0]);
        session()->forget('otp_user_id');

        Auth::login($user);

        return $user->isPerusahaan()
            ? redirect()->route('perusahaan.dashboard')->with('success', 'Akun berhasil diverifikasi!')
            : redirect()->route('pelamar.dashboard')->with('success', 'Akun berhasil diverifikasi!');
    }

    public function resend(Request $request)
    {
        $userId = session('otp_user_id');
        abort_unless($userId, 404);
        $user = User::findOrFail($userId);

        $user->update([
            'otp_code' => $otp = (string) random_int(100000, 999999),
            'otp_expires_at' => now()->addMinutes(5),
            'otp_attempts' => 0,
        ]);

        // TODO: kirim ulang $otp via SMS gateway
        return back()->with('otp_debug', $otp)->with('success', 'OTP baru telah dikirim.');
    }
}

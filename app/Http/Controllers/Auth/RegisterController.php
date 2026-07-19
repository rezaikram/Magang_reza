<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'],
            'role' => ['required', 'in:pelamar,perusahaan'],
            'nama_perusahaan' => ['nullable', 'required_if:role,perusahaan', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'role' => $data['role'],
            'nama_perusahaan' => $data['nama_perusahaan'] ?? null,
            'password' => Hash::make($data['password']),
            'otp_code' => $otp = (string) random_int(100000, 999999),
            'otp_expires_at' => now()->addMinutes(5),
        ]);

        event(new Registered($user));

        // TODO: integrasi SMS gateway untuk kirim $otp ke $user->phone
        // Sementara OTP ditampilkan di flash session supaya bisa dites tanpa SMS gateway.
        session(['otp_user_id' => $user->id]);

        return redirect()->route('otp.create')->with('otp_debug', $otp);
    }
}

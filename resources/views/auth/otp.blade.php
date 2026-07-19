<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - Santri Jobseeker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-50 px-4">
    <div class="w-full max-w-sm bg-white border rounded-xl p-6">
        <h1 class="text-lg font-semibold mb-1">Verifikasi Nomor HP</h1>
        <p class="text-sm text-gray-500 mb-4">Masukkan 6 digit kode OTP yang dikirim ke nomor HP kamu. Berlaku 5 menit, maksimal 3x percobaan.</p>

        @if (session('otp_debug'))
            <div class="mb-4 rounded-lg bg-amber-50 text-amber-700 border border-amber-100 px-3 py-2 text-xs">
                Mode sandbox — SMS gateway belum terhubung. Kode OTP kamu: <strong>{{ session('otp_debug') }}</strong>
            </div>
        @endif
        @if (session('success'))
            <div class="mb-4 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-100 px-3 py-2 text-xs">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 text-red-700 border border-red-100 px-3 py-2 text-xs">
                @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('otp.store') }}" class="space-y-4">
            @csrf
            <input type="text" name="otp" maxlength="6" placeholder="123456"
                class="w-full text-center tracking-[0.5em] text-lg border border-gray-300 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500" required autofocus>
            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-2.5 rounded-lg text-sm">Verifikasi</button>
        </form>

        <form method="POST" action="{{ route('otp.resend') }}" class="mt-3 text-center">
            @csrf
            <button class="text-xs text-emerald-700 hover:underline">Kirim Ulang OTP</button>
        </form>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Santri Jobseeker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen grid md:grid-cols-2 bg-white">

    <!-- Left panel -->
    <div class="hidden md:flex flex-col justify-between bg-emerald-700 text-white p-10">
        <div class="flex items-center gap-2">
            <div class="w-9 h-9 rounded-lg bg-white/20 flex items-center justify-center font-bold">SJ</div>
            <span class="font-semibold">Santri Jobseeker</span>
        </div>
        <div>
            <h2 class="text-3xl font-bold leading-snug mb-3">Platform kerja terpercaya untuk santri</h2>
            <p class="text-emerald-100">Menghubungkan pemberi kerja dan pencari kerja dengan sistem yang aman dan transparan.</p>
        </div>
        <p class="text-xs text-emerald-200">&copy; {{ date('Y') }} Santri Jobseeker</p>
    </div>

    <!-- Right panel: form -->
    <div class="flex items-center justify-center p-8">
        <div class="w-full max-w-sm">
            <h1 class="text-2xl font-bold mb-1">Selamat datang 👋</h1>
            <p class="text-gray-500 mb-6 text-sm">Masuk ke akun kamu untuk melanjutkan.</p>

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Kata Sandi</label>
                    <input type="password" name="password" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="remember" class="rounded border-gray-300">
                        Ingat saya
                    </label>
                </div>
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-2.5 rounded-lg text-sm transition">
                    Masuk
                </button>
            </form>

            <p class="text-sm text-gray-500 mt-6 text-center">
                Belum punya akun? <a href="{{ route('register') }}" class="text-emerald-700 font-medium">Daftar</a>
            </p>
        </div>
    </div>
</body>
</html>

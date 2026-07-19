<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Santri Jobseeker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#ecfdf5', 100: '#d1fae5', 500: '#10b981',
                            600: '#059669', 700: '#047857', 900: '#064e3b',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-900">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-brand-900 text-white flex flex-col shrink-0">
            <div class="p-5 flex items-center gap-2 border-b border-white/10">
                <div class="w-9 h-9 rounded-lg bg-brand-500 flex items-center justify-center font-bold">SJ</div>
                <div>
                    <p class="font-semibold leading-tight">Santri Jobseeker</p>
                    <p class="text-xs text-white/60">{{ ucfirst(auth()->user()->role) }} Panel</p>
                </div>
            </div>

            <nav class="flex-1 p-3 space-y-4 text-sm overflow-y-auto">
                @if(auth()->user()->isAdmin())
                    <div class="space-y-1">
                        <p class="px-3 text-[10px] uppercase tracking-wider text-white/40 font-semibold mb-1">Navigasi</p>
                        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('admin.dashboard') ? 'bg-white/10 font-medium' : '' }}">Dashboard</a>
                        <a href="{{ route('admin.santri.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('admin.santri.*') ? 'bg-white/10 font-medium' : '' }}">Manajemen Santri</a>
                        <a href="{{ route('admin.perusahaan.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('admin.perusahaan.*') ? 'bg-white/10 font-medium' : '' }}">Perusahaan</a>
                        <a href="{{ route('admin.lowongan.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('admin.lowongan.*') ? 'bg-white/10 font-medium' : '' }}">Lowongan Kerja</a>
                        <a href="{{ route('admin.lamaran.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('admin.lamaran.*') ? 'bg-white/10 font-medium' : '' }}">Lamaran</a>
                        <a href="{{ route('pesan.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('pesan.*') ? 'bg-white/10 font-medium' : '' }}">Pesan</a>
                    </div>
                    <div class="space-y-1">
                        <p class="px-3 text-[10px] uppercase tracking-wider text-white/40 font-semibold mb-1">Sistem</p>
                        <a href="{{ route('notifikasi.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('notifikasi.*') ? 'bg-white/10 font-medium' : '' }}">Notifikasi</a>
                        <a href="{{ route('admin.laporan.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('admin.laporan.*') ? 'bg-white/10 font-medium' : '' }}">Laporan</a>
                        <a href="{{ route('admin.verifikasi.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('admin.verifikasi.*') ? 'bg-white/10 font-medium' : '' }}">Verifikasi Pesantren</a>
                        <a href="{{ route('admin.konten.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('admin.konten.*') ? 'bg-white/10 font-medium' : '' }}">Manajemen Konten</a>
                        <a href="{{ route('admin.pengaturan.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('admin.pengaturan.*') ? 'bg-white/10 font-medium' : '' }}">Pengaturan</a>
                    </div>
                    <div class="space-y-1">
                        <p class="px-3 text-[10px] uppercase tracking-wider text-white/40 font-semibold mb-1">Admin</p>
                        <a href="{{ route('admin.tim.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('admin.tim.*') ? 'bg-white/10 font-medium' : '' }}">Tim Admin</a>
                        <a href="{{ route('admin.log.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('admin.log.*') ? 'bg-white/10 font-medium' : '' }}">Log Aktivitas</a>
                    </div>
                @elseif(auth()->user()->isPerusahaan())
                    <div class="space-y-1">
                        <a href="{{ route('perusahaan.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('perusahaan.dashboard') ? 'bg-white/10 font-medium' : '' }}">Dashboard</a>
                        <a href="{{ route('perusahaan.lowongan.create') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('perusahaan.lowongan.create') ? 'bg-white/10 font-medium' : '' }}">+ Buat Lowongan</a>
                        <a href="{{ route('pesan.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('pesan.*') ? 'bg-white/10 font-medium' : '' }}">Pesan</a>
                        <a href="{{ route('notifikasi.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('notifikasi.*') ? 'bg-white/10 font-medium' : '' }}">Notifikasi</a>
                    </div>
                @else
                    <div class="space-y-1">
                        <a href="{{ route('pelamar.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('pelamar.dashboard') ? 'bg-white/10 font-medium' : '' }}">Dashboard</a>
                        <a href="{{ route('lowongan.browse') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('lowongan.browse') ? 'bg-white/10 font-medium' : '' }}">Cari Lowongan</a>
                        <a href="{{ route('pelamar.lamaran.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('pelamar.lamaran.*') ? 'bg-white/10 font-medium' : '' }}">Lamaran Saya</a>
                        <a href="{{ route('pelamar.verifikasi.create') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('pelamar.verifikasi.*') ? 'bg-white/10 font-medium' : '' }}">Verifikasi Pesantren</a>
                        <a href="{{ route('pesan.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('pesan.*') ? 'bg-white/10 font-medium' : '' }}">Pesan</a>
                        <a href="{{ route('notifikasi.index') }}" class="block px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('notifikasi.*') ? 'bg-white/10 font-medium' : '' }}">Notifikasi</a>
                    </div>
                @endif
            </nav>

            <div class="p-3 border-t border-white/10">
                <p class="px-3 text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                <p class="px-3 text-xs text-white/50 truncate mb-2">{{ auth()->user()->email }}</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-left px-3 py-2 rounded-lg text-sm hover:bg-white/10 text-red-200">Keluar</button>
                </form>
            </div>
        </aside>

        <!-- Main content -->
        <main class="flex-1 min-w-0">
            <header class="bg-white border-b px-8 py-4 flex items-center justify-between">
                <h1 class="text-lg font-semibold">@yield('title', 'Dashboard')</h1>
                @php $unread = auth()->user()->notifikasis()->where('is_read', false)->count(); @endphp
                <a href="{{ route('notifikasi.index') }}" class="relative text-gray-500 hover:text-emerald-700">
                    🔔
                    @if ($unread > 0)
                        <span class="absolute -top-1.5 -right-1.5 bg-red-500 text-white text-[10px] rounded-full w-4 h-4 flex items-center justify-center">{{ $unread > 9 ? '9+' : $unread }}</span>
                    @endif
                </a>
            </header>

            <div class="p-8">
                @if (session('success'))
                    <div class="mb-6 rounded-lg bg-brand-50 text-brand-700 border border-brand-100 px-4 py-3 text-sm">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="mb-6 rounded-lg bg-red-50 text-red-700 border border-red-100 px-4 py-3 text-sm">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>

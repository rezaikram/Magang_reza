# Santri Jobseeker — Web App (Laravel, versi sederhana)

Versi simplifikasi dari FSD: 3 role (**Admin**, **Perusahaan**, **Pelamar**) + login/OTP,
tanpa payment/escrow/sengketa/rating/absensi GPS (fitur-fitur ini sempat dibangun lalu
dihapus lagi atas permintaan — lihat bagian "Riwayat" di bawah).

## Fitur yang sudah ada

**Auth**
- Login & Register dengan verifikasi OTP (register otomatis pilih role Pelamar/Perusahaan; Admin dibuat via seeder/Tim Admin)
- OTP disimulasikan di layar (belum ada SMS gateway) — lihat kode di flash message halaman verifikasi

**Perusahaan**
- Buat lowongan → menunggu approve admin, edit (jika ditolak), tutup lowongan
- Lihat daftar pelamar & pilih kandidat (lowongan otomatis tertutup setelah kandidat dipilih)
- Chat dengan pelamar (Pesan)
- Notifikasi

**Pelamar**
- Cari/filter lowongan, lamar, lihat status & batalkan lamaran
- Ajukan Verifikasi Pesantren (upload dokumen, status pending/approved/rejected)
- Chat dengan perusahaan (Pesan)
- Laporkan lowongan yang dianggap melanggar
- Notifikasi

**Admin** (sidebar lengkap, 3 grup: Navigasi / Sistem / Admin)
- Dashboard ringkasan
- Manajemen Santri — lihat & suspend akun pelamar, lihat status verifikasi
- Perusahaan — lihat & suspend akun perusahaan
- Lowongan Kerja — approve/reject
- Lamaran — lihat semua lamaran di sistem
- Pesan — chat dengan siapapun
- Notifikasi
- Laporan — statistik periode + export CSV
- Verifikasi Pesantren — approve/reject pengajuan KYC santri
- Manajemen Konten — tindak lanjuti laporan lowongan bermasalah
- Pengaturan — nama platform, fee, dsb (key-value, auto-seed saat pertama dibuka)
- Tim Admin — tambah/hapus akun admin lain
- Log Aktivitas — audit trail otomatis dari semua aksi admin di atas

## Cara pakai (di komputer/server kamu, bukan di sini)

Sandbox saya tidak bisa akses packagist.org, jadi project ini belum di-`composer install`.
Ikuti langkah berikut di lokal:

```bash
# 1. Buat project Laravel baru (skip kalau kamu sudah punya project ini sebelumnya di XAMPP)
composer create-project laravel/laravel santri-jobseeker
cd santri-jobseeker

# 2. Copy semua file dari folder ini (database/, app/, routes/, resources/, bootstrap/app.php)
#    ke dalam project Laravel yang sudah ada, timpa file yang sama namanya.

# 3. Setup .env (copy dari .env.example kalau baru), lalu set koneksi database

# 4. Generate app key (skip kalau project sudah pernah dijalankan sebelumnya)
php artisan key:generate

# 5. Jalankan migration + seeder
php artisan migrate --seed

# 6. Buat symlink storage (supaya file upload verifikasi pesantren bisa diakses)
php artisan storage:link

# 7. Jalankan server
php artisan serve
```

**Kalau kamu update dari versi sebelumnya** (yang masih ada Transaksi/Escrow/Sengketa):
cukup timpa semua file dengan isi zip ini, lalu jalankan `php artisan migrate` saja
(tanpa `--seed` lagi supaya tidak duplikat akun). Migration baru di paket ini akan otomatis
membersihkan tabel `transaksis`, `sengketas`, `ratings`, `absensis`, serta kolom bank/GPS
yang sudah tidak dipakai — data lowongan, lamaran, user, dan lainnya **tidak terhapus**.

## Akun default setelah seeding

| Role       | Email                        | Password    |
|------------|-------------------------------|-------------|
| Admin      | admin@santrijobseeker.id     | password123 |
| Perusahaan | perusahaan@contoh.id         | password123 |
| Pelamar    | pelamar@contoh.id            | password123 |

## Struktur singkat
```
app/Http/Controllers/Auth/       -> Login, Register, OTP
app/Http/Controllers/Admin/      -> Dashboard, moderasi, manajemen user
app/Http/Controllers/Perusahaan/ -> Dashboard, CRUD lowongan, kelola pelamar
app/Http/Controllers/Pelamar/    -> Dashboard, apply lowongan, riwayat lamaran
app/Http/Controllers/Shared/     -> Pesan, Notifikasi (dipakai lintas role)
app/Http/Middleware/EnsureRole.php -> Middleware pembatas akses per role
database/migrations/             -> users, lowongans, lamarans, dst + migration cleanup 2026_01_03_*
resources/views/                 -> Blade views (Tailwind via CDN, tanpa build step)
```

## Alur status lowongan
`pending_review` → `approved` / `rejected` → (jika rejected, edit → `pending_review` lagi) →
`closed` (otomatis saat kandidat dipilih, atau manual oleh perusahaan)

## Alur status lamaran
`applied` → `selected` / `not_selected` (saat perusahaan pilih kandidat) / `withdrawn` (dibatalkan pelamar)

## Riwayat: fitur yang sempat ada lalu dihapus

Sebelumnya sempat ditambahkan modul Transaksi & Escrow (pembayaran via Midtrans), Sengketa,
Rating dua arah, dan Absensi GPS sesuai FSD lengkap. Atas permintaan, seluruh modul ini
**dihapus total** — termasuk dari sisi perusahaan maupun pelamar, bukan cuma tampilan admin.
Yang dihapus:
- Controller: `Perusahaan/TransaksiController`, `Pelamar/TransaksiController`, `Pelamar/ProfilController`,
  `Shared/SengketaController`, `Shared/RatingController`, `Admin/TransaksiController`, `Admin/SengketaController`
- Model & Service: `Transaksi`, `Sengketa`, `Rating`, `Absensi`, `EscrowService`, `SengketaService`, `AbsensiService`
- Kolom GPS (`latitude`, `longitude`, `tipe_pekerjaan`) di tabel `lowongans`
- Kolom bank (`bank_name`, `bank_account_number`, `bank_account_holder`) di tabel `users`
  (kolom OTP tetap dipertahankan karena masih dipakai untuk verifikasi registrasi)
- Alur "pilih kandidat" dikembalikan ke versi sederhana: lowongan langsung `closed`, tanpa
  membuat transaksi atau mengarahkan ke halaman pembayaran.

Kalau nanti mau membangun ulang alur pembayaran (dengan atau tanpa escrow), FSD asli kamu
masih berisi spesifikasi lengkapnya di bagian 4.6–4.9.

## Yang masih perlu kamu lanjutkan
1. **Composer install** — jalankan `composer install` seperti biasa, tidak ada dependency khusus yang wajib.
2. **SMS Gateway** untuk kirim OTP — sekarang kode OTP ditampilkan langsung di layar (mode sandbox),
   lihat `// TODO` di `RegisterController` dan `OtpController`.
3. Fitur pelengkap dari FSD yang belum dibuat: pembayaran, KYC dokumen KTP+selfie untuk pelamar/perusahaan
   (sekarang masih pakai Verifikasi Pesantren yang lebih sederhana), Iklan & Promosi, Mobile app (Flutter).

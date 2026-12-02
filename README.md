# DestiKost — Sistem Pendaftaran & Pengelolaan Kamar Kos (Laravel 11)

Aplikasi web end-to-end khusus untuk pengelolaan **1 kos tunggal: DestiKost**, yang digunakan oleh **User (Penyewa)** untuk melihat ketersediaan & mendaftar kamar, serta oleh **Admin (Pengelola DestiKost)** untuk mengelola kamar, pendaftaran, pembayaran, kontrak sewa, keluhan, dan laporan pendapatan.

## Fitur per Role

1. **Publik & User / Penyewa (`penyewa`)**
   - Registrasi & Login (Laravel Breeze)
   - Halaman utama **DestiKost**: informasi profil kos, fasilitas umum, ulasan penghuni, dan **katalog kamar** dengan filter tipe kamar, status, harga, dan fasilitas
   - Halaman detail kamar (`/kamar/{room}`)
   - Form pendaftaran kamar (pilih tanggal mulai, durasi sewa, kalkulasi estimasi total)
   - Halaman **Sewa Saya**: status pendaftaran, invoice otomatis `INV-YYYYMMDD-XXXX`, upload bukti bayar (disk `public`), kontrak aktif/selesai, laporan keluhan kamar, serta review & rating setelah kontrak selesai

2. **Admin Pengelola DestiKost (`admin`)**
   - Dashboard statistik DestiKost (kamar tersedia/terisi, pendaftaran pending, bukti bayar, penghuni aktif, keluhan, pendapatan bulan ini)
   - Kelola Profil DestiKost (nama, alamat, kota, deskripsi, foto, fasilitas umum)
   - CRUD Kamar DestiKost (nomor kamar, tipe, harga/bulan, status `tersedia/terisi/maintenance`, foto, fasilitas kamar)
   - CRUD Fasilitas (umum & kamar)
   - Manajemen Pendaftaran Kamar (setujui + terbitkan invoice, tolak dengan alasan, batalkan)
   - Verifikasi Pembayaran (periksa bukti transfer → aktifkan kontrak sewa & tandai kamar `terisi`)
   - Manajemen Kontrak & Tindak Lanjut Keluhan Penghuni
   - CRUD User & Laporan Pendapatan Bulanan

## Langkah Instalasi

```bash
cd kos-rental
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
# Buat database MySQL bernama kos_rental, lalu jalankan:
php artisan storage:link
php artisan migrate --seed
php artisan serve
```

## Akun Dummy (Hasil Seeder)

Seluruh akun dummy menggunakan kata sandi: **`password`**

| Role | Nama | Email | Password |
|---|---|---|---|
| Admin | Admin DestiKost | `admin@destikost.test` | `password` |
| Penyewa 1 | Andi Wijaya | `penyewa1@destikost.test` | `password` |
| Penyewa 2 | Rina Kusuma | `penyewa2@destikost.test` | `password` |
| Penyewa 3 | Dimas Pratama | `penyewa3@destikost.test` | `password` |

Data seeder otomatis membuat: **1 Kos (`DestiKost`)**, **10 Kamar**, **12 Fasilitas**, serta **5 sampel pendaftaran/pembayaran/kontrak/keluhan/review**.

## Pengujian Otomatis

```bash
php artisan test
```

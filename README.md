# EVENTLY

**Platform manajemen event dan penjualan tiket terintegrasi** - Final Project mata kuliah *Pemrograman Berbasis Kerangka Kerja D*, Departemen Teknik Informatika, Institut Teknologi Sepuluh Nopember.

Link web Evently https://evently-fp.up.railway.app/

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white)

![Beranda EVENTLY](Screenshot/L01%20Halaman%20Beranda.png)

## Tentang proyek

EVENTLY mempertemukan penyelenggara acara, pembeli tiket, panitia lapangan, dan pengelola platform dalam satu aplikasi web. Penyelenggara (Organizer) membuat acara beserta sesi, jenis tiket, dan formulir peserta. Admin memverifikasi organizer dan mereview acara. Customer memesan tiket, mengisi data peserta, membayar, lalu menerima e-ticket berkode QR. Pada hari acara, panitia memindai QR untuk mencatat kehadiran.

## Fitur utama

| Peran | Fitur |
|---|---|
| **Tamu** | Jelajah dan cari acara (kata kunci, kategori, kota, tanggal), lihat detail acara, registrasi dan login |
| **Customer** | Pesan tiket, isi data tiap peserta, jawab formulir kustom, bayar, lihat dan unduh e-ticket PDF, daftar sebagai Organizer |
| **Organizer** | Buat acara (sesi, jenis tiket, pertanyaan formulir), kelola panitia lapangan, lihat peserta, ekspor CSV |
| **Staff (panitia)** | Pindai QR dengan kamera, input kode tiket manual, riwayat check-in |
| **Admin** | Dashboard dan grafik, verifikasi organizer, review acara, kelola pengguna dan kategori, pantau dan batalkan transaksi, log aktivitas |

Keunggulan teknis:

- **Reservasi kuota atomik** - satu pernyataan `UPDATE` memeriksa stok, periode jual, dan batas beli sekaligus, sehingga tiket tidak terjual melebihi kuota meski banyak pembeli memesan bersamaan.
- **Batas waktu bayar 15 menit** - pesanan yang tidak dibayar kedaluwarsa otomatis oleh scheduler (`bookings:expire`) dan kuota dikembalikan.
- **E-ticket idempoten** - satu tiket per peserta; pembayaran yang diproses ulang tidak menerbitkan tiket ganda.
- **Check-in anti ganda** - kunci unik `(e_ticket_id, event_session_id)` menjamin satu tiket hanya dapat check-in sekali per sesi. Hasil pindai berwarna: hijau (valid), kuning (sudah dipakai), merah (tidak valid).
- **RBAC** - empat peran dengan middleware `role`, nomor rekening organizer dienkripsi, dokumen legal disimpan pada penyimpanan privat.

## Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | PHP 8.3+, Laravel 13, Eloquent ORM, Blade |
| Basis data | MySQL 8 (16 tabel aplikasi + tabel bawaan Laravel) |
| Frontend | HTML5, CSS3, Bootstrap 5, JavaScript, tema "Nectar" |
| Grafik | Chart.js (berkas lokal) |
| Pemindai QR | jsQR dan BarcodeDetector API |
| E-ticket | `barryvdh/laravel-dompdf`, `simplesoftwareio/simple-qrcode` |

## Instalasi

Prasyarat: PHP 8.3+, Composer, MySQL 8, dan Git (disarankan Laragon di Windows).

```bash
# 1. Ambil kode
git clone https://github.com/K-naulita/Evently.git
cd Evently

# 2. Pasang dependensi
composer install
# jika paket PDF/QR belum terpasang:
# composer require barryvdh/laravel-dompdf simplesoftwareio/simple-qrcode

# 3. Siapkan environment
cp .env.example .env          # Windows PowerShell: copy .env.example .env
php artisan key:generate
```

`.env.example` sudah berisi pengaturan MySQL dengan nama database `evently`. Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan MySQL di komputer Anda.

Buat database kosong bernama `evently`, lalu pilih **salah satu** cara mengisi database.

**Cara A - migrasi dan seeder (disarankan)**

```bash
php artisan migrate --seed
```

**Cara B - impor berkas SQL**

Impor `database/database.sql` (sudah berisi struktur dan data contoh) melalui HeidiSQL, phpMyAdmin, atau:

```bash
mysql -u root -p < database/database.sql
```

Terakhir:

```bash
php artisan storage:link
php artisan serve
```

Buka <http://127.0.0.1:8000>. Agar pesanan yang tidak dibayar kedaluwarsa otomatis, jalankan scheduler di terminal terpisah:

```bash
php artisan schedule:work
```

## Akun uji

Kata sandi semua akun: `password`

| Peran | Email | Halaman awal |
|---|---|---|
| Admin | `admin@evently.test` | `/admin/dashboard` |
| Organizer | `organizer@evently.test` | `/organizer/dashboard` |
| Customer | `customer@evently.test` | `/customer/dashboard` |
| Staff | `staff@evently.test` | `/checkin` |

> Akun `organizer2@evently.test` (organizer belum terverifikasi) hanya ada jika database dibuat dengan **Cara A**.

## Alur uji cepat

1. Login sebagai **Customer**, buka acara, pilih tiket, lalu **Pesan Tiket**.
2. Isi data peserta di halaman checkout, jawab CAPTCHA, centang syarat dan ketentuan.
3. Di halaman pembayaran tekan tombol simulasi pembayaran; e-ticket terbit di menu **Tiket Saya**.
4. Login sebagai **Staff**, buka `/checkin`, lalu pindai QR atau masukkan kode tiket manual.
5. Pindai tiket yang sama sekali lagi: sistem menolaknya dengan status kuning (sudah dipakai).

## Tangkapan layar

| | |
|---|---|
| ![Daftar acara](Screenshot/L02%20Halaman%20Daftar%20Acara.png) | ![Detail acara](Screenshot/L03%20Halaman%20Detail%20Acara.png) |
| ![Pembayaran](Screenshot/L06%20Halaman%20Pembayaran.png) | ![Dashboard Organizer](Screenshot/L08%20Dashboard%20Organizer.png) |
| ![Scanner check-in](Screenshot/L10%20Halaman%20Scanner%20Check-in.png) | ![Dashboard Admin](Screenshot/L11%20Dashboard%20Admin.png) |

Tangkapan layar lengkap ada di folder [`Screenshot/`](Screenshot/).

## Dokumentasi

| Dokumen | Berkas |
|---|---|
| Use Case Diagram | [`docs/UseCase.png`](docs/UseCase.png) |
| Activity Diagram | [`docs/ActivityDiagram.png`](docs/ActivityDiagram.png) |
| ERD | [`docs/ERD.png`](docs/ERD.png) |
| Skrip basis data | [`database/database.sql`](database/database.sql) |
| Laporan dan PRD | [`docs/`](docs/) |

## Struktur proyek

```
app/
├── Http/Controllers/     Auth, Home, Event, Booking, Payment, ETicket, CheckIn,
│                         Organizer, OrganizerRegistration, Admin
├── Http/Middleware/      RoleMiddleware (alias `role`)
├── Models/               satu model per tabel
├── Services/             BookingService, TicketService, CheckInService
└── Console/Commands/     ExpireBookings (bookings:expire)
database/
├── migrations/           skema tabel
└── seeders/              data contoh
resources/views/          Blade: auth, events, customer, organizer, admin, checkin, tickets
routes/web.php            rute dan pengelompokan middleware
public/                   CSS tema Nectar, font, dan pustaka JS lokal
```

## Batasan versi ini

- Pembayaran masih berupa **simulator** (mode demo); belum terhubung ke payment gateway sungguhan.
- Belum tersedia: webhook pembayaran, refund, pencairan dana, klaim, penyuntingan acara, pengelolaan pembicara, halaman laporan penjualan, ekspor Excel/PDF (ekspor peserta baru CSV), verifikasi email, reset kata sandi, dan e-ticket via email.
- Kamera pemindai hanya berjalan pada **HTTPS** atau `localhost`. Pada HP saat uji lokal, gunakan input kode manual atau tunnel HTTPS.

## Tim

| Nama | NRP |
|---|---|
| Kartika Nana Naulita | 5025241021 |
| Via Hana Nurma Putri | 5025241048 |

Dosen pengampu: Fajar Baskoro, S.Kom., M.T.

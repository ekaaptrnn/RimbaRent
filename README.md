# RimbaRent - Camping & Outdoor Equipment Rental System

Aplikasi penyewaan alat camping dan perlengkapan kegiatan alam bebas berbasis **Laravel 11 (PHP 8.4)** dengan basis data **MySQL (XAMPP)**, antarmuka modern **Tailwind CSS**, dan alur operasional end-to-end terintegrasi.

---

## 🏕️ Fitur Utama

- **Penyewaan Fleksibel & Kalkulasi Real-time**: Hitung otomatis tarif sewa, uang jaminan (deposit), opsi asuransi perlindungan pembatalan, serta ketersediaan stok tanpa double-booking (rumus overlap tanggal).
- **Cek Booking & Kartu Serah Terima Resmi**: Cek status sewa publik via kode booking (`RR-YYMMDD-XXXX`), cetak kartu handover resmi siap pakai dengan QR code dan checklist fisik.
- **Kebijakan Pembatalan Cerdas (3-Day Rule)**: Estimasi refund transparan (100% biaya sewa jika > 3 hari sebelum sewa dengan proteksi; 50% jika $\le 3$ hari; atau pengembalian uang deposit penuh).
- **Operasional Staff Lengkap**:
  - Serah terima pengambilan alat (`PICKED_UP`)
  - Serah terima pengembalian (`RETURNED`)
  - Form inspeksi fisik per item (OK/DAMAGED/LOST) dengan kalkulasi otomatis pemotongan denda dari deposit atau tagihan kekurangan ganti rugi.
  - Review pembatalan sewa (Approve / Reject).
  - Manajemen katalog alat, tarif harian, stok fisik, dan kategori.
  - Manajemen artikel & tips edukasi mendaki (Leave No Trace).
  - Dashboard analitik KPI & laporan visual (Chart.js) untuk 7, 30, dan 90 hari.
- **Admin Kontrol & Keamanan**:
  - Manajemen pengguna dan hak akses (USER, STAFF, ADMIN).
  - Safeguard perlindungan: sistem mencegah demote atau penghapusan satu-satunya Admin di sistem.
  - Audit Trail aktivitas pelaksana operasional (`ActivityLog`).

---

## 🚀 Panduan Menjalankan Aplikasi di XAMPP

### 1. Prasyarat
- PHP 8.2 atau 8.4
- Composer 2.x
- XAMPP dengan Apache & MySQL berjalan

### 2. Konfigurasi Database
1. Buka **XAMPP Control Panel**, lalu klik **Start** pada modul **MySQL** dan **Apache**.
2. Pastikan file `.env` di direktori proyek memiliki konfigurasi database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=rimbarent
   DB_USERNAME=root
   DB_PASSWORD=
   ```

### 3. Migrasi & Seeding Data Awal
Jalankan perintah berikut di terminal:
```bash
php artisan migrate:fresh --seed
```
*Seeder akan otomatis membuat database `rimbarent`, tabel relasional, 4 akun demo, 6 kategori, 14 perlengkapan camping, 3 paket siap pakai, 4 artikel edukasi, dan 7 transaksi uji coba berbagai status.*

### 4. Jalankan Server Pengembangan
```bash
php artisan serve
```
Akses aplikasi melalui peramban web di: `http://127.0.0.1:8000`

---

## 🔑 Akun Demo Pengujian

Tersedia tombol **1-Klik Autofill Kredensial** di halaman login (`/login`):

| Peran (Role) | Email | Password |
| :--- | :--- | :--- |
| **ADMIN** | `admin@demo.test` | `Admin#2026` |
| **STAFF** | `staff@demo.test` | `Staff#2026` |
| **USER** | `user@demo.test` | `User#2026` |
| **USER 2** | `budi@demo.test` | `User#2026` |

---

## 🧪 Pengujian Otomatis (Stock Availability Test)

Untuk memverifikasi rumus overlap stok dan pelepasan unit saat reservasi dibatalkan:
```bash
php artisan test --filter=StockBookingTest
```

---

## 📖 Dokumentasi Lengkap
- [Dokumentasi Arsitektur & ERD](docs/dokumentasi.md)
- [Log Penggunaan AI](docs/ai-usage-log.md)

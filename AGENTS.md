# AGENTS.md - RimbaRent

## Ringkasan
Web full-stack persewaan alat camping dengan 3 peran: USER, STAFF, ADMIN.
Framework: Laravel (PHP 8.4) + Blade + Tailwind CSS + MySQL (XAMPP / phpMyAdmin).
Bahasa antarmuka: Indonesia. Bahasa kode, nama variabel, dan komentar teknis: Inggris.
Deadline akademik 8 Des 2026. Prioritas: STABIL > lengkap > cantik. Jangan overengineering.

## Stack
- Laravel (PHP 8.4) + Blade Templates
- Tailwind CSS (Forest Green #2F5D3A, Cream #F5F1E8, Orange Accent #E07A2F)
- Database: MySQL (XAMPP / phpMyAdmin)
- Autentikasi: Laravel Session Auth (Bcrypt hash cost 10)
- Validasi: Laravel FormRequest / Validator
- Grafik: Chart.js / Blade SVG
- QR Code: SVG / Base64 Generator

## Perintah
- `php artisan serve` | `php artisan test`
- `php artisan migrate` | `php artisan db:seed` | `php artisan migrate:fresh --seed`
- Setiap perubahan selesai: pastikan tidak ada error runtime.

## Struktur
app/Http/Controllers/Public/     halaman publik (Katalog, Paket, Artikel, Kontak, Reservasi, Cek Booking)
app/Http/Controllers/Auth/       login, register
app/Http/Controllers/User/       area user (/profil/*)
app/Http/Controllers/Staff/      panel staff (/staff/*)
app/Http/Controllers/Admin/      panel admin (/admin/*)
app/Services/                    LOGIKA BISNIS (StockService, BookingService, CancelService, InspectionService, ReportService)
app/Models/                      User, Category, Equipment, Package, PackageItem, Booking, BookingItem, CancelRequest, Article, ActivityLog
app/Http/Middleware/             RoleMiddleware, EnsureUserRole
resources/views/                 Blade templates (layouts, public, auth, user, staff, admin, components)
database/migrations/             Migrasi tabel MySQL
database/seeders/                Seeder data demo lengkap
docs/                            dokumentasi, diagram, ai-usage-log.md

## Aturan Bisnis (SUMBER KEBENARAN)

### Stok per rentang tanggal
Stok terpakai pada rentang [start, end] = SUM(qty) BookingItem dari Booking yang overlap:
  booking.start_date <= req.end AND booking.end_date >= req.start
Status yang MENAHAN stok: CONFIRMED, PICKED_UP, dan PENDING_PAYMENT yang expires_at > sekarang.
Status yang TIDAK menahan: RETURNED, COMPLETED, CANCELLED, EXPIRED.
tersedia = Equipment.total_stock - stok terpakai. Valid jika tersedia >= qty diminta.
Wajib dicek ulang di server DALAM transaksi database (DB::transaction & lockForUpdate) saat membuat booking.
Sewa paket: pecah menjadi item komponen (qty komponen x packageQty) untuk cek stok.

### Siklus status Booking
PENDING_PAYMENT -> CONFIRMED (bayar dummy) -> PICKED_UP -> RETURNED -> COMPLETED
PENDING_PAYMENT -> EXPIRED (lewat expires_at, default 1 jam)
CONFIRMED -> CANCELLED (hanya lewat CancelRequest APPROVED oleh staff/admin)
Transisi di luar daftar ini ditolak oleh service.

### Harga
subtotal = sum(unit_price x qty x days) (atau package_rate x package_qty x days)
days = (end_date - start_date) + 1 (inklusif)
protection_fee = 10% subtotal jika protection aktif
total_price = subtotal + deposit + protection_fee

### Pembatalan dan refund (dicatat saja, bukan transfer nyata)
- Hanya booking CONFIRMED milik user yang bisa diajukan pembatalan (form alasan wajib min 10 karakter).
- Status CancelRequest: PENDING -> APPROVED atau REJECTED.
- APPROVED: Booking jadi CANCELLED, stok otomatis lepas (karena status tidak menahan), payment_status REFUNDED/PARTIAL_REFUND, refund_amount tercatat, ActivityLog dibuat.
- REJECTED: Booking tetap CONFIRMED, admin_note wajib diisi.
- Hitung refund:
  - protection = true dan batal > 3 hari sebelum start_date: refund 100% total_price
  - protection = true dan batal <= 3 hari: refund 50% total_price
  - protection = false: hanya deposit dikembalikan (refund = deposit)

### Inspeksi pengembalian (kerusakan / kehilangan)
- Staff menandai tiap BookingItem: OK, DAMAGED, atau LOST.
- fine_amount per item: DAMAGED = nilai input staff (default 10% x replacement_price x qty), LOST = 100% x replacement_price x qty.
- Booking.fine_total = sum(fine_amount). Booking jadi COMPLETED.
- Deposit dikembalikan = max(0, deposit - fine_total). Jika fine_total > deposit, tampilkan "kekurangan yang harus dibayar user".
- User wajib melihat rincian denda di detail booking.

### Pembayaran
Sandbox/dummy: tombol "Bayar (Simulasi)" mengubah payment_status ke PAID dan status ke CONFIRMED. Tidak ada gateway asli.

### Cek booking publik
Input kode booking + (email ATAU telepon) harus cocok dengan data booking. Jika tidak cocok: pesan generik "Data tidak ditemukan". Hanya booking CONFIRMED/PICKED_UP yang menampilkan kartu pengambilan dengan QR dan checklist serah terima (daftar item + qty).

## Hak Akses
| Area | Guest | USER | STAFF | ADMIN |
| publik, cek booking | ya | ya | ya | ya |
| /profil/* | tidak | ya | tidak | tidak |
| /staff/* | tidak | tidak | ya | ya |
| /admin/* | tidak | tidak | tidak | ya |
User hanya boleh mengakses booking miliknya.

## Akun Demo (di-seed, jangan diubah)
admin@demo.test / Admin#2026
staff@demo.test / Staff#2026
user@demo.test / User#2026
budi@demo.test / User#2026

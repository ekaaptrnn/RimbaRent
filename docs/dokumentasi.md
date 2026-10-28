# Dokumentasi Sistem RimbaRent - Camping & Outdoor Equipment Rental

Aplikasi web rental alat camping dan perlengkapan kegiatan luar ruang (outdoor) berbasis **Laravel 11 (PHP 8.4)** dengan basis data **MySQL**, antarmuka responsif **Tailwind CSS**, dan alur operasional end-to-end lengkap untuk 3 peran: **USER**, **STAFF**, dan **ADMIN**.

---

## 1. Arsitektur & Teknologi

| Komponen | Spesifikasi / Pilihan | Keterangan |
| :--- | :--- | :--- |
| **Backend Framework** | Laravel 11.x (PHP 8.4) | Arsitektur MVC + Service Layer |
| **Database** | MySQL (XAMPP / Port 3306) | Engine InnoDB, Strict FK constraints |
| **Frontend Styling** | Tailwind CSS CDN + Google Fonts | Nuansa Forest Green (`#2F5D3A`), Cream (`#F5F1E8`), Orange Accent (`#E07A2F`) |
| **Icons & Visuals** | Heroicons SVG + Unsplash Outdoor CDN | Responsif mobile-first hingga 360px |
| **Charts & Analytics** | Chart.js | Visualisasi tren sewa & utilisasi alat |
| **Keamanan & Validasi** | Role-based Middleware (`role:USER`, `role:STAFF,ADMIN`, `role:ADMIN`) | Password hashing bcrypt, CSRF protection, pencegahan demote satu-satunya Admin |

---

## 2. Akun Demo & Kredensial Pengujian

| Role | Email | Password | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **ADMIN** | `admin@demo.test` | `Admin#2026` | Kelola akun & role pengguna, log aktivitas audit trail, seluruh menu staff & laporan |
| **STAFF** | `staff@demo.test` | `Staff#2026` | Dashboard operasional, serah terima pickup/return, approval pembatalan, inspeksi denda alat, katalog alat, artikel |
| **USER** | `user@demo.test` | `User#2026` | Booking alat, riwayat sewa, print kartu sewa & QR pickup, ajukan pembatalan |
| **USER 2** | `budi@demo.test` | `User#2026` | Akun pemesan alternatif untuk uji bentrok stok & riwayat mandiri |

> [!NOTE]
> Pada halaman login (`/login`), tersedia tombol **1-Klik Autofill Kredensial Demo** untuk login cepat tanpa perlu mengetik manual.

---

## 3. Entity-Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : places
    USERS ||--o{ ARTICLES : writes
    USERS ||--o{ ACTIVITY_LOGS : performs
    CATEGORIES ||--o{ EQUIPMENT : categorizes
    PACKAGES ||--o{ PACKAGE_ITEMS : bundles
    EQUIPMENT ||--o{ PACKAGE_ITEMS : includes
    PACKAGES ||--o{ BOOKINGS : applied_in
    BOOKINGS ||--o{ BOOKING_ITEMS : contains
    EQUIPMENT ||--o{ BOOKING_ITEMS : leased_as
    BOOKINGS ||--o{ CANCEL_REQUESTS : requests

    USERS {
        bigint id PK
        string name
        string email UK
        string phone
        string password
        enum role "USER, STAFF, ADMIN"
        datetime created_at
    }

    CATEGORIES {
        string id PK
        string name UK
    }

    EQUIPMENT {
        string id PK
        string category_id FK
        string name
        text description
        string image_url
        int total_stock
        int daily_rate
        int deposit
        int replacement_price
        boolean is_active
    }

    PACKAGES {
        string id PK
        string name
        string slug UK
        string tag
        text description
        int package_price
        int deposit
        int max_capacity
        boolean is_active
    }

    BOOKINGS {
        string id PK
        string code UK "RR-YYMMDD-XXXX"
        bigint user_id FK "nullable for guest"
        string package_id FK "nullable"
        string contact_name
        string contact_phone
        string contact_email
        date start_date
        date end_date
        enum status "PENDING_PAYMENT, CONFIRMED, PICKED_UP, RETURNED, COMPLETED, CANCELLED, EXPIRED"
        enum payment_status "UNPAID, PAID, REFUNDED, PARTIAL_REFUND"
        int subtotal
        int deposit
        int fine_total
        int total_price
        boolean has_cancellation_protection
        datetime expires_at
        datetime paid_at
        datetime picked_up_at
        datetime returned_at
    }

    BOOKING_ITEMS {
        bigint id PK
        string booking_id FK
        string equipment_id FK
        int qty
        int daily_price
        int subtotal
        enum condition "OK, DAMAGED, LOST"
        int fine_amount
        string note
    }

    CANCEL_REQUESTS {
        string id PK
        string booking_id FK
        text reason
        int refund_amount
        enum status "PENDING, APPROVED, REJECTED"
        text admin_note
        datetime decided_at
    }

    ARTICLES {
        string id PK
        string title
        string slug UK
        text excerpt
        longtext content
        bigint author_id FK
        datetime published_at
    }

    ACTIVITY_LOGS {
        string id PK
        bigint actor_id FK
        string action
        string entity
        string entity_id
        text detail
        datetime created_at
    }
```

---

## 4. Aturan Bisnis Utama (Core Business Logic)

### A. Rumus Overlap Ketersediaan Stok
Unit alat camping terhitung berkurang (tertahan) jika terdapat reservasi dengan irisan tanggal:
$$\text{start\_date} \le \text{req.end\_date} \quad \text{AND} \quad \text{end\_date} \ge \text{req.start\_date}$$
Status yang menahan stok:
- `CONFIRMED`
- `PICKED_UP`
- `PENDING_PAYMENT` (hanya jika `expires_at > now`)

Status yang **melepaskan stok**: `CANCELLED`, `EXPIRED`, `RETURNED`, `COMPLETED`.

### B. Aturan Pembatalan & Pengembalian Dana (Refund)
Estimasi pengembalian dana dihitung otomatis berdasarkan tanggal mulai sewa:
1. **Perlindungan Pembatalan Aktif (`has_cancellation_protection = true`)**:
   - Dibatalkan $> 3$ hari sebelum `start_date`: Refund **100% total biaya sewa + 100% uang jaminan (deposit)**.
   - Dibatalkan $\le 3$ hari sebelum `start_date`: Refund **50% biaya sewa + 100% uang jaminan (deposit)**.
2. **Tanpa Perlindungan Pembatalan (`has_cancellation_protection = false`)**:
   - Biaya sewa hangus (0%). Hanya uang jaminan (deposit) yang dikembalikan 100%.

### C. Alur Serah Terima & Inspeksi Pengembalian Alat
```mermaid
flowchart TD
    A["Booking CONFIRMED"] -->|Tamu datang ke outlet & tunjukkan QR| B["Staff Mark as PICKED_UP"]
    B -->|Penyewaan selesai, alat dikembalikan| C["Staff Mark as RETURNED"]
    C --> D["Staff Buka Antrean Inspeksi (/staff/inspeksi/show)"]
    D --> E{"Pengecekan Fisik Per Item"}
    E -->|Kondisi OK| F["Denda = Rp 0"]
    E -->|Kondisi DAMAGED| G["Staff input estimasi biaya reparasi/cuci"]
    E -->|Kondisi LOST| H["Denda = 100% Replacement Price × Qty"]
    F & G & H --> I["Total Denda Dikalkulasi Live"]
    I --> J{"Total Denda <= Deposit?"}
    J -->|Ya| K["Sisa Deposit Dikembalikan ke Pemesan"]
    J -->|Tidak| L["Deposit Habis + Tagih Kekurangan Denda"]
    K & L --> M["Booking beralih ke Status COMPLETED"]
```

---

## 5. Ringkasan Endpoint & Antarmuka

| URL | Peran | Deskripsi |
| :--- | :--- | :--- |
| `/` | Publik | Beranda utama, hero sewa, keunggulan, paket populer, preview artikel |
| `/katalog` | Publik | Pencarian alat, filter kategori & tanggal ketersediaan |
| `/katalog/{id}` | Publik | Detail alat, spesifikasi, cek kalender ketersediaan |
| `/paket` | Publik | Daftar paket hemat camping (Rinjani, Bromo, Family) |
| `/reservasi` | Publik & Tamu | Form booking cerdas dengan live price estimation & simulasi pembayaran dummy |
| `/cek-booking` | Publik | Cek status reservasi publik berdasarkan kode `RR-YYMMDD-XXXX` |
| `/cek-booking/{code}` | Publik | Cetak kartu serah terima resmi (printable card) lengkap dengan QR Code |
| `/artikel` & `/artikel/{slug}` | Publik | Panduan mendaki & tips perawatan alat outdoor |
| `/kontak` | Publik | Lokasi outlet, jam operasional, peta, kontak WhatsApp |
| `/login` & `/register` | Auth | Autentikasi dengan autofill kredensial 1-klik |
| `/profil` | USER | Kelola profil nama/kontak & ubah kata sandi |
| `/profil/riwayat` | USER | Daftar transaksi sewa aktif & selesai |
| `/profil/booking/{code}` | USER | Detail transaksi lengkap & modal ajukan pembatalan sewa |
| `/staff` | STAFF, ADMIN | Dashboard operasional: 4 metrik KPI & 10 transaksi terbaru |
| `/staff/transaksi` | STAFF, ADMIN | Manajemen seluruh order, proses serah terima `PICKED_UP` & `RETURNED` |
| `/staff/pembatalan` | STAFF, ADMIN | Review permintaan pembatalan dengan tombol Approve/Reject |
| `/staff/inspeksi` | STAFF, ADMIN | Antrean barang masuk & form inspeksi pengembalian fisik |
| `/staff/alat` | STAFF, ADMIN | CRUD master alat camping, stok, tarif & kategori |
| `/staff/artikel` | STAFF, ADMIN | CRUD artikel panduan outdoor |
| `/staff/laporan` | STAFF, ADMIN | Laporan tren sewa, rasio pembatalan, dan chart utilisasi alat |
| `/admin/pengguna` | ADMIN | Kelola user, ubah role, safeguard satu-satunya admin |
| `/admin/log` | ADMIN | Audit trail aktivitas pelaksana operasional sistem |

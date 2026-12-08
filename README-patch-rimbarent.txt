RIMBARENT - PENDING FEATURES PATCH

PENTING: Jangan jalankan installer lama lagi. Installer revisi ini melakukan staging seluruh perubahan di memori terlebih dahulu. File proyek baru ditulis setelah semua operasi penggantian berhasil diproses.

LANGKAH 1 - PULIHKAN PERCOBAAN INSTALLER SEBELUMNYA
1. Ekstrak file restore-rimbarent-partial-install.ps1 ke folder utama rimbarenttes-test (sejajar dengan artisan).
2. Buka PowerShell di folder itu.
3. Jalankan:
   powershell -ExecutionPolicy Bypass -File .\restore-rimbarent-partial-install.ps1
4. Script akan mencari backup terbaru yang memuat kelima file lama yang tersentuh, memulihkannya, lalu menghapus 12 file baru yang dibuat oleh installer yang gagal.
5. Folder .rimbarent-backup-* sengaja tidak dihapus.

LANGKAH 2 - PASANG INSTALLER REVISI
1. Salin install-rimbarent-pending-features.ps1 dari paket ini ke folder utama rimbarenttes-test.
2. Ganti file installer lama saat diminta.
3. Jalankan:
   powershell -ExecutionPolicy Bypass -File .\install-rimbarent-pending-features.ps1
4. Jika ada marker yang tidak cocok, script akan berhenti sebelum menulis perubahan ke file proyek.
5. Jika muncul 'Patch RimbaRent berhasil dipasang', lanjut ke langkah 3.

LANGKAH 3 - MIGRASI DAN CEK
Jalankan dari folder rimbarenttes-test:
   php artisan storage:link
   php artisan migrate
   php artisan route:list --path=staff
   php artisan test

Jangan gunakan migrate:fresh karena dapat menghapus seluruh data database.
Pastikan file .env di rimbarenttes-test memakai database terpisah dari proyek asli.

CATATAN
- Installer membuat folder backup .rimbarent-backup-YYYYMMDD-HHMMSS sebelum menulis file.
- Pembayaran adalah verifikasi manual berbasis unggahan bukti, bukan payment gateway.
- Invoice menggunakan halaman print browser untuk disimpan sebagai PDF.
- Ekspor laporan dibuat sebagai CSV yang bisa dibuka di Excel.
- Installer belum melakukan push GitHub. Uji lokal dahulu sebelum commit/push.

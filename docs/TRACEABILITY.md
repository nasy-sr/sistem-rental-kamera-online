# Matriks Keterlacakan (Traceability Matrix) – SKPL FNC01

| Kode | Kebutuhan Fungsional / Non-Fungsional | Implementasi Utama | Pengujian Otomatis | Status |
| :--- | :--- | :--- | :--- | :---: |
| **KF01** | Registrasi, Login, Verifikasi Email, Profil, Blokir, RBAC, Idle Timeout 10 Menit, Perubahan Data Kritis | `AuthController`, `ProfilController`, `IdleTimeout`, `RoleMiddleware`, `TB01`, `TB16` | `AuthKf01Test` | ☑ |
| **KF02** | Katalog Produk, Direktori Kategori/Subkategori, Pencarian, Filter, Detail Produk, Mode Teks | `KatalogController`, `KatalogSeeder` (30 produk, 60 unit), `TB02`–`TB06` | `KatalogKf02Test` | ☑ |
| **KF03** | Kalender Interaktif, Cek Ketersediaan Real-Time, Anti Double Booking (`lockForUpdate`) | `KetersediaanService`, `KetersediaanController`, `TB06`–`TB08` | `KetersediaanKf03Test` | ☑ |
| **KF04** | Keranjang Sewa, Checkout, Hold 60 Menit, Pembatalan Pesanan & Pelepasan Stok | `KeranjangController`, `PesananController`, `LepaskanHoldKedaluwarsa` | `PemesananKf04Test`, `FinalisasiHoldTest` | ☑ |
| **KF05** | Pembayaran Simulator (VA/QRIS/Transfer), Verifikasi Admin, Pencatatan Jaminan & Serah Terima di Toko | `PembayaranController`, `AdminTransaksiController`, `TB09`, `TB10` | `PembayaranKf05Test` | ☑ |
| **KF06** | Pengembalian Alat, Inspeksi Kondisi, Perhitungan Denda Keterlambatan & Kerusakan, Potong Deposit, Pelunasan | `AdminPengembalianController`, `TB11`–`TB13` | `PengembalianKf06Test` | ☑ |
| **KF07** | Dashboard Admin, Kelola Katalog & Inventaris, Manajemen Pengguna & Approval, Pengaturan Sistem, Export CSV | `AdminDashboardController`, `AdminKatalogController`, `AdminPenggunaController`, `AdminPengaturanController`, `TB14` | `AdminKf07Test`, `KatalogKf02Test` | ☑ |
| **KF08** | Pengumuman, FAQ, Bantuan CS WhatsApp 24 Jam, Jejak Log Aktivitas Audit | `BantuanController`, `AdminKontenController`, `AuditService`, `TB15`, `TB17`, `TB18` | `KontenAuditKf08Test` | ☑ |
| **KN01–KN17** | Keamanan (bcrypt, CSRF, RBAC, Idle Timeout), Integritas Transaksi (`DB::transaction` + `lockForUpdate`), Responsif (Tailwind), Mode Teks, CI | Docker + Laravel 11 + MySQL 8 + GitHub Actions CI | Seluruh Feature Test (`php artisan test`) | ☑ |

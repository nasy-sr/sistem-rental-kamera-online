# Asumsi & Penyesuaian terhadap SKPL (FNC01)

## A. Penyesuaian terhadap SKPL
1. **Terminologi Rental:** Istilah *toko online / beli / belanja / shopping cart / pengiriman / pengiklan* ditafsirkan sebagai *sistem rental kamera / sewa / keranjang sewa / pengambilan di toko / penyewa*. Tidak ada fitur pengiriman kurir; barang diambil di toko.
2. **Hashing Password (Deviasi MD5):** Menggunakan **bcrypt/argon2** bawaan Laravel (bukan MD5 yang tidak aman). Aturan format (minimal 6 karakter huruf + angka) tetap dipenuhi.
3. **Alur Pembayaran Online:** Sistem tidak memproses uang secara langsung; pembayaran diteruskan ke antarmuka `PaymentGateway` eksternal (`simulator` default + `midtrans` sandbox opsional) dengan *callback/webhook*.
4. **Pembatasan Hak Akses:** Diimplementasikan melalui RBAC (Penyewa & Admin) dan fitur blokir akun tanpa atribut jenis kelamin/hobi.
5. **Lingkungan Deployment:** Aplikasi dikontainerkan menggunakan Docker (Apache + PHP 8.2 + MySQL 8) agar portabel.
6. **Operasional Paralel:** Ditafsirkan sebagai dukungan banyak pengguna bersamaan (*concurrency*) dengan pencegahan *double booking*.
7. **Skalabilitas (KN10):** Dipenuhi secara arsitektural (indeks DB, *pagination*, *queue*, penyimpanan terpisah).
8. **Mekanisme Deposit:** Pembayaran online hanya biaya sewa; deposit dan jaminan fisik (KTP asli / Paspor / Motor) ditahan *on-site* di toko.

## B. Nilai Konfigurasi Default (tabel `pengaturan`)
- Waktu *hold* pembayaran: 60 menit
- Durasi sewa maksimum: 14 hari
- Jam operasional toko: 08:00 – 20:00 WITA
- Tarif denda keterlambatan: 150% dari harga sewa harian/hari
- Grace period keterlambatan: 2 jam
- Idle timeout sesi: 10 menit

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // TB01: pengguna (KF01, KN12, KN15)
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('no_hp', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->enum('role', ['penyewa', 'admin'])->default('penyewa')->index();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif')->index();
            $table->text('alasan_blokir')->nullable();
            $table->string('google_id')->nullable()->unique();
            $table->rememberToken();
            $table->timestamps();
        });

        // TB02: kategori (KF02, KF07.b)
        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('kategori')->nullOnDelete();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        // TB03: merek (KF02, KF07.b)
        Schema::create('merek', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        // TB04: produk (KF02, KF07.b)
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategori')->cascadeOnDelete();
            $table->foreignId('merek_id')->constrained('merek')->cascadeOnDelete();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->string('tipe')->nullable();
            $table->unsignedBigInteger('harga_sewa_per_hari');
            $table->unsignedBigInteger('deposit');
            $table->text('spesifikasi')->nullable();
            $table->text('kelengkapan_paket')->nullable();
            $table->boolean('aktif')->default(true)->index();
            $table->timestamps();

            $table->index(['kategori_id', 'merek_id', 'harga_sewa_per_hari']);
        });

        // TB05: produk_gambar (KF02)
        Schema::create('produk_gambar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->string('path');
            $table->boolean('utama')->default(false);
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });

        // TB06: unit_alat (KF03, KF07.b)
        Schema::create('unit_alat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->string('kode_unit')->unique();
            $table->string('nomor_seri')->nullable()->unique();
            $table->string('kondisi')->default('baik');
            $table->enum('status', ['tersedia', 'disewa', 'perawatan', 'rusak'])->default('tersedia')->index();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // TB07: pesanan (KF03, KF04, KF05, KF06)
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking')->unique();
            $table->foreignId('pengguna_id')->constrained('pengguna')->cascadeOnDelete();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->unsignedInteger('durasi_hari');
            $table->dateTime('jadwal_ambil');
            $table->dateTime('jadwal_kembali');
            $table->unsignedBigInteger('total_biaya_sewa');
            $table->unsignedBigInteger('total_deposit');
            $table->enum('status', [
                'menunggu_pembayaran',
                'dibayar',
                'terverifikasi',
                'diambil',
                'dikembalikan',
                'selesai',
                'dibatalkan',
                'kedaluwarsa',
            ])->default('menunggu_pembayaran')->index();
            $table->timestamp('hold_berakhir_pada')->nullable()->index();
            $table->text('catatan_pembatalan')->nullable();
            $table->timestamps();

            $table->index(['tanggal_mulai', 'tanggal_selesai']);
        });

        // TB08: pesanan_item (KF03, KF04)
        Schema::create('pesanan_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->foreignId('unit_alat_id')->nullable()->constrained('unit_alat')->nullOnDelete();
            $table->unsignedInteger('jumlah')->default(1);
            $table->unsignedBigInteger('harga_sewa_per_hari');
            $table->unsignedBigInteger('deposit_per_unit');
            $table->unsignedBigInteger('subtotal_sewa');
            $table->unsignedBigInteger('subtotal_deposit');
            $table->timestamps();
        });

        // TB09: pembayaran (KF05)
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            $table->string('driver')->default('simulator');
            $table->string('metode');
            $table->string('kode_bayar')->nullable()->index();
            $table->unsignedBigInteger('nominal');
            $table->enum('status', ['menunggu', 'berhasil', 'gagal', 'kedaluwarsa'])->default('menunggu')->index();
            $table->timestamp('dibayar_pada')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamp('diverifikasi_pada')->nullable();
            $table->json('payload_gateway')->nullable();
            $table->timestamps();
        });

        // TB10: jaminan (KF05.e-f)
        Schema::create('jaminan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->unique()->constrained('pesanan')->cascadeOnDelete();
            $table->enum('jenis', ['KTP', 'Paspor', 'Motor']);
            $table->string('detail_identitas');
            $table->unsignedBigInteger('deposit_ditahan');
            $table->string('metode_deposit')->default('tunai');
            $table->string('foto_path')->nullable();
            $table->text('catatan')->nullable();
            $table->foreignId('dicatat_oleh')->constrained('pengguna')->cascadeOnDelete();
            $table->timestamp('waktu_serah')->useCurrent();
            $table->enum('status_pengembalian', ['ditahan', 'dikembalikan'])->default('ditahan');
            $table->foreignId('dikembalikan_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamp('waktu_kembali')->nullable();
            $table->timestamps();
        });

        // TB11: pengembalian (KF06)
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->unique()->constrained('pesanan')->cascadeOnDelete();
            $table->dateTime('waktu_dikembalikan');
            $table->unsignedInteger('hari_terlambat')->default(0);
            $table->foreignId('diproses_oleh')->constrained('pengguna')->cascadeOnDelete();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // TB12: inspeksi_item (KF06.a)
        Schema::create('inspeksi_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengembalian_id')->constrained('pengembalian')->cascadeOnDelete();
            $table->foreignId('pesanan_item_id')->constrained('pesanan_item')->cascadeOnDelete();
            $table->enum('kondisi', ['baik', 'lecet_ringan', 'rusak_sedang', 'rusak_berat', 'hilang'])->default('baik');
            $table->boolean('kelengkapan_terpenuhi')->default(true);
            $table->unsignedBigInteger('nominal_klaim')->default(0);
            $table->text('catatan')->nullable();
            $table->string('foto_path')->nullable();
            $table->timestamps();
        });

        // TB13: denda (KF06.b-h)
        Schema::create('denda', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->unique()->constrained('pesanan')->cascadeOnDelete();
            $table->unsignedBigInteger('denda_keterlambatan')->default(0);
            $table->unsignedBigInteger('denda_kerusakan')->default(0);
            $table->unsignedBigInteger('keringanan')->default(0);
            $table->text('alasan_keringanan')->nullable();
            $table->unsignedBigInteger('total_denda')->default(0);
            $table->unsignedBigInteger('potong_deposit')->default(0);
            $table->unsignedBigInteger('sisa_deposit_dikembalikan')->default(0);
            $table->unsignedBigInteger('kekurangan_tagihan')->default(0);
            $table->enum('status', ['belum_lunas', 'lunas'])->default('lunas');
            $table->timestamps();
        });

        // TB14: pengaturan (KF07.f)
        Schema::create('pengaturan', function (Blueprint $table) {
            $table->id();
            $table->string('kunci')->unique();
            $table->text('nilai')->nullable();
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        // TB15: log_aktivitas (KF08.e)
        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->string('aksi')->index();
            $table->string('entitas')->nullable();
            $table->unsignedBigInteger('entitas_id')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->json('nilai_sebelum')->nullable();
            $table->json('nilai_sesudah')->nullable();
            $table->timestamps();
        });

        // TB16: permintaan_perubahan_data (KF01.g)
        Schema::create('permintaan_perubahan_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->constrained('pengguna')->cascadeOnDelete();
            $table->string('field');
            $table->text('nilai_lama')->nullable();
            $table->text('nilai_baru');
            $table->text('alasan')->nullable();
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu')->index();
            $table->foreignId('diproses_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamp('diproses_pada')->nullable();
            $table->timestamps();
        });

        // TB17: pengumuman (KF08.h)
        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('isi');
            $table->boolean('aktif')->default(true)->index();
            $table->timestamps();
        });

        // TB18: faq (KF08.i)
        Schema::create('faq', function (Blueprint $table) {
            $table->id();
            $table->string('pertanyaan');
            $table->text('jawaban');
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faq');
        Schema::dropIfExists('pengumuman');
        Schema::dropIfExists('permintaan_perubahan_data');
        Schema::dropIfExists('log_aktivitas');
        Schema::dropIfExists('pengaturan');
        Schema::dropIfExists('denda');
        Schema::dropIfExists('inspeksi_item');
        Schema::dropIfExists('pengembalian');
        Schema::dropIfExists('jaminan');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('pesanan_item');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('unit_alat');
        Schema::dropIfExists('produk_gambar');
        Schema::dropIfExists('produk');
        Schema::dropIfExists('merek');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('pengguna');
    }
};

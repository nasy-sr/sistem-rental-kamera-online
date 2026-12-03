<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Merek;
use App\Models\Produk;
use App\Models\ProdukGambar;
use App\Models\UnitAlat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class KatalogSeeder extends Seeder
{
    public function run(): void
    {
        $imgDir = public_path('images/produk');
        File::ensureDirectoryExists($imgDir);

        $kategoriList = [
            'Kamera' => ['Mirrorless', 'DSLR'],
            'Lensa' => ['Lensa Prime', 'Lensa Zoom'],
            'Drone' => ['Drone Lipat'],
            'Tripod' => ['Tripod Video'],
            'Lighting' => ['LED Studio'],
            'Aksesori' => ['Audio & Gimbal'],
        ];

        $katMap = [];
        foreach ($kategoriList as $induk => $subs) {
            $parent = Kategori::updateOrCreate(
                ['slug' => Str::slug($induk)],
                ['nama' => $induk, 'deskripsi' => "Koleksi {$induk} profesional untuk disewa."]
            );
            $katMap[$induk] = $parent->id;
            foreach ($subs as $sub) {
                $child = Kategori::updateOrCreate(
                    ['slug' => Str::slug($sub)],
                    ['parent_id' => $parent->id, 'nama' => $sub, 'deskripsi' => "Subkategori {$sub}."]
                );
                $katMap[$sub] = $child->id;
            }
        }

        $merekNames = ['Sony', 'Canon', 'Nikon', 'Fujifilm', 'DJI', 'Godox', 'Manfrotto', 'Rode'];
        $merekMap = [];
        foreach ($merekNames as $m) {
            $merek = Merek::updateOrCreate(['slug' => Str::slug($m)], ['nama' => $m]);
            $merekMap[$m] = $merek->id;
        }

        $produkData = [
            ['Mirrorless', 'Sony', 'Sony Alpha A7 IV', 'Full-Frame Mirrorless', 350000, 1000000, '33MP Full-Frame, 4K 60p, 10-bit 4:2:2, IBIS 5-axis', 'Body A7 IV, 2 Baterai NP-FZ100, Charger, Strap, Tas'],
            ['Mirrorless', 'Canon', 'Canon EOS R6 Mark II', 'Full-Frame Mirrorless', 340000, 1000000, '24.2MP Full-Frame, 40fps, 4K 60p Oversampled', 'Body R6 II, 2 Baterai LP-E6NH, Charger, Strap, Tas'],
            ['Mirrorless', 'Fujifilm', 'Fujifilm X-T5', 'APS-C Mirrorless', 250000, 750000, '40.2MP APS-C X-Trans 5, 6.2K 30p, Film Simulation', 'Body X-T5, 2 Baterai NP-W235, Charger, Tas'],
            ['DSLR', 'Nikon', 'Nikon D750', 'Full-Frame DSLR', 200000, 600000, '24.3MP Full-Frame, Dual SD Slot, Layar Tilting', 'Body D750, 2 Baterai EN-EL15, Charger, Tas'],
            ['Mirrorless', 'Sony', 'Sony FX30 Cinema Line', 'APS-C Cinema', 300000, 900000, 'Super 35 4K 120p, S-Log3, Dual Base ISO', 'Body FX30, 2 Baterai, Cage, Tas'],
            ['Lensa Zoom', 'Sony', 'Sony FE 24-70mm f/2.8 GM II', 'Standard Zoom', 220000, 700000, 'Mount E, Aperture f/2.8 konstan, 695g', 'Lensa, Lens Hood, Tutup Depan/Belakang, Pouch'],
            ['Lensa Prime', 'Sony', 'Sony FE 85mm f/1.4 GM', 'Portrait Prime', 180000, 500000, 'Mount E, Bokeh 11-blade, Fokus cepat', 'Lensa, Lens Hood, Filter UV, Pouch'],
            ['Lensa Zoom', 'Canon', 'Canon RF 70-200mm f/2.8L IS', 'Telephoto Zoom', 250000, 800000, 'Mount RF, Stabilizer 5-stop, Weather Sealed', 'Lensa, Tripod Collar, Hood, Case'],
            ['Lensa Prime', 'Fujifilm', 'Fujifilm XF 35mm f/1.4 R', 'Standard Prime', 100000, 300000, 'Mount X, Bukaan f/1.4, Ringan 187g', 'Lensa, Hood Kotak, Pouch'],
            ['Lensa Zoom', 'Nikon', 'Nikon AF-S 24-70mm f/2.8E VR', 'Standard Zoom', 175000, 500000, 'Mount F, Vibration Reduction, Nano Crystal Coat', 'Lensa, Hood, Pouch'],
            ['Drone Lipat', 'DJI', 'DJI Mavic 3 Pro', 'Triple-Camera Drone', 650000, 1500000, 'Hasselblad 4/3 CMOS, 5.1K 50p, Terbang 43 menit', 'Drone, RC Pro, 3 Baterai, Charging Hub, Tas'],
            ['Drone Lipat', 'DJI', 'DJI Mini 4 Pro', 'Compact Drone', 350000, 1000000, 'Berat <249g, 4K 60p HDR, Vertical Shooting', 'Drone, RC 2, 3 Baterai, Hub, Tas'],
            ['Drone Lipat', 'DJI', 'DJI Air 3 Fly More', 'Dual-Camera Drone', 450000, 1200000, 'Wide & 3x Tele 48MP, 4K 60p, 46 menit terbang', 'Drone, RC 2, 3 Baterai, Tas'],
            ['Drone Lipat', 'DJI', 'DJI Avata 2 FPV', 'FPV Cinewhoop', 400000, 1000000, 'Sensor 1/1.3", 4K 60p Super-Wide, Goggles 3', 'Drone, Goggles 3, RC Motion 3, 2 Baterai'],
            ['Drone Lipat', 'DJI', 'DJI Mini 3', 'Entry Drone', 250000, 750000, '4K 30p HDR, True Vertical, 38 menit', 'Drone, RC-N1, 2 Baterai, Tas'],
            ['Tripod Video', 'Manfrotto', 'Manfrotto MVK500AM', 'Fluid Head Video', 100000, 250000, 'Beban maks 5kg, Tinggi maks 154cm, Aluminium', 'Tripod, Fluid Head, Quick Release Plate, Tas'],
            ['Tripod Video', 'Manfrotto', 'Manfrotto Befree Advanced', 'Travel Tripod', 75000, 200000, 'Beban maks 8kg, Ball Head, Lipat 40cm', 'Tripod, Ball Head, Tas'],
            ['Tripod', 'Manfrotto', 'Manfrotto 055XPRO3', 'Heavy Duty Photo', 90000, 250000, 'Kolom tengah 90 derajat, Beban maks 9kg', 'Tripod, Head 3-Way, Tas'],
            ['Tripod Video', 'Manfrotto', 'Manfrotto Monopod XPRO+', 'Video Monopod', 65000, 150000, 'FluidTech Base, Tinggi 180cm', 'Monopod, Fluid Head, Strap'],
            ['Tripod', 'Manfrotto', 'Manfrotto Pixi Evo 2', 'Mini Tripod', 30000, 100000, 'Ringkas untuk vlog & tabletop, Beban 2.5kg', 'Mini Tripod'],
            ['LED Studio', 'Godox', 'Godox SL150W III', 'COB LED 150W', 120000, 300000, 'Daylight 5600K, CRI 96+, Bowens Mount, Silent Mode', 'Unit Lampu, Reflektor, Kabel Power, Light Stand'],
            ['LED Studio', 'Godox', 'Godox VL300 II', 'COB LED 300W', 200000, 500000, '300W Daylight, V-Mount Support, App Control', 'Unit Lampu, Controller, Adaptor, Tas'],
            ['Lighting', 'Godox', 'Godox V1 Flash (Sony/Canon)', 'Round Head Flash', 85000, 200000, '76Ws, TTL & HSS 1/8000s, Baterai Li-ion', 'Flash V1, Baterai, Charger, Diffuser Dome'],
            ['LED Studio', 'Godox', 'Godox TL60 RGB Tube', 'RGB LED Tube', 95000, 250000, '2700K-6500K + Full RGB, Baterai Internal', 'Lampu Tube, Adaptor, Klip, Tas'],
            ['Lighting', 'Godox', 'Godox Octabox 95cm', 'Modifier Bowens', 45000, 100000, 'Diameter 95cm, Dual Diffuser + Honeycomb Grid', 'Octabox, Grid, Diffuser, Tas'],
            ['Audio & Gimbal', 'DJI', 'DJI RS 4 Pro Gimbal', '3-Axis Stabilizer', 220000, 600000, 'Payload 4.5kg, Native Vertical, Carbon Fiber', 'Gimbal, Grip, Tripod Mini, Kabel Kontrol, Case'],
            ['Audio & Gimbal', 'Rode', 'Rode Wireless PRO', 'Dual Wireless Mic', 150000, 400000, '32-bit Float Internal Recording, Timecode, 260m', '2 TX, 1 RX, Charging Case, 2 Lavalier, Kabel'],
            ['Audio & Gimbal', 'Rode', 'Rode VideoMic NTG', 'Shotgun Mic', 85000, 250000, 'Supercardioid, USB-C Audio, Auto-Sensing 3.5mm', 'Mic, Shockmount, Windshield, Kabel'],
            ['Aksesori', 'Sony', 'Sony CFexpress Type A 160GB', 'Memory Card', 90000, 250000, 'Read 800MB/s, Write 700MB/s, Tough Series', 'Kartu Memori, Case'],
            ['Audio & Gimbal', 'DJI', 'DJI Osmo Pocket 3 Creator', 'Pocket Gimbal Cam', 175000, 500000, 'Sensor 1-inch CMOS, 4K 120p, Layar Putar 2-inch', 'Pocket 3, Mic 2 TX, Battery Handle, Tripod, Tas'],
        ];

        foreach ($produkData as $idx => $item) {
            [$kat, $mrk, $nama, $tipe, $harga, $deposit, $spek, $paket] = $item;
            $slug = Str::slug($nama);

            $produk = Produk::updateOrCreate(
                ['slug' => $slug],
                [
                    'kategori_id' => $katMap[$kat],
                    'merek_id' => $merekMap[$mrk],
                    'nama' => $nama,
                    'tipe' => $tipe,
                    'harga_sewa_per_hari' => $harga,
                    'deposit' => $deposit,
                    'spesifikasi' => $spek,
                    'kelengkapan_paket' => $paket,
                    'aktif' => true,
                ]
            );

            $svgPath = "images/produk/{$slug}.svg";
            $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="400" viewBox="0 0 600 400">'
                .'<rect width="600" height="400" fill="#1e293b"/>'
                .'<text x="50%" y="45%" dominant-baseline="middle" text-anchor="middle" fill="#e2e8f0" font-family="sans-serif" font-size="24" font-weight="bold">'.e($nama).'</text>'
                .'<text x="50%" y="58%" dominant-baseline="middle" text-anchor="middle" fill="#94a3b8" font-family="sans-serif" font-size="16">'.e($tipe).' • '.e($mrk).'</text>'
                .'</svg>';
            File::put(public_path($svgPath), $svg);

            ProdukGambar::updateOrCreate(
                ['produk_id' => $produk->id, 'utama' => true],
                ['path' => $svgPath, 'urutan' => 1]
            );

            for ($u = 1; $u <= 2; $u++) {
                $kode = sprintf('UNIT-%02d-%02d', $idx + 1, $u);
                UnitAlat::updateOrCreate(
                    ['kode_unit' => $kode],
                    [
                        'produk_id' => $produk->id,
                        'nomor_seri' => 'SN'.str_pad((string)(($idx + 1) * 100 + $u), 6, '0', STR_PAD_LEFT),
                        'kondisi' => 'baik',
                        'status' => ($idx === 29 && $u === 2) ? 'perawatan' : 'tersedia',
                    ]
                );
            }
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Pengumuman;
use Illuminate\Support\Facades\DB;

// KF08.h, KF08.i: Halaman Bantuan, Pengumuman, FAQ & Kontak CS WhatsApp 24 Jam
class BantuanController extends Controller
{
    public function index()
    {
        $pengumuman = Pengumuman::where('aktif', true)->latest()->get();
        $faq = Faq::where('aktif', true)->orderBy('urutan')->get();$waCs = DB::table('pengaturan')->where('kunci', 'wa_cs_24jam')->value('nilai') ?? '6281200000001';

        return view('bantuan.index', compact('pengumuman', 'faq', 'waCs'));
    }
}

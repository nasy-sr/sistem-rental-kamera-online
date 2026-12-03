<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\LogAktivitas;
use App\Models\Pengumuman;
use App\Services\AuditService;
use Illuminate\Http\Request;

// KF08: Admin Kelola Pengumuman, FAQ, & Pantau Log Aktivitas Audit
class AdminKontenController extends Controller
{
    public function index()
    {
        $pengumuman = Pengumuman::latest()->get();
        $faq = Faq::orderBy('urutan')->get();$logs = LogAktivitas::with('pengguna')->latest()->take(30)->get();

        return view('admin.konten.index', compact('pengumuman', 'faq', 'logs'));
    }

    public function storePengumuman(Request $request)
    {
        $data =$request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
        ]);

        $item = Pengumuman::create([
            'judul' => $data['judul'],
            'isi' => $data['isi'],
            'aktif' => true,
        ]);

        AuditService::catat('tambah_pengumuman', 'pengumuman', $item->id, null,$item->toArray());

        return back()->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function storeFaq(Request $request)
    {
        $data =$request->validate([
            'pertanyaan' => ['required', 'string', 'max:255'],
            'jawaban' => ['required', 'string'],
            'urutan' => ['nullable', 'integer', 'min:0'],
        ]);

        $item = Faq::create([
            'pertanyaan' => $data['pertanyaan'],
            'jawaban' => $data['jawaban'],
            'urutan' => (int) ($data['urutan'] ?? 0),
            'aktif' => true,
        ]);

        AuditService::catat('tambah_faq', 'faq', $item->id, null,$item->toArray());

        return back()->with('success', 'FAQ berhasil ditambahkan.');
    }
}

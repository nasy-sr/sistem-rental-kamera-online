<?php

namespace App\Http\Controllers;

use App\Models\PermintaanPerubahanData;
use App\Models\User;
use Illuminate\Http\Request;

// KF01.g, KF01.h, KF07.c: Kelola Pengguna, Blokir/Aktifkan, & Approval Data Kritis
class AdminPenggunaController extends Controller
{
    public function index()
    {
        $pengguna = User::where('role', 'penyewa')->latest()->paginate(15);$permintaan = PermintaanPerubahanData::with('pengguna')
            ->where('status', 'menunggu')
            ->latest()
            ->get();

        return view('admin.pengguna.index', compact('pengguna', 'permintaan'));
    }

    public function toggleStatus(Request $request, User$user)
    {
        abort_if($user->isAdmin(), 403);

        if ($user->isAktif()) {$data = $request->validate([ 'alasan_blokir' => ['required', 'string', 'max:255'], ]);$user->update([
                'status' => 'nonaktif',
                'alasan_blokir' => $data['alasan_blokir'],
            ]);
            return back()->with('success', "Akun {$user->nama} berhasil dinonaktifkan.");
        }

        $user->update([
            'status' => 'aktif',
            'alasan_blokir' => null,
        ]);

        return back()->with('success', "Akun {$user->nama} berhasil diaktifkan kembali.");
    }

    public function prosesPermintaan(Request $request, PermintaanPerubahanData$permintaan)
    {
        $data =$request->validate([
            'aksi' => ['required', 'in:disetujui,ditolak'],
        ]);

        if ($permintaan->status !== 'menunggu') {
            return back()->withErrors(['status' => 'Permintaan ini sudah diproses.']);
        }

        $permintaan->update([
            'status' => $data['aksi'],
            'diproses_oleh' => $request->user()->id,
            'diproses_pada' => now(),
        ]);

        if ($data['aksi'] === 'disetujui' &&$permintaan->field === 'email') {
            $permintaan->pengguna->update(['email' => strtolower($permintaan->nilai_baru)]);
        }

        return back()->with('success', "Permintaan perubahan data berhasil {$data['aksi']}.");
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\PermintaanPerubahanData;
use Illuminate\Http\Request;

// UCB00 (Pengaturan Akun Anggota), KF01.g
class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        $permintaan = PermintaanPerubahanData::where('pengguna_id',$request->user()->id)
            ->latest()->get();

        return view('penyewa.profil', [
            'user' => $request->user(),
            'permintaan' => $permintaan,
        ]);
    }

    public function update(Request $request)
    {
        $data =$request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:500'],
        ]);

        $request->user()->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function requestCriticalChange(Request $request)
    {
        $data =$request->validate([
            'field' => ['required', 'in:email,identitas'],
            'nilai_baru' => ['required', 'string', 'max:255'],
            'alasan' => ['required', 'string', 'max:500'],
        ]);

        PermintaanPerubahanData::create([
            'pengguna_id' => $request->user()->id,
            'field' => $data['field'],
            'nilai_lama' => $data['field'] === 'email' ?$request->user()->email : '-',
            'nilai_baru' => $data['nilai_baru'],
            'alasan' => $data['alasan'],
            'status' => 'menunggu',
        ]);

        return back()->with('success', 'Permintaan perubahan data kritis telah dikirim dan menunggu persetujuan Admin.');
    }
}

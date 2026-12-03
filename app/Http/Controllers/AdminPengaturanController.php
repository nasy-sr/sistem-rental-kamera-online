<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// KF07.f: Kelola Pengaturan Sistem (TB14)
class AdminPengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = DB::table('pengaturan')->orderBy('kunci')->get();
        return view('admin.pengaturan.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $data =$request->validate([
            'nilai' => ['required', 'array'],
        ]);

        foreach ($data['nilai'] as $kunci =>$nilai) {
            DB::table('pengaturan')
                ->where('kunci', $kunci)
                ->update(['nilai' => $nilai, 'updated_at' => now()]);
        }

        return back()->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }
}

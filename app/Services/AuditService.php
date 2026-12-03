<?php

namespace App\Services;

use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;

// KF08.e: Pencatatan Jejak Audit Aktivitas Sistem
class AuditService
{
    public static function catat(
        string $aksi,
        ?string $entitas = null,
        ?int $entitasId = null,
        ?array $sebelum = null,
        ?array $sesudah = null
    ): void {
        LogAktivitas::create([
            'pengguna_id' => Auth::id(),
            'aksi' => $aksi,
            'entitas' => $entitas,
            'entitas_id' => $entitasId,
            'ip_address' => request()?->ip(),
            'nilai_sebelum' => $sebelum,
            'nilai_sesudah' => $sesudah,
        ]);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// TB15: log_aktivitas (KF08.e)
class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';

    protected $fillable = [
        'pengguna_id', 'aksi', 'entitas', 'entitas_id',
        'ip_address', 'nilai_sebelum', 'nilai_sesudah',
    ];

    protected function casts(): array
    {
        return [
            'nilai_sebelum' => 'array',
            'nilai_sesudah' => 'array',
        ];
    }

    public function pengguna() { return $this->belongsTo(User::class, 'pengguna_id'); }
}

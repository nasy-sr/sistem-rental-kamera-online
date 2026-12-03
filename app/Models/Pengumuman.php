<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// TB17: pengumuman (KF08.h)
class Pengumuman extends Model
{
    protected $table = 'pengumuman';
    protected $fillable = ['judul', 'isi', 'aktif'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }
}

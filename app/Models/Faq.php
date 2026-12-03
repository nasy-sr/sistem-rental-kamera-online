<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// TB18: faq (KF08.i)
class Faq extends Model
{
    protected $table = 'faq';
    protected $fillable = ['pertanyaan', 'jawaban', 'urutan', 'aktif'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }
}

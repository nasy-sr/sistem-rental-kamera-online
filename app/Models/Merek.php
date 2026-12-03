<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// TB03: merek (KF02, KF07.b)
class Merek extends Model
{
    protected $table = 'merek';
    protected $fillable = ['nama', 'slug'];

    public function produk() { return $this->hasMany(Produk::class, 'merek_id'); }
}

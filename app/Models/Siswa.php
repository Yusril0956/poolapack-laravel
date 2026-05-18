<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'kota_id', 'kecamatan_id', 'alamat'])]
class Siswa extends Model
{
    public function kota()
    {
        return $this->belongsTo(kota::class, 'kota_id');
    }

    public function kecamatan()
    {
        return $this->belongsTo(kecamatan::class, 'kecamatan_id');
    }
}

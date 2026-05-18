<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable('name', 'kota_id')]
class kecamatan extends Model
{
    public function kota()
    {
        return $this->belongsTo(kota::class, 'kota_id');
    }
}

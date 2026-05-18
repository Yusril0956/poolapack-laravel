<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name'])]
class kota extends Model
{
    public function kecamatans()
    {
        return $this->hasMany(Kecamatan::class, 'kecamatan_id');
    }
}

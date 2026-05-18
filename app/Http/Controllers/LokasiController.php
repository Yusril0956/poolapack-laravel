<?php

namespace App\Http\Controllers;

use App\Models\kota;
use App\Models\kecamatan;

class LocasiController extends Controller
{
    public function index()
    {
        $kotas = Kota::all();
        return view('siswa.create', compact('kotas'));
    }

    public function getDistricts($kotaId)
    {
        return Kecamatan::where('kota_id', $kotaId)->get();
    }
}

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\belajar;

Route::get('/', [belajar::class, 'index'])->name('belajar.index');
Route::get('/hasil', [belajar::class, 'hasil'])->name('belajar.hasil');
Route::post('/belajar', [belajar::class, 'hitung'])->name('belajar.hitung');

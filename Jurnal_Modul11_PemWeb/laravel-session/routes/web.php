
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', [MahasiswaController::class, 'index'])
    ->name('mahasiswa.form');

Route::post('/mahasiswa/simpan', [MahasiswaController::class, 'simpan'])
    ->name('mahasiswa.simpan');

Route::get('/mahasiswa/hasil', [MahasiswaController::class, 'hasil'])
    ->name('mahasiswa.hasil');

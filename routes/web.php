<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::resource('mahasiswa', MahasiswaController::class);

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/halo/{nama}', function (string $nama) {
//     return "Halo, {$nama}!";
// });
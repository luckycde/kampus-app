<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/halo/{nama}', function (string $nama) {
    return "Halo, {$nama}!";
});
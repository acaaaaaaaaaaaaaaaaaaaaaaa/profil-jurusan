<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('beranda');
});

Route::get('/profil', function () {
    return view('profil');
});

Route::get('/mapel', function () {
    return view('mapel');
});

Route::get('/guru', function () {
    return view('guru');
});

Route::get('/kontak', function () {
    return view('kontak');
});
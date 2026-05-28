<?php

use Illuminate\Support\Facades\Route;

Route::get('/home', function () {
    return view('home');
});

Route::get('/biodata', function () {
    return view('biodata');
});

Route::get('/matakuliah', function () {

    $matkul = [
        'Pemrograman Web',
        'Data Mining',
        'Analisis Keuangan',
        'Kriptografi'
    ];

    return view('matakuliah', compact('matkul'));
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

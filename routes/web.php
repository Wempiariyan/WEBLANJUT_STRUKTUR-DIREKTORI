<?php

use Illuminate\Support\Facades\Route;

// Route utama (root)
Route::get('/', function () {
    return "Selamat Datang di Laravel!";
});

// Route home saya modifikasi agar lebih menarik
Route::get('/home', function () {
    return view('home', [
        'title' => 'Halaman Home',
        'deskripsi' => 'Selamat datang di aplikasi Laravel. Explore fitur menarik di sini!'
    ]);
});

// Route baru tambahan 1: About
Route::get('/about', function () {
    return view('about', [
        'title' => 'Tentang Kami',
        'konten' => 'Ini adalah halaman About. Website ini dibuat untuk belajar Laravel.'
    ]);
});

// Route baru tambahan 2: Contact
Route::get('/contact', function () {
    return view('contact', [
        'title' => 'Hubungi Kami',
        'email' => 'wempiariyan0@gmail.com',
        'telepon' => '0895-1352-1438'
    ]);
});

// Route baru tambahan 3: Biodata
Route::get('/biodata', function () {
    $data = [
        'nama' => 'Wempi Ariyan Saputro',
        'nim' => '362458302087',
        'jurusan' => 'Bisnis Dan Informatika'
    ];
    return view('biodata', $data);
});

<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function(){
    return view('pages.home');
});

Route::get('/about', function(){
    return view('pages.about');
});

Route::get('/about', function(){
    return view('pages.about');
});

Route::get('/main', function(){
    return view('layout.main');
});

Route::get('/form', function(){
    return view('pages.form');
});

Route::post('/save', function (Request $request) {
    // ambil data dari form
    $data = [
        'nama_depan' => $request->input('first_name'),
        'nama_belakang' => $request->input('last_name'),
        'jurusan' => $request->input('jurusan'),
        'angkatan' => $request->input('angkatan'),
    ];

    // simpan ke session sementara (biar nanti bisa ditampilkan di table)
    $mahasiswa = session('mahasiswa', []);
    $mahasiswa[] = $data;
    session(['mahasiswa' => $mahasiswa]);

    // kembali ke halaman tabel
    return redirect('/table');
});

Route::get('/table', function () {
    $data = session('mahasiswa', []);
    return view('pages.table', ['mahasiswa' => $data]);
});

Route::get('/clear', function () {
    session()->forget('mahasiswa');
    return redirect('/table')->with('success', 'Data mahasiswa berhasil dihapus!');
});


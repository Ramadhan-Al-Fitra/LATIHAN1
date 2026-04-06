<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/greeting', function () {
    return 'Hello World';
});

Route::get('/selamat', function () {
    return 'Selamat Datang di Aplikasi Laravel';
});

Route::get('/aku', function () {
    return "afal";
});

Route::get('/mahasiswakedua', function () {
    $mhs1 = "Epstein";
    $mhs2 = "Rizky penyet";
    $mhs3 = "Fajar sadboy kali";
    return view('mahasiswa.mahasiswa') ->with (compact('mhs1', 'mhs2', 'mhs3'));
});


Route::get('/mahasiswa/{nama}', function ($nama) {
    return "Selamat datang $nama";
});

Route ::get('/siswa/{umur}', function ($umur) {
    if ($umur < 17){
        return "umur anda $umur, anda belum cukup umur untuk mengakses aplikasi ini";
    } else {
        return "umur anda $umur, anda cukup umur untuk mengakses aplikasi ini";
    }
});

Route::get ('nilaidannama/{nama}/{nilai}', function ($nama, $nilai){
    return "nama anda $nama, nilai anda $nilai";
});

Route::get ('dosen/{nama?}/{NIP?}', function ($a='admin',$b='1111'){
    return "nama dosen $a,dengan NIP $b";
});

Route::prefix('login')->group(function () {
    Route::get('/mahasiswa', function () {
        return "login mahasiswa";
    });
    Route::get('/dosen',function (){
        return "login dosen";
    });
    Route::get('/admin',function (){
        return "Login admin";
    });
});

Route::get('/produk/{id}', function ($id) {
    return "Produk dengan ID $id";
})->where('id','[0-9]+');



Route::fallback(function (){
    return "<h1> Halaman indak ado do, Sembarang se!!!! </h1> ";
});

Route::get('/blade1', function () {
    $nama = "Madhan";
    return view('bladeTes.blade1', compact('nama'));
});

Route::get('/blade2', function () {
    $nilai = 80;
    return view('bladeTes.blade2', compact('nilai'));
});


Route::get('/nilai', function () {
    $nama = "Ramadhan Al Fitra";
    $nim = "2411083016";
    $total_nilai =40; // coba ganti 40 untuk test gagal
    return view('bladeTes.nilai_mahasiswa', compact('nama', 'nim', 'total_nilai'));
});

Route::get('/switch', function () {
    $nama = "Ramadhan Al Fitra";
    $nilai = 70; // coba ubah: 10, 70, 100, atau selain itu
    return view('mahasiswa.switch', compact('nama', 'nilai'));
});

Route::get('/loop', function () {
    $mahasiswa = ["Madhan", "Budi", "Siti", "Andi"];
    return view('mahasiswa.loop', compact('mahasiswa'));
});

Route::get('/perulangan', function () {
    $nama = "Ramadhan Al Fitra";
    $nim = "2411083016";
    $total_nilai = [80, 70, 20];
    return view('mahasiswa.perulangan', compact('nama', 'nim', 'total_nilai'));
});

Route::get('/forelse', function () {
    $nama = "Ramadhan ";
    $nim = "2411083016";
    // coba ubah:
    $total_nilai = [80,70,100];
    // $total_nilai = []; // untuk uji kosong
    return view('mahasiswa.forelse', compact('nama', 'nim', 'total_nilai'));
});

Route::get('/kontrol_loop', function () {
    $nama = "Ramadhan ";
    $nim = "2411083016";
    $total_nilai = [80, 70, 20, 90, 40];
    return view('mahasiswa.kontrol_loop', compact('nama', 'nim', 'total_nilai'));
});

Route::get('/komentar_php', function () {
    $nama = "Madhan";
    return view('komentar_php', compact('nama'));
});

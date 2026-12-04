<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KeamananController;

Route::get('/', function () {
    return view('welcome');
});

// Pertemuan 17: laporan transaksi dengan filter, PDF, CSV, dan cetak browser.
Route::prefix('laporan')->controller(LaporanController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('/pdf', 'exportPdf');
    Route::get('/csv', 'exportCsv');
});

// Pertemuan 19: pencarian parameter-bound dan komentar yang di-escape Blade.
Route::prefix('lab-keamanan')->controller(KeamananController::class)->group(function () {
    Route::get('/', 'index');
    Route::post('/komentar', 'simpanKomentar');
});

// Latihan P16: simulasi perhitungan IP, debugging, dan error handling.
Route::prefix('uji-nilai')->controller(NilaiAkademikController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('/hitung/{nim}', 'hitungIp');
});

// Pertemuan 13: route MVC untuk katalog mata kuliah dan direktori laboratorium.
Route::prefix('matakuliah')->controller(MataKuliahController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('/{kode}', 'detail');
});

// Pertemuan 13: route MVC untuk daftar, detail, dan filter status laboratorium.
Route::prefix('laboratorium')->controller(LaboratoriumController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('/detail/{kode}', 'detail');
    Route::get('/status/{status?}', 'statusLab');
});

// Pertemuan 14: autentikasi dan otorisasi portal; Pertemuan 15: halaman client API buku.
Route::prefix('perpus')->controller(PerpusAuthController::class)->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/register', 'register')->name('perpus.register');
        Route::post('/register', 'simpanRegister');
        Route::get('/login', 'login')->name('login');
        Route::post('/login', 'cekLogin');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', 'dashboard');
        Route::post('/logout', 'logout');
        Route::get('/katalog-api', fn () => view('perpus_katalog_api'));
        Route::get('/kelola-buku', fn () => view('perpus_role', ['judul' => 'Kelola Buku', 'keterangan' => 'Halaman khusus pustakawan untuk mengelola koleksi buku.']))
            ->middleware('role:pustakawan');
        Route::get('/pinjam-buku', fn () => view('perpus_role', ['judul' => 'Pinjam Buku', 'keterangan' => 'Halaman khusus anggota untuk melihat dan meminjam koleksi buku.']))
            ->middleware('role:anggota');
    });
});


Route::get('/salam', function () {
    return 'Selamat Pagi! Saya sedang belajar Framework Laravel.';
});

Route::get('/info-kampus', function () {
    return '<h1>Info Kampus</h1><p>Informasi kampus.</p>';
});

// Pertemuan 12: parameter, view, grouping, portal perpustakaan, dan studi kasus klinik.
Route::get('/mahasiswa/{nama}', fn ($nama) => "Halo, ini adalah halaman profil mahasiswa bernama: {$nama}");
Route::get('/nilai/{matakuliah}/{nilai}', fn ($matakuliah, $nilai) => "Mata kuliah: {$matakuliah}; nilai akhir: {$nilai}");
Route::get('/katalog/{kategori?}', fn ($kategori = 'Semua Kategori Barang') => "Menampilkan daftar produk untuk kategori: {$kategori}");
Route::get('/cek-nim/{nim}', fn ($nim) => "NIM: {$nim}")->where('nim', '[0-9]+');
Route::get('/biodata', fn () => view('biodata', ['nama' => 'Rizky', 'nim' => 'Belum ditentukan', 'jurusan' => 'Teknik Informatika']));

Route::prefix('admin')->group(function () {
    Route::get('/dosen', fn () => 'Halaman dosen');
    Route::get('/mahasiswa', fn () => 'Halaman mahasiswa');
    Route::get('/jadwal', fn () => 'Halaman jadwal');
});

Route::prefix('perpustakaan')->group(function () {
    Route::get('/', fn () => view('perpus_beranda', [
        'nama_perpus' => 'Perpustakaan Digital Universitas',
        'alamat' => 'Gedung Rektorat Lantai 2',
    ]));
    Route::get('/koleksi', fn () => view('perpus_koleksi'));
    Route::get('/buku/{judul}', fn ($judul) => view('perpus_detail', ['judul' => str_replace('-', ' ', $judul)]));
});
Route::get('/client-mahasiswa', fn () => view('client_mahasiswa'));

Route::prefix('klinik')->group(function () {
    Route::get('/', fn () => view('klinik_utama', [
        'namaKlinik' => 'Klinik Kesehatan Kampus',
        'jamOperasional' => 'Belum ditentukan dalam soal',
        'kepalaKlinik' => 'Belum ditentukan dalam soal',
    ]));
    Route::get('/layanan', fn () => view('klinik_layanan'));
    Route::get('/poli/{nama_poli?}', fn ($nama_poli = null) => 'Anda sedang melihat jadwal dan layanan untuk: Poli ' . str_replace('-', ' ', $nama_poli ?: 'Umum (Default)'));
    Route::get('/antrean/{nomor}', fn ($nomor) => "Nomor Antrean Anda adalah: {$nomor}. Silakan menunggu panggilan di ruang tunggu.")->where('nomor', '[0-9]+');
    Route::get('/kontak', fn () => view('klinik_kontak'));
});

Route::fallback(fn () => response('Halaman tidak ditemukan.', 404));

<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;

// Pertemuan 13 (latihan MVC): controller katalog dan detail mata kuliah.
class MataKuliahController extends Controller
{
    public function index()
    {
        $matkul = MataKuliah::semuaData();

        return view('matakuliah_index', [
            'judul_halaman' => 'Katalog Mata Kuliah Teknik Informatika',
            'data_matkul' => $matkul,
            'total_sks' => array_sum(array_column($matkul, 'sks')),
        ]);
    }

    public function detail(string $kode)
    {
        $matkul = MataKuliah::cariKode($kode);
        abort_unless($matkul, 404, 'Data mata kuliah tidak ditemukan.');

        return view('matakuliah_detail', ['mk' => $matkul]);
    }
}

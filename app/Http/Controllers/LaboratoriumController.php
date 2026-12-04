<?php

namespace App\Http\Controllers;

use App\Models\Laboratorium;

// Pertemuan 13 (tugas MVC): controller daftar, detail, total PC, dan filter status lab.
class LaboratoriumController extends Controller
{
    public function index()
    {
        return $this->tampilkan(Laboratorium::ambilSemuaLab());
    }

    public function detail(string $kode)
    {
        $lab = Laboratorium::cariKodeLab($kode);
        abort_unless($lab, 404, 'Laboratorium tidak ditemukan.');

        return view('lab_detail', ['lab' => $lab]);
    }

    public function statusLab(?string $status = null)
    {
        if ($status === null || strtolower($status) === 'semua') {
            return $this->tampilkan(Laboratorium::ambilSemuaLab());
        }

        $lab = Laboratorium::filterBerdasarkanStatus($status);
        abort_if($lab === [], 404, 'Status laboratorium tidak ditemukan.');

        return $this->tampilkan($lab);
    }

    private function tampilkan(array $labs)
    {
        return view('lab_index', [
            'labs' => $labs,
            'total_pc' => array_sum(array_column($labs, 'kapasitas_pc')),
        ]);
    }
}

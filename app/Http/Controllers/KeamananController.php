<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Komentar;
use Illuminate\Http\Request;

class KeamananController extends Controller
{
    public function index(Request $request)
    {
        if (Anggota::count() === 0) {
            foreach ([
                ['AGT-001', 'Rizky Pratama', 'rizky@kampus.ac.id'],
                ['AGT-002', 'Siti Nabila', 'siti@kampus.ac.id'],
                ['AGT-003', 'Budi Hartono', 'budi@kampus.ac.id'],
            ] as [$kode, $nama, $email]) {
                Anggota::firstOrCreate(['kode_anggota' => $kode], ['nama' => $nama, 'email' => $email]);
            }
        }

        $sortInput = $request->query('sort', 'kode_anggota');
        $sort = in_array($sortInput, ['kode_anggota', 'nama'], true) ? $sortInput : 'kode_anggota';
        $keyword = $request->query('q', '');
        $query = Anggota::query();

        if ($keyword !== '') {
            $query->where(fn ($q) => $q->where('kode_anggota', 'like', "%$keyword%")
                ->orWhere('nama', 'like', "%$keyword%"));
        }

        return view('keamanan_lab', [
            'anggota' => $query->orderBy($sort)->get(),
            'komentar' => Komentar::latest()->get(),
            'keyword' => $keyword,
            'sort' => $sort,
        ]);
    }

    public function simpanKomentar(Request $request)
    {
        Komentar::create($request->validate([
            'pengirim' => ['required', 'string', 'max:60'],
            'isi_komentar' => ['required', 'string', 'max:300'],
        ]));

        return redirect('/lab-keamanan')->with('sukses', 'Komentar berhasil disimpan.');
    }
}

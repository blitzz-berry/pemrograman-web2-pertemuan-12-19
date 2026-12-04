<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

// Latihan P16: contoh error handling, logging, dan debugging kalkulator IP.
class NilaiAkademikController extends Controller
{
    private array $dataMahasiswa = [
        '2410114001' => [
            'nama' => 'Rizky Pratama',
            'prodi' => 'Teknik Informatika',
            'total_mutu' => 76,
            'total_sks' => 20,
        ],
        '2410114002' => [
            'nama' => 'Siti Nabila',
            'prodi' => 'Teknik Informatika',
            'total_mutu' => 78,
            'total_sks' => 20,
        ],
        '2410114003' => [
            'nama' => 'Budi Hartono (Mahasiswa Baru)',
            'prodi' => 'Teknik Informatika',
            'total_mutu' => 0,
            'total_sks' => 0,
        ],
    ];

    public function index()
    {
        return view('nilai_index', ['mahasiswa' => $this->dataMahasiswa]);
    }

    public function hitungIp(Request $request, string $nim)
    {
        if (! isset($this->dataMahasiswa[$nim])) {
            Log::warning('Percobaan akses NIM tidak terdaftar.', ['nim' => $nim]);
            abort(404, "Mahasiswa dengan NIM {$nim} tidak ditemukan di database akademik.");
        }

        $mahasiswa = $this->dataMahasiswa[$nim];

        // Tambahkan ?debug=1 pada URL saat ingin memeriksa data sebelum dihitung.
        if ($request->query('debug') === '1') {
            dd([
                'nim' => $nim,
                'data_mahasiswa' => $mahasiswa,
            ]);
        }

        try {
            if ($mahasiswa['total_sks'] <= 0) {
                throw new \Exception('Total SKS bernilai 0. Tidak dapat menghitung IP karena belum ada mata kuliah yang diambil.');
            }

            $ip = $mahasiswa['total_mutu'] / $mahasiswa['total_sks'];
            $kuotaSks = $ip >= 3.00 ? 24 : 20;

            Log::info('Berhasil menghitung IP mahasiswa.', ['nim' => $nim, 'ip' => $ip]);

            return view('nilai_hasil', [
                'nim' => $nim,
                'mhs' => $mahasiswa,
                'ip' => number_format($ip, 2),
                'kuota_sks' => $kuotaSks,
                'pesan_error' => null,
            ]);
        } catch (\Throwable $e) {
            Log::error("Gagal menghitung IP untuk NIM {$nim}.", [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->view('nilai_hasil', [
                'nim' => $nim,
                'mhs' => $mahasiswa,
                'ip' => '0.00',
                'kuota_sks' => 0,
                'pesan_error' => $e->getMessage(),
            ], 200);
        }
    }
}

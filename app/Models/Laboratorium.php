<?php

namespace App\Models;

// Pertemuan 13 (tugas MVC): data inventaris lab beserta pencarian dan filter status.
class Laboratorium
{
    private static array $data = [
        ['kode_lab' => 'LAB-PD', 'nama_lab' => 'Lab Pemrograman Dasar', 'penanggung_jawab' => 'Rina Wijaya, S.Kom., M.T.', 'kapasitas_pc' => 30, 'status' => 'Tersedia', 'fasilitas' => '30 komputer, proyektor, papan tulis'],
        ['kode_lab' => 'LAB-JK', 'nama_lab' => 'Lab Jaringan Komputer', 'penanggung_jawab' => 'Agus Setiawan, S.Kom.', 'kapasitas_pc' => 24, 'status' => 'Sedang Maintenance', 'fasilitas' => '24 komputer, router, switch, rak server'],
        ['kode_lab' => 'LAB-MM', 'nama_lab' => 'Lab Multimedia', 'penanggung_jawab' => 'Dewi Lestari, S.Ds.', 'kapasitas_pc' => 28, 'status' => 'Tersedia', 'fasilitas' => '28 komputer grafis, tablet gambar, proyektor'],
        ['kode_lab' => 'LAB-SI', 'nama_lab' => 'Lab Sistem Informasi', 'penanggung_jawab' => 'Budi Santoso, M.Kom.', 'kapasitas_pc' => 32, 'status' => 'Tersedia', 'fasilitas' => '32 komputer, proyektor, papan tulis'],
        ['kode_lab' => 'LAB-GM', 'nama_lab' => 'Lab Game dan Simulasi', 'penanggung_jawab' => 'Septa, S.Kom., M.Kom.', 'kapasitas_pc' => 20, 'status' => 'Sedang Maintenance', 'fasilitas' => '20 komputer grafis, perangkat VR'],
    ];

    public static function ambilSemuaLab(): array
    {
        return self::$data;
    }

    public static function cariKodeLab(string $kode): ?array
    {
        foreach (self::$data as $lab) {
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }

        return null;
    }

    public static function filterBerdasarkanStatus(string $status): array
    {
        if (strtolower($status) === 'maintenance') {
            $status = 'Sedang Maintenance';
        }

        return array_values(array_filter(self::$data, fn ($lab) => strtolower($lab['status']) === strtolower($status)));
    }
}

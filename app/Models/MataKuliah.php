<?php

namespace App\Models;

// Pertemuan 13 (latihan MVC): data contoh katalog mata kuliah disimpan di Model.
class MataKuliah
{
    private static array $data = [
        ['kode' => 'IF201', 'nama' => 'Pemrograman Web Lanjut', 'sks' => 4, 'semester' => 4, 'kategori' => 'Wajib', 'dosen' => 'Septa, S.Kom., M.Kom.', 'deskripsi' => 'Mempelajari konsep arsitektur MVC, penggunaan framework Laravel, pembuatan RESTful API, serta integrasi basis data modern.'],
        ['kode' => 'IF202', 'nama' => 'Kecerdasan Buatan (Artificial Intelligence)', 'sks' => 3, 'semester' => 4, 'kategori' => 'Wajib', 'dosen' => 'Dr. Budi Santoso, M.Kom.', 'deskripsi' => 'Mempelajari algoritma pencarian, representasi pengetahuan, machine learning dasar, dan pengolahan bahasa alami.'],
        ['kode' => 'IF305', 'nama' => 'Pengembangan Game & Teknologi Imersif (AR/VR)', 'sks' => 3, 'semester' => 6, 'kategori' => 'Peminatan', 'dosen' => 'Septa, S.Kom., M.Kom.', 'deskripsi' => 'Merancang dan membangun aplikasi interaktif 2D/3D serta simulasi Virtual Reality dan Augmented Reality menggunakan Game Engine.'],
        ['kode' => 'IF308', 'nama' => 'Keamanan Jaringan & Etika Profesi IT', 'sks' => 2, 'semester' => 6, 'kategori' => 'Wajib', 'dosen' => 'Rina Wijaya, S.Kom., M.T.', 'deskripsi' => 'Menganalisis celah keamanan sistem jaringan komputer, kriptografi, serta standar kode etik profesional di bidang teknologi informasi.'],
    ];

    public static function semuaData(): array
    {
        return self::$data;
    }

    public static function cariKode(string $kode): ?array
    {
        foreach (self::$data as $matkul) {
            if (strtoupper($matkul['kode']) === strtoupper($kode)) {
                return $matkul;
            }
        }

        return null;
    }
}

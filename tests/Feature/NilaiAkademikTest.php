<?php

namespace Tests\Feature;

use Tests\TestCase;

// Latihan P16: automated feature tests untuk alur kalkulator IP.
class NilaiAkademikTest extends TestCase
{
    public function test_halaman_daftar_mahasiswa_tampil(): void
    {
        $this->get('/uji-nilai')
            ->assertStatus(200)
            ->assertSee('Simulasi Error Handling dan Debugging')
            ->assertSee('Rizky Pratama');
    }

    public function test_perhitungan_ip_normal_dan_kuota_sks_benar(): void
    {
        $this->get('/uji-nilai/hitung/2410114001')
            ->assertStatus(200)
            ->assertSee('3.80')
            ->assertSee('24 SKS');
    }

    public function test_total_sks_nol_menampilkan_pesan_error(): void
    {
        $this->get('/uji-nilai/hitung/2410114003')
            ->assertStatus(200)
            ->assertSee('Total SKS bernilai 0');
    }

    public function test_nim_tidak_terdaftar_mengembalikan_custom_404(): void
    {
        $this->get('/uji-nilai/hitung/99999999')
            ->assertStatus(404)
            ->assertSee('Mahasiswa dengan NIM 99999999 tidak ditemukan');
    }
}

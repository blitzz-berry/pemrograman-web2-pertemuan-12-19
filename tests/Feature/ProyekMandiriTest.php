<?php

namespace Tests\Feature;

use App\Models\Buku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Tugas P16: uji QA pada API dan halaman proyek E-Perpustakaan.
class ProyekMandiriTest extends TestCase
{
    use RefreshDatabase;

    public function test_katalog_api_mengembalikan_daftar_buku(): void
    {
        $this->getJson('/api/buku')
            ->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonPath('jumlah_data', 0);
    }

    public function test_stok_negatif_ditolak_dengan_error_json_422(): void
    {
        $this->postJson('/api/buku', [
            'kode_buku' => 'BK-NEGATIF',
            'judul_buku' => 'Buku Uji',
            'penulis' => 'Penulis Uji',
            'stok' => -1,
        ])
            ->assertUnprocessable()
            ->assertJsonPath('status', false)
            ->assertJsonPath('errors.stok.0', 'Stok buku tidak boleh negatif.');
    }

    public function test_buku_tidak_ditemukan_mengembalikan_404_json(): void
    {
        $this->getJson('/api/buku/99999999')
            ->assertNotFound()
            ->assertJsonPath('status', false)
            ->assertJsonPath('pesan', 'Buku tidak ditemukan.');
    }

    public function test_patch_dapat_memperbarui_satu_field_saja(): void
    {
        $buku = Buku::create([
            'kode_buku' => 'BK-001',
            'judul_buku' => 'Judul Lama',
            'penulis' => 'Penulis',
            'stok' => 3,
        ]);

        $this->patchJson('/api/buku/'.$buku->id, ['stok' => 5])
            ->assertOk()
            ->assertJsonPath('data.stok', 5);
    }

    public function test_halaman_mata_kuliah_palsu_menggunakan_custom_404(): void
    {
        $this->get('/matakuliah/IF999')
            ->assertNotFound()
            ->assertSee('Halaman atau data tidak ditemukan');
    }
}

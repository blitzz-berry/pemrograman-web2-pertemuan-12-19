<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Komentar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KeamananWebTest extends TestCase
{
    use RefreshDatabase;

    public function test_payload_sqli_diperlakukan_sebagai_nilai_pencarian(): void
    {
        Anggota::create(['kode_anggota' => 'AGT-01', 'nama' => 'Ayu', 'email' => 'ayu@example.test']);
        Anggota::create(['kode_anggota' => 'AGT-02', 'nama' => 'Bima', 'email' => 'bima@example.test']);

        foreach (["' OR '1'='1", "' UNION SELECT 1,2,3 --"] as $payload) {
            $this->get('/lab-keamanan?q='.urlencode($payload).'&sort=id;DROP')
                ->assertOk()
                ->assertSee('Data tidak ditemukan.')
                ->assertDontSee('ayu@example.test')
                ->assertDontSee('bima@example.test');
        }
    }

    public function test_payload_xss_ditampilkan_sebagai_teks(): void
    {
        Komentar::create(['pengirim' => 'Uji', 'isi_komentar' => "<script>alert('XSS')</script>"]);
        Komentar::create(['pengirim' => 'Uji 2', 'isi_komentar' => '<img src=x onerror=alert(1)>']);

        $this->get('/lab-keamanan')
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(&#039;XSS&#039;)&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)
            ->assertDontSee('<script>alert', false);
    }

    public function test_komentar_dibatasi_validasi_server(): void
    {
        $this->post('/lab-keamanan/komentar', ['pengirim' => str_repeat('x', 61), 'isi_komentar' => 'uji'])
            ->assertSessionHasErrors('pengirim');
    }
}

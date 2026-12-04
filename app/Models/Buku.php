<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Pertemuan 15: Model Eloquent untuk tabel bukus dan operasi REST API.
class Buku extends Model
{
    protected $fillable = ['kode_buku', 'judul_buku', 'penulis', 'stok'];
}

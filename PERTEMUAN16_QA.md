# Pertemuan 16 - Latihan dan Tugas

## Latihan 16.4: Kalkulator IP

Implementasi latihan ada di:

- `app/Http/Controllers/NilaiAkademikController.php`
- `resources/views/nilai_index.blade.php` dan `resources/views/nilai_hasil.blade.php`
- `resources/views/errors/404.blade.php`
- route `/uji-nilai` dan `/uji-nilai/hitung/{nim}`
- `tests/Feature/NilaiAkademikTest.php`

Modul ini menunjukkan perhitungan IP, kuota SKS, `try-catch`, pencatatan log,
debug `?debug=1`, dan halaman 404 khusus. Data mahasiswa contoh mengikuti materi.

## Tugas 16: QA pada Proyek E-Perpustakaan

Perbaikan dan pengujian tugas diterapkan pada API katalog buku:

- `app/Http/Controllers/Api/BukuApiController.php`
- `tests/Feature/ProyekMandiriTest.php`
- konfigurasi database test in-memory di `phpunit.xml`

### Temuan debugging dan perbaikan

| Temuan | Perbaikan |
| --- | --- |
| Endpoint menerima `PATCH`, tetapi validasi lama mewajibkan seluruh atribut seperti `PUT`. | `PATCH` sekarang menerima satu atau lebih atribut; request kosong ditolak dengan status 422. |
| Kegagalan saat menyimpan buku dapat melempar exception tanpa log dan pesan API yang ramah. | Proses simpan memakai `try-catch`, mencatat detail ke log, dan mengembalikan respons JSON generik 500. Stok negatif ditolak dengan exception terkontrol dan respons 422. |

### Ringkasan hasil pengujian

| Fitur / URL | Skenario | Hasil |
| --- | --- | --- |
| `GET /api/buku` | Daftar buku dapat diakses dan berbentuk JSON | PASS |
| `POST /api/buku` | Stok negatif ditolak; respons 422 dan error tercatat | PASS |
| `GET /api/buku/99999999` | ID buku tidak ada; API mengembalikan 404 JSON | PASS |
| `PATCH /api/buku/{id}` | Perubahan satu field berhasil | PASS |
| `GET /matakuliah/IF999` | Data tidak ada; halaman 404 kustom tampil | PASS |
| `php artisan test` | Seluruh test Unit dan Feature | 14 passed, 39 assertions (diperbarui 4 Desember 2026) |

Test database berjalan dengan SQLite in-memory sehingga tidak mengubah database aplikasi.

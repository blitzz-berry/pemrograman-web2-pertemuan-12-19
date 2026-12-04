# Pengujian Keamanan

Jalankan dari folder proyek:

```powershell
php artisan test --filter=KeamananWebTest
```

Feature test mengirim dua payload SQL injection (`' OR '1'='1` dan `' UNION SELECT 1,2,3 --`) sebagai nilai pencarian. Dua payload XSS (`<script>alert('XSS')</script>` dan `<img src=x onerror=alert(1)>`) disimpan sebagai komentar dan harus tampil sebagai teks.

Pada browser, kedua payload tampil literal. Pemeriksaan DOM menunjukkan tidak ada elemen anak di dalam paragraf komentar; console browser tidak mencatat error atau warning. Bukti visual dan tabel LKM ada di `PERTEMUAN19_XSS_Browser.png` dan `PERTEMUAN19_LKM.md`.

Audit kode juga memeriksa Blade escaping, query Eloquent terikat parameter, whitelist urutan, validasi, CSRF, `$fillable`, serta `http_only` session.

# Pemrograman Web 2 - Pertemuan 12–19

Aplikasi Laravel untuk latihan routing, MVC, autentikasi, REST API, laporan PDF/CSV, pengujian, dan mitigasi XSS/SQL injection.

**Pembuat:** Alief Ilham Ramadhimas · **NIM:** 231011402317

## Menjalankan

Memerlukan PHP 8.2+ dan Composer. Dari folder proyek:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item database/database.sqlite -ItemType File
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`. Untuk menjalankan pengujian: `php artisan test`.

## Halaman latihan

- `/perpustakaan`, `/klinik`, `/matakuliah`, `/laboratorium`
- `/perpus/login` dan `/perpus/register`
- `/api/mahasiswa` dan `/api/buku`
- `/client-mahasiswa`, `/laporan`, `/laporan/pdf`, `/laporan/csv`
- `/lab-keamanan`

Contoh request API dan hasil audit keamanan ada di `PERTEMUAN19_LKM.md`.

## Bukti Pertemuan 18

Screenshot Terminal berisi hasil push, status branch, dan riwayat merge ada di [git.png](git.png).

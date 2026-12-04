# Lembar Kerja Mahasiswa - Pertemuan 19

| Isian | Hasil |
|---|---|
| Nama / NIM | Alief Ilham Ramadhimas / 231011402317 |
| Kelas | Belum diberikan |
| Proyek | Aplikasi Laravel `project-coba2` |
| Repository | https://github.com/blitzz-berry/pemrograman-web2-pertemuan-12-19 (privat) |
| Audit Blade | Tidak ditemukan `{!! !!}`; keluaran memakai `{{ }}`. Tidak ada input URL bebas pada `href`. |
| Uji XSS 1 | `<script>alert('XSS')</script>` tampil sebagai teks; tidak ada elemen script atau dialog. |
| Uji XSS 2 | `<img src=x onerror=alert(1)>` tampil sebagai teks; tidak ada elemen img atau eksekusi handler. |
| Bukti browser | [PERTEMUAN19_XSS_Browser.png](PERTEMUAN19_XSS_Browser.png); console browser 0 error dan 0 warning. |
| Audit SQLi | Pencarian memakai Eloquent binding, validasi input, dan whitelist kolom urut. Tidak ditemukan `DB::select`, `whereRaw`, atau `orderByRaw` pada controller. |
| Uji SQLi | `' OR '1'='1` dan `' UNION SELECT 1,2,3 --` diperiksa lewat feature test; input diperlakukan sebagai nilai pencarian. |
| Proteksi tambahan | Form POST memakai `@csrf`; model Eloquent memiliki `$fillable`; `http_only` session aktif. |
| Hasil pengujian | 14 test lulus, 39 assertion; migration lab sukses pada SQLite lokal. |
| Commit / push | Commit implementasi `68cae25` dan commit LKM/bukti `30e8108` sudah dipush ke branch `main`. |

## Catatan

Screenshot memperlihatkan kedua payload sebagai teks. `innerHTML` berisi entitas HTML (`&lt;` dan `&gt;`) dan paragraf tidak memiliki child element.

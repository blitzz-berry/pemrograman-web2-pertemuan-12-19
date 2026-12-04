<!-- Pertemuan 13 (latihan MVC): daftar mata kuliah, total SKS, dan tautan silabus. -->
<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $judul_halaman }}</title>
<style>body{font:15px Arial,sans-serif;background:#f3f6fa;color:#243247;padding:32px}.box{max-width:1050px;margin:auto;background:white;padding:28px;border-radius:12px}table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:12px;border-bottom:1px solid #e5eaf0}th{background:#26384f;color:white}.badge{padding:5px 9px;border-radius:12px;color:white;background:#17834a}.pilihan{background:#bd680b}a{color:#155eef}.info{background:#edf5ff;padding:14px;border-radius:8px;margin:18px 0}</style></head>
<body><main class="box"><a href="{{ url('/') }}">← Beranda</a><h1>{{ $judul_halaman }}</h1><div class="info">Menampilkan <b>{{ count($data_matkul) }} mata kuliah</b> dengan total <b>{{ $total_sks }} SKS</b>.</div>
<table><thead><tr><th>No</th><th>Kode</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Semester</th><th>Dosen</th><th>Kategori</th><th>Aksi</th></tr></thead><tbody>
@foreach ($data_matkul as $item)<tr><td>{{ $loop->iteration }}</td><td>{{ $item['kode'] }}</td><td>{{ $item['nama'] }}</td><td>{{ $item['sks'] }}</td><td>{{ $item['semester'] }}</td><td>{{ $item['dosen'] }}</td><td><span class="badge {{ $item['kategori'] === 'Wajib' ? '' : 'pilihan' }}">{{ $item['kategori'] }}</span></td><td><a href="{{ url('/matakuliah/'.$item['kode']) }}">Lihat Silabus</a></td></tr>@endforeach
</tbody></table></main></body></html>

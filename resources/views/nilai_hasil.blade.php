<!-- Latihan P16: hasil hitung IP atau pesan error yang tertangani. -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil IP - {{ $mhs['nama'] }}</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 40px 20px; color: #2c3e50; }
        .card { max-width: 550px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px #00000014; }
        .error { background: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; padding: 15px; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; border-left: 5px solid #28a745; padding: 15px; border-radius: 5px; }
        a { display: inline-block; margin-top: 20px; padding: 8px 16px; background: #2c3e50; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <main class="card">
        <h1>Hasil Evaluasi Indeks Prestasi</h1>
        @if ($pesan_error)
            <div class="error"><b>Perhitungan tidak dapat dilakukan:</b><br>{{ $pesan_error }}</div>
        @else
            <div class="success"><b>IP Semester: {{ $ip }}</b><br>Maksimal SKS semester depan: <b>{{ $kuota_sks }} SKS</b></div>
        @endif
        <p><b>NIM:</b> {{ $nim }}</p>
        <p><b>Nama:</b> {{ $mhs['nama'] }}</p>
        <p><b>Program Studi:</b> {{ $mhs['prodi'] }}</p>
        <p><b>Total SKS:</b> {{ $mhs['total_sks'] }}</p>
        <a href="{{ url('/uji-nilai') }}">Kembali ke daftar</a>
    </main>
</body>
</html>
